<?php
include 'config/db.php';

if (!isset($_GET['id'])) {
    die("Error: Invalid Invoice Token Request.");
}

$invoice_id = intval($_GET['id']);

// Relational query fetching payment logs combined with primary client information
$sql = "SELECT b.*, a.patient_name, a.patient_phone, a.appointment_date, d.name AS dept_name 
        FROM billing b 
        JOIN appointments a ON b.appointment_id = a.id 
        LEFT JOIN departments d ON a.department_id = d.id
        WHERE b.id = $invoice_id";

$result = $conn->query($sql);
$invoice = $result->fetch_assoc();

if (!$invoice) {
    die("Error: Statement Record Not Found inside Database.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice_Receipt_INV-<?php echo $invoice['id']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* CSS rules to force a clean PDF layout on print command */
        @media print {
            body { background-color: #ffffff; color: #000000; }
            .no-print { display: none !important; }
            .print-border { border: 1px solid #e2e8f0 !important; }
        }
    </style>
</head>
<body class="bg-gray-100 p-6 md:p-12">

    <div class="max-w-3xl mx-auto mb-6 no-print flex justify-between items-center bg-white p-4 rounded shadow-md">
        <a href="billing.php" class="text-sm font-medium text-blue-600 hover:underline">&larr; Return to Billing Table</a>
        <button onclick="window.print()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-2 rounded text-sm transition shadow">
            Save as PDF / Print Invoice
        </button>
    </div>

    <div class="max-w-3xl mx-auto bg-white p-8 rounded shadow-lg border print-border">
        
        <div class="flex justify-between items-start border-b pb-6 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-blue-600 tracking-tight">City Centre Healthcare </h1>
                <p class="text-xs text-gray-500 mt-1">Bangalore Clinic Branch, Karnataka, India</p>
                <p class="text-xs text-gray-400">Contact Support: support@cityCentreHealthcare.test</p>
            </div>
            <div class="text-right">
                <span class="inline-block bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1 rounded-full uppercase">
                    <?php echo $invoice['payment_status']; ?>
                </span>
                <p class="text-xs text-gray-500 mt-2">Invoice No: <span class="font-semibold text-gray-800">#INV-<?php echo $invoice['id']; ?></span></p>
                <p class="text-xs text-gray-500">Date: <?php echo date('d-M-Y', strtotime($invoice['appointment_date'])); ?></p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6 mb-8 text-sm">
            <div>
                <h3 class="text-xs font-bold uppercase text-gray-400 tracking-wider mb-1">Patient Details</h3>
                <p class="font-bold text-gray-800"><?php echo $invoice['patient_name']; ?></p>
                <p class="text-gray-600">Phone: <?php echo $invoice['patient_phone']; ?></p>
            </div>
            <div class="text-right">
                <h3 class="text-xs font-bold uppercase text-gray-400 tracking-wider mb-1">Clinic Center</h3>
                <p class="font-semibold text-gray-800"><?php echo $invoice['dept_name']; ?> Specialization</p>
                <p class="text-xs text-gray-500">Appointment ID Ref: #APT-00<?php echo $invoice['appointment_id']; ?></p>
            </div>
        </div>

        <div class="border rounded overflow-hidden mb-6">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b text-xs font-bold uppercase text-gray-500 tracking-wider">
                        <th class="p-3">Service Description</th>
                        <th class="p-3 text-right">Amount (INR)</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100 text-gray-600">
                    <tr>
                        <td class="p-3">Clinical Medical Consultation Specialist Fee</td>
                        <td class="p-3 text-right font-medium text-gray-900">₹<?php echo number_format($invoice['consultation_fee'], 2); ?></td>
                    </tr>
                    <tr>
                        <td class="p-3">Pharmacy Allocation & Dispensation Drugs Charge</td>
                        <td class="p-3 text-right font-medium text-gray-900">₹<?php echo number_format($invoice['pharmacy_fee'], 2); ?></td>
                    </tr>
                    <tr>
                        <td class="p-3">Room Administration & General In-Patient Charges</td>
                        <td class="p-3 text-right font-medium text-gray-900">₹<?php echo number_format($invoice['room_charges'], 2); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="flex justify-end mb-12">
            <div class="w-1/2 space-y-2 text-sm border-t pt-4">
                <div class="flex justify-between text-gray-500">
                    <span>Subtotal:</span>
                    <span>₹<?php echo number_format($invoice['total_amount'], 2); ?></span>
                </div>
                <div class="flex justify-between text-gray-500">
                    <span>Tax (GST 0% - Medical):</span>
                    <span>₹0.00</span>
                </div>
                <div class="flex justify-between text-base font-bold text-gray-900 border-t pt-2">
                    <span>Grand Total:</span>
                    <span>₹<?php echo number_format($invoice['total_amount'], 2); ?></span>
                </div>
            </div>
        </div>

        <div class="border-t pt-6 text-center text-xs text-gray-400">
            <p class="mb-1 font-medium">Thank you for choosingCity Centre Services.</p>
            <p>This document is a computer-generated official receipt authorized under payment logs entry reference token.</p>
        </div>

    </div>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            // Slight delay ensures Tailwind CSS engine renders blocks before downloading
            setTimeout(() => {
                window.print();
            }, 500);
        });
    </script>
</body>
</html>