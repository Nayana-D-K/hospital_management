<?php 
include 'config/db.php'; 
include 'includes/header.php'; 

// Update Payment Status Trigger
if(isset($_GET['pay_id'])) {
    $pay_id = intval($_GET['pay_id']);
    $conn->query("UPDATE billing SET payment_status = 'Paid' WHERE id = $pay_id");
    echo "<script>window.location.href='billing.php';</script>";
}

$sql = "SELECT b.*, a.patient_name, a.patient_phone, a.appointment_date 
        FROM billing b 
        JOIN appointments a ON b.appointment_id = a.id 
        ORDER BY b.id DESC";
$result = $conn->query($sql);
?>
<div class="max-w-7xl mx-auto my-12 px-4">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">Patient Invoices & Billing</h1>
    <p class="text-gray-500 mb-6 text-sm">Manage dynamic transactions, payment options, and official statement logs.</p>
    
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 border-b text-gray-700 font-semibold text-sm">
                    <th class="p-4">Invoice Bill ID</th>
                    <th class="p-4">Patient Name</th>
                    <th class="p-4">Consultation</th>
                    <th class="p-4">Pharmacy Cost</th>
                    <th class="p-4">Total Amount</th>
                    <th class="p-4">Payment Status</th>
                    <th class="p-4">Action</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-100">
                <?php if($result && $result->num_rows > 0): while($row = $result->fetch_assoc()): ?>
                    <tr class="hover:bg-gray-50 text-gray-600">
                        <td class="p-4 font-medium text-gray-900">#INV-<?php echo $row['id']; ?></td>
                        <td class="p-4 font-semibold text-gray-800"><?php echo $row['patient_name']; ?></td>
                        <td class="p-4">₹<?php echo number_format($row['consultation_fee'], 2); ?></td>
                        <td class="p-4">₹<?php echo number_format($row['pharmacy_fee'], 2); ?></td>
                        <td class="p-4 font-bold text-gray-900">₹<?php echo number_format($row['total_amount'], 2); ?></td>
                        <td class="p-4">
                            <?php if($row['payment_status'] == 'Paid'): ?>
                                <span class="px-2 py-1 bg-emerald-100 text-emerald-800 rounded-full text-xs font-semibold">Settled</span>
                            <?php else: ?>
                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">Pending Payment</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-4">
                            <?php if($row['payment_status'] == 'Unpaid'): ?>
                                <a href="billing.php?pay_id=<?php echo $row['id']; ?>" class="text-xs font-medium bg-blue-600 text-white px-3 py-1.5 rounded hover:bg-blue-700 transition shadow-sm">
                                    Collect Payment
                                </a>
                            <?php else: ?>
                                <a href="download_invoice.php?id=<?php echo $row['id']; ?>" target="_blank" class="text-xs font-medium bg-emerald-600 text-white px-3 py-1.5 rounded hover:bg-emerald-700 transition shadow-sm inline-flex items-center gap-1">
                                    <span>Download Receipt</span> &darr;
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="7" class="p-4 text-center text-gray-400">No transactions recorded.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/footer.php'; ?>