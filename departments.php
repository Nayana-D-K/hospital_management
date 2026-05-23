<?php 
include 'config/db.php'; 
include 'includes/header.php'; 
?>
<div class="max-w-7xl mx-auto my-12 px-4">
    <h1 class="text-3xl font-bold text-blue-900 mb-8 text-center">Centres of Excellence</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php
        $res = $conn->query("SELECT * FROM departments");
        if($res && $res->num_rows > 0): while($row = $res->fetch_assoc()):
        ?>
            <div class="bg-white p-6 rounded-lg shadow hover:shadow-xl transition border-t-4 border-cyan-500">
                <h3 class="text-xl font-bold mb-2 text-gray-800"><?php echo $row['name']; ?></h3>
                <p class="text-xs text-gray-600 mb-4 leading-relaxed"><?php echo substr($row['description'], 0, 120); ?>...</p>
                <a href="index.php?dept=<?php echo $row['id']; ?>" class="text-cyan-600 font-semibold text-sm hover:underline">View Procedures &rarr;</a>
            </div>
        <?php endwhile; else: ?>
            <p class="text-gray-500 col-span-3 text-center">No specialized clinics have been configured yet.</p>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>