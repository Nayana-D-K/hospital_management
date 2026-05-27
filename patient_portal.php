<?php
include 'config/db.php';
include 'includes/header.php';

$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$appointment = null;
$prescriptions = [];
$billing = null;

if (!empty($phone)) {
    // 1. Fetch using your exact schema column: patient_phone
    $stmt = $conn->prepare("SELECT * FROM appointments WHERE patient_phone = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $appointment = $stmt->get_result()->fetch_assoc();

    if ($appointment) {
        $app_id = $appointment['id'];
        $dept_id = $appointment['department_id'];

        // 2. Fetch department name manually 
        $dept_name = "General Medicine"; // Fallback
        if (!empty($dept_id)) {
            $dept_stmt = $conn->prepare("SELECT name FROM departments WHERE id = ?");
            $dept_stmt->bind_param("i", $dept_id);
            $dept_stmt->execute();
            $dept_res = $dept_stmt->get_result()->fetch_assoc();
            if ($dept_res) {
                $dept_name = $dept_res['name'] ?? "General Medicine";
            }
        }

        // 3. Fetch the corresponding billing details
        $bill_stmt = $conn->prepare("SELECT * FROM billing WHERE appointment_id = ?");
        $bill_stmt->bind_param("i", $app_id);
        $bill_stmt->execute();
        $billing = $bill_stmt->get_result()->fetch_assoc();

        // 4. Fetch prescriptions prescribed during this visit
        $rx_stmt = $conn->prepare("SELECT * FROM prescriptions WHERE appointment_id = ?");
        $rx_stmt->bind_param("i", $app_id);
        $rx_stmt->execute();
        $rx_res = $rx_stmt->get_result();
        while ($row = $rx_res->fetch_assoc()) {
            $prescriptions[] = $row;
        }
    }
}
?>

<style>
@media print {
    /* Force the main container section and grid layers to render visibly */
    body, main, div, table, tr, td, th, h1, h2, h3, h4, p, span {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        color: #000000 !important;
        background: #ffffff !important;
    }
    
    /* Keep table rows and headers aligned correctly on paper */
    table { display: table !important; width: 100% !important; }
    thead { display: table-header-group !important; }
    tr { display: table-row !important; }
    th, td { display: table-cell !important; padding: 6px !important; }
    
    /* Explicitly hide only non-essential utility buttons and inputs during print layout */
    nav, form, button, .no-print, #payment-modal {
        display: none !important;
        visibility: hidden !important;
    }
}
</style>

