<?php 
include 'config/db.php'; 
include 'includes/header.php'; 

$result = $conn->query("SELECT * FROM pharmacy");
?>
<div class="max-w-7xl mx-auto my-12 px-4">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Pharmacy Stock Management</h1>
    
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 border-b text-gray-700 font-semibold text-sm">
                    <th class="p-4">Item ID</th>
                    <th class="p-4">Medicine Name</th>
                    <th class="p-4">Category/Target</th>
                    <th class="p-4">Available Stock</th>
                    <th class="p-4">Price per Unit</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-100">
                <?php if($result && $result->num_rows > 0): while($row = $result->fetch_assoc()): 
                    $stock_status = $row['stock'] > 200 ? 'In Stock' : 'Low Stock';
                    $badge_color = $row['stock'] > 200 ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800';
                ?>
                    <tr class="hover:bg-gray-50 text-gray-600">
                        <td class="p-4 font-medium text-gray-900">#00<?php echo $row['id']; ?></td>
                        <td class="p-4 font-semibold text-gray-800"><?php echo $row['medicine_name']; ?></td>
                        <td class="p-4"><?php echo $row['category']; ?></td>
                        <td class="p-4"><?php echo $row['stock']; ?> units</td>
                        <td class="p-4">₹<?php echo $row['price_per_unit']; ?></td>
                        <td class="p-4">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold <?php echo $badge_color; ?>">
                                <?php echo $stock_status; ?>
                            </span>
                        </td>
                    </tr>
                <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/footer.php'; ?>