<?php
// Initialize native secure PHP cookie tracking sessions
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set your master administrative password key for the project presentation demo
$MASTER_PASSWORD = "admin"; 

// Check if a logout action has been requested
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_authenticated']);
    session_destroy();
    header("Location: dashboard.php");
    exit();
}

// Process the login validation form submission parameter packet
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_password'])) {
    if (trim($_POST['admin_password']) === $MASTER_PASSWORD) {
        $_SESSION['admin_authenticated'] = true;
    } else {
        $login_error = "Access Denied: Invalid Administrative Credentials Vector.";
    }
}

// Intercept routing if the administrative credential state is unauthenticated
if (!isset($_SESSION['admin_authenticated']) || $_SESSION['admin_authenticated'] !== true):
    include 'includes/header.php'; 
?>
<div class="max-w-md mx-auto my-16 px-4">
    <div class="bg-white rounded-xl shadow-xl border overflow-hidden">
        <div class="bg-slate-900 text-white p-5 text-center">
            <div class="inline-block bg-yellow-500 text-slate-950 px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider mb-2">
                Secure Layer
            </div>
            <h2 class="text-base font-bold tracking-wide">Staff Administrative Node Login</h2>
            <p class="text-xs text-slate-400 mt-0.5">Authorization required to access hospital metrics</p>
        </div>
        
        <form method="POST" class="p-6 space-y-4 bg-white">
            <?php if (isset($login_error)): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded text-xs font-semibold text-center">
                    <?php echo $login_error; ?>
                </div>
            <?php endif; ?>
            
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1 tracking-wider">Master Token Key</label>
                <input type="password" name="admin_password" placeholder="••••••••" required autofocus 
                       class="w-full border p-2.5 rounded font-mono text-sm outline-none focus:ring-2 focus:ring-blue-500 bg-white text-gray-800">
            </div>
            
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs uppercase py-3 rounded transition shadow-md tracking-wider">
                Authenticate Node
            </button>
        </form>
    </div>
</div>
<?php 
    include 'includes/footer.php';
    exit(); // Stop loading everything else on the page until they log in
endif; 

// =========================================================================
// SECURE CORE ADMIN WORKSPACE CONTENT (Accessible only after validation)
// =========================================================================
include 'config/db.php';
include 'includes/header.php';

// 1. Gather live system analytical ledger aggregates
$count_res = $conn->query("SELECT COUNT(*) as total FROM appointments");
$total_appointments = $count_res ? $count_res->fetch_assoc()['total'] : 0;

$revenue_res = $conn->query("SELECT SUM(total_amount) as total FROM billing WHERE payment_status = 'Paid'");
$total_revenue = ($revenue_res && $revenue_res->num_rows > 0) ? floatval($revenue_res->fetch_assoc()['total']) : 0.00;

// 2. Fetch the entire log queue matrix with joined names for clear tracking views
$log_query = "SELECT a.*, d.name as dept_name, b.total_amount, b.payment_status 
              FROM appointments a 
              LEFT JOIN departments d ON a.department_id = d.id
              LEFT JOIN billing b ON a.id = b.appointment_id 
              ORDER BY a.id DESC";
$logs_res = $conn->query($log_query);
?>

<div class="max-w-6xl mx-auto my-8 px-4">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8 bg-white p-5 rounded-xl shadow-sm border border-slate-200/60">
        <div>
            <h1 class="text-xl font-black text-slate-800 tracking-tight">Hospital Administration Workspace</h1>
            <p class="text-xs text-gray-500 mt-0.5">Live structural metrics, token diagnostics, and ledger records.</p>
        </div>
        <a href="dashboard.php?action=logout" class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold px-4 py-2 rounded shadow transition tracking-wide uppercase">
            🔒 Secure Sign Out
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
        <div class="bg-white p-5 rounded-xl border border-slate-200/60 shadow-sm">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Total Pipeline Influx</span>
            <div class="flex justify-between items-baseline mt-2">
                <span class="text-2xl font-black text-slate-800"><?php echo $total_appointments; ?></span>
                <span class="text-xs bg-blue-50 text-blue-700 px-2 py-0.5 rounded font-bold font-mono">Patient Logs</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/60 shadow-sm">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Total Settled Earnings</span>
            <div class="flex justify-between items-baseline mt-2">
                <span class="text-2xl font-black text-emerald-600">₹<?php echo number_format($total_revenue, 2); ?></span>
                <span class="text-xs bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded font-bold font-mono">Net Cleared</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/60 shadow-sm sm:col-span-2 lg:col-span-1">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Local Network Core</span>
            <div class="flex justify-between items-baseline mt-2">
                <span class="text-base font-bold text-slate-700">Laragon vLocal</span>
                <span class="text-xs bg-purple-50 text-purple-700 px-2 py-0.5 rounded font-bold font-mono">Online Status</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden">
        <div class="p-4 bg-slate-50 border-b">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Master Encounter & Registry Records</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-100/80 font-bold text-slate-700 border-b">
                        <th class="p-3 text-center">ID</th>
                        <th class="p-3">Patient Summary</th>
                        <th class="p-3">Symptom Context Stream</th>
                        <th class="p-3">AI Allocated Center</th>
                        <th class="p-3 text-center">Bill Status</th>
                        <th class="p-3 text-center">Cycle Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-slate-600">
                    <?php if ($logs_res && $logs_res->num_rows > 0): ?>
                        <?php while ($row = $logs_res->fetch_assoc()): 
                            $status = $row['status'] ?? 'Pending';
                            $pay_status = $row['payment_status'] ?? 'Unpaid';
                        ?>
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-3 font-mono font-bold text-center text-slate-400 bg-slate-50/50"><?php echo $row['id']; ?></td>
                            <td class="p-3">
                                <div class="font-bold text-slate-800"><?php echo htmlspecialchars($row['patient_name']); ?></div>
                                <div class="text-[11px] font-mono text-gray-400 mt-0.5"><?php echo htmlspecialchars($row['patient_phone']); ?></div>
                            </td>
                            <td class="p-3 max-w-xs truncate text-gray-500" title="<?php echo htmlspecialchars($row['symptoms']); ?>">
                                "<?php echo htmlspecialchars($row['symptoms']); ?>"
                            </td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 bg-slate-100 border rounded font-medium text-slate-700 text-[11px]">
                                    <?php echo htmlspecialchars($row['dept_name'] ?? 'General Medicine'); ?>
                                </span>
                            </td>
                            <td class="p-3 text-center font-mono">
                                <?php if ($pay_status === 'Paid'): ?>
                                    <span class="text-emerald-700 bg-emerald-50 border border-emerald-200 font-bold px-2 py-0.5 rounded text-[10px]">₹<?php echo number_format(floatval($row['total_amount']), 2); ?> Paid</span>
                                <?php else: ?>
                                    <span class="text-amber-700 bg-amber-50 border border-amber-200 font-bold px-2 py-0.5 rounded text-[10px]">₹<?php echo number_format(floatval($row['total_amount'] ?? 500.00), 2); ?> Unpaid</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-3 text-center font-bold">
                                <?php if ($status === 'Completed'): ?>
                                    <span class="text-emerald-600">Completed ✓</span>
                                <?php elseif ($status === 'Expired'): ?>
                                    <span class="text-red-500">Expired ✕</span>
                                <?php else: ?>
                                    <span class="text-blue-500 animate-pulse">Pending...</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-400 italic font-medium bg-white">No transactional clinical rows loaded in system space buffer yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>