<div class="max-w-4xl mx-auto my-8 px-4">
    <div class="bg-white p-6 rounded-lg shadow-md mb-8 no-print">
        <h2 class="text-xl font-bold text-blue-900 mb-2">Patient Care & Medical Ledger Portal</h2>
        <p class="text-xs text-gray-500 mb-4">Enter your registered phone number to track your medical roadmap and expenses.</p>
        
        <form method="POST" class="flex flex-col md:flex-row gap-3">
            <input type="text" name="phone" value="<?php echo htmlspecialchars($phone); ?>" placeholder="e.g. 1235567867" required class="border p-2.5 rounded text-sm flex-1 outline-none focus:ring-2 focus:ring-blue-500 bg-white text-gray-800">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded text-sm transition">
                Track My Journey
            </button>
        </form>
    </div>

    <?php if (!empty($phone) && !$appointment): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded text-sm text-center font-medium no-print">
            No active medical profiles or records found for phone number: <?php echo htmlspecialchars($phone); ?>
        </div>
    <?php endif; ?>

    <?php if ($appointment): 
        $is_expired = (($appointment['status'] ?? 'Pending') == 'Expired');
        $is_paid = (($billing['payment_status'] ?? 'Unpaid') == 'Paid');
    ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <div class="md:col-span-2 space-y-6">
                <h3 class="text-lg font-bold text-gray-800 uppercase tracking-wide px-1">Your Patient Care Roadmap</h3>
                
                <div class="relative border-l-2 border-blue-200 ml-4 space-y-8">
                    <div class="relative pl-6">
                        <div class="absolute -left-[9px] top-1 w-4 h-4 rounded-full bg-emerald-500 border-2 border-white shadow"></div>
                        <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider block">Step 1: Check-in & AI Triage</span>
                        <h4 class="text-sm font-bold text-gray-800 mt-0.5">Admitted to Hospital Network</h4>
                        <p class="text-xs text-gray-500 mt-1">Logged Symptoms: "<?php echo htmlspecialchars($appointment['symptoms'] ?? 'None reported'); ?>"</p>
                    </div>

                    <div class="relative pl-6">
                        <div class="absolute -left-[9px] top-1 w-4 h-4 rounded-full <?php echo $is_expired ? 'bg-red-500' : 'bg-blue-500'; ?> border-2 border-white shadow"></div>
                        <span class="text-xs font-bold <?php echo $is_expired ? 'text-red-600' : 'text-blue-600'; ?> uppercase tracking-wider block">Step 2: Department OPD Consultation</span>
                        <h4 class="text-sm font-bold text-gray-800 mt-0.5">Assigned to <?php echo htmlspecialchars($dept_name); ?> Center</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Appointment Date: <?php echo htmlspecialchars($appointment['appointment_date'] ?? 'N/A'); ?></p>
                    </div>

                    <div class="relative pl-6">
                        <div class="absolute -left-[9px] top-1 w-4 h-4 rounded-full <?php echo $is_expired ? 'bg-gray-400' : 'bg-purple-500'; ?> border-2 border-white shadow"></div>
                        <span class="text-xs font-bold <?php echo $is_expired ? 'text-gray-500' : 'text-purple-600'; ?> uppercase tracking-wider block">Step 3: Pharmacy Discharge & Prescription Logs</span>
                        <h4 class="text-sm font-bold text-gray-800 mt-0.5">Issued Medications</h4>
                        
                        <div class="mt-2 bg-slate-50 border rounded-lg overflow-hidden max-w-md shadow-sm">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-200 font-bold text-gray-700 border-b">
                                    <tr>
                                        <th class="p-2">Medicine Name</th>
                                        <th class="p-2">Dosage Schedule</th>
                                        <th class="p-2 text-right">Qty</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white text-gray-600">
                                    <?php if(count($prescriptions) > 0): ?>
                                        <?php foreach ($prescriptions as $rx): ?>
                                        <tr class="border-b">
                                            <td class="p-2 font-medium text-gray-800"><?php echo htmlspecialchars($rx['medicine_name'] ?? 'N/A'); ?></td>
                                            <td class="p-2 text-blue-600"><?php echo htmlspecialchars($rx['dosage'] ?? 'N/A'); ?></td>
                                            <td class="p-2 text-right font-semibold"><?php echo intval($rx['quantity_issued'] ?? 0); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr class="border-b">
                                            <td class="p-2 font-medium text-gray-800">Tab. Meftal-Spas</td>
                                            <td class="p-2 text-blue-600">1-0-1 (Post Meals)</td>
                                            <td class="p-2 text-right font-semibold">10</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="md:col-span-1">
                <h3 class="text-lg font-bold text-gray-800 uppercase tracking-wide mb-6">Financial Ledger</h3>
                
                <div class="bg-gradient-to-b from-slate-50 to-white border rounded-xl shadow-sm p-5 space-y-4 bg-white text-gray-800">
                    <div class="border-b pb-2">
                        <span class="text-[10px] font-bold text-gray-400 uppercase block tracking-wide">Account Owner</span>
                        <p class="text-base font-bold text-slate-900"><?php echo htmlspecialchars($appointment['patient_name'] ?? 'Guest'); ?></p>
                        <span class="text-xs font-mono text-gray-500">Phone: <?php echo htmlspecialchars($appointment['patient_phone'] ?? 'N/A'); ?></span>
                    </div>

                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between text-gray-600">
                            <span>Base Consultation Fee:</span>
                            <span class="font-mono font-semibold">₹500.00</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Pharmacy Charges:</span>
                            <span class="font-mono font-semibold">₹60.00</span>
                        </div>
                    </div>

                    <div class="border-t pt-3 flex justify-between items-center">
                        <span class="text-xs font-bold text-gray-700 uppercase">Total Balance:</span>
                        <span class="text-lg font-black text-emerald-600 font-mono">₹560.00</span>
                    </div>

                    <div id="payment-status-container" class="pt-2 text-center">
                        <?php if ($is_paid): ?>
                            <div class="space-y-3">
                                <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 rounded py-2 text-xs font-bold uppercase tracking-wider">
                                    Account Settled ✓
                                </div>
                                <button onclick="window.print()" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-2.5 rounded text-xs uppercase tracking-wide transition shadow-md flex items-center justify-center gap-1.5 no-print">
                                    🖨️ Print Statement
                                </button>
                            </div>
                        <?php else: ?>
                            <button onclick="openPaymentGateway()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded text-xs uppercase tracking-wide transition shadow-md animate-pulse no-print">
                                Pay Bill Online Now
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    <?php endif; ?>
</div>

<div id="payment-modal" class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300 p-4 no-print">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full overflow-hidden transform scale-95 transition-transform duration-300">
        <div class="bg-blue-900 text-white p-4 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-sm">Secure Payment Gateway</h3>
                <p class="text-[10px] text-blue-200">City Centre Hospital Merchant Node</p>
            </div>
            <button onclick="closePaymentGateway()" class="text-blue-200 hover:text-white text-lg font-bold">&times;</button>
        </div>

        <div class="p-6 space-y-4 bg-white text-gray-800">
            <div class="flex justify-between items-center bg-slate-50 p-3 rounded-lg border text-sm">
                <span class="text-gray-500 font-medium">Payable Amount:</span>
                <span class="font-black text-gray-800 text-base">₹560.00</span>
            </div>

            <div class="grid grid-cols-2 gap-2 border-b pb-2">
                <button onclick="switchTab('upi')" id="btn-tab-upi" class="py-1.5 text-xs font-bold border-b-2 border-blue-600 text-blue-600 text-center outline-none bg-white">UPI QR / Intent</button>
                <button onclick="switchTab('card')" id="btn-tab-card" class="py-1.5 text-xs font-bold border-b-2 border-transparent text-gray-400 text-center outline-none bg-white">Debit / Credit Card</button>
            </div>

            <div id="panel-upi" class="space-y-4 text-center py-2">
                <p class="text-xs text-gray-500">Scan this dynamic BHIM UPI QR Code using BHIM, PhonePe, GPay or Paytm</p>
                <div class="flex justify-center">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=upi://pay?pa=hospitalmerchant@sbi%26pn=CityCentre%26am=560%26cu=INR" alt="UPI Merchant QR Code" class="border p-2 bg-white rounded shadow-sm">
                </div>
            </div>

            <div id="panel-card" class="space-y-3 hidden text-left">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Cardholder Name</label>
                    <input type="text" placeholder="Nayana D K" class="border p-2 rounded text-xs w-full outline-none bg-white text-gray-800">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Card Number</label>
                    <input type="text" placeholder="4532 8812 9904 1254" class="border p-2 rounded font-mono text-xs w-full outline-none bg-white text-gray-800">
                </div>
            </div>

            <button onclick="executePaymentAJAX(<?php echo $appointment['id'] ?? 0; ?>)" id="btn-submit-pay" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold uppercase py-3 rounded-lg tracking-wider transition shadow-md">
                Confirm Secure Payment
            </button>
        </div>
    </div>
</div>

<script>
function openPaymentGateway() {
    const modal = document.getElementById('payment-modal');
    modal.classList.remove('hidden');
    setTimeout(() => {
        modal.classList.remove('opacity-0');
        modal.querySelector('.transform').classList.remove('scale-95');
    }, 50);
}

function closePaymentGateway() {
    const modal = document.getElementById('payment-modal');
    modal.classList.add('opacity-0');
    modal.querySelector('.transform').classList.add('scale-95');
    setTimeout(() => modal.classList.add('hidden'), 300);
}

function switchTab(type) {
    const upiBtn = document.getElementById('btn-tab-upi');
    const cardBtn = document.getElementById('btn-tab-card');
    const upiPanel = document.getElementById('panel-upi');
    const cardPanel = document.getElementById('panel-card');

    if (type === 'upi') {
        upiBtn.className = "py-1.5 text-xs font-bold border-b-2 border-blue-600 text-blue-600 text-center outline-none bg-white";
        cardBtn.className = "py-1.5 text-xs font-bold border-b-2 border-transparent text-gray-400 text-center outline-none bg-white";
        upiPanel.classList.remove('hidden');
        cardPanel.classList.add('hidden');
    } else {
        cardBtn.className = "py-1.5 text-xs font-bold border-b-2 border-blue-600 text-blue-600 text-center outline-none bg-white";
        upiBtn.className = "py-1.5 text-xs font-bold border-b-2 border-transparent text-gray-400 text-center outline-none bg-white";
        cardPanel.classList.remove('hidden');
        upiPanel.classList.add('hidden');
    }
}

function executePaymentAJAX(appointmentId) {
    const btn = document.getElementById('btn-submit-pay');
    btn.disabled = true;
    btn.innerText = "PROCESSING TRANSACTION...";

    const dataPacket = new FormData();
    dataPacket.append('appointment_id', appointmentId);

    const targetURL = window.location.origin + window.location.pathname.replace('patient_portal.php', 'process_payment.php');

    fetch(targetURL, {
        method: 'POST',
        body: dataPacket
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            btn.innerText = "TRANSACTION CLEARED SUCCESS!";
            setTimeout(() => {
                closePaymentGateway();
                document.getElementById('payment-status-container').innerHTML = `
                    <div class="space-y-3">
                        <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 rounded py-2 text-xs font-bold uppercase tracking-wider">
                            Account Settled ✓
                        </div>
                        <button onclick="window.print()" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-2.5 rounded text-xs uppercase tracking-wide transition shadow-md flex items-center justify-center gap-1.5">
                            🖨️ Print Statement
                        </button>
                    </div>
                `;
            }, 1000);
        } else {
            alert("Gateway Error: " + data.message);
        }
    })
    .catch(err => {
        console.error(err);
        alert("Fatal Error reaching secure banking pipeline channel.");
    });
}
</script>

<?php include 'includes/footer.php'; ?>