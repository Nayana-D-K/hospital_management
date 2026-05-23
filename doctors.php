<?php 
include 'config/db.php'; 
include 'includes/header.php'; 

$sql = "SELECT doc.*, dept.name AS dept_name FROM doctors doc 
        LEFT JOIN departments dept ON doc.department_id = dept.id";
$result = $conn->query($sql);
?>
<div class="max-w-7xl mx-auto my-12 px-4">
    <h1 class="text-3xl font-bold text-gray-800 mb-2 text-center">Our Medical Specialists</h1>
    <p class="text-center text-gray-500 mb-8">Qualified experts across our Centres of Excellence</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php if($result && $result->num_rows > 0): while($row = $result->fetch_assoc()): ?>
            <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition border-t-4 border-blue-600">
                <div class="h-12 w-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xl mb-4">
                    Dr
                </div>
                <h3 class="text-xl font-bold text-gray-900"><?php echo $row['name']; ?></h3>
                <p class="text-sm font-semibold text-cyan-600 mb-1"><?php echo $row['dept_name']; ?></p>
                <p class="text-xs text-gray-500 mb-4"><?php echo $row['qualification']; ?></p>
                <div class="border-t pt-3 flex justify-between text-xs text-gray-600">
                    <span>Timing:</span>
                    <span class="font-medium text-gray-900"><?php echo $row['availability']; ?></span>
                </div>
            </div>
        <?php endwhile; endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>