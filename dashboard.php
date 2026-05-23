<?php 
include 'config/db.php'; 
include 'includes/header.php'; 

$sql = "SELECT a.*, d.name AS dept_name 
        FROM appointments a 
        LEFT JOIN departments d ON a.department_id = d.id 
        ORDER BY a.created_at DESC";
$result = $conn->query($sql);
?>
<div class="max-w-7xl mx-auto my-12 px-4">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Hospital Booking Dashboard</h1>
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 border-b border-gray-200 text-gray-700 font-semibold text-sm">
                    <th class="p-4">ID</th>
                    <th class="p-4">Patient Name</th>
                    <th class="p-4">Contact Phone</th>
                    <th class="p-4">Requested Department</th>
                    <th class="p-4">Appointment Date</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-100">
                <?php if($result && $result->num_rows > 0): while($row = $result->fetch_assoc()): ?>
                    <tr class="hover:bg-gray-50 text-gray-600">
                        <td class="p-4 font-medium text-gray-900">#<?php echo $row['id']; ?></td>
                        <td class="p-4"><?php echo $row['patient_name']; ?></td>
                        <td class="p-4"><?php echo $row['patient_phone']; ?></td>
                        <td class="p-4 font-semibold text-blue-600"><?php echo $row['dept_name']; ?></td>
                        <td class="p-4"><?php echo $row['appointment_date']; ?></td>
                        <td class="p-4"><span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold"><?php echo $row['status']; ?></span></td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="6" class="p-4 text-center text-gray-400">No appointments submitted yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/footer.php'; ?>