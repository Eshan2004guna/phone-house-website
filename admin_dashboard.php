<?php
require_once "admin_guard.php";
require_once "db.php";

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-6">
  <div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-3xl font-bold">Admin Dashboard</h1>
      <div class="flex gap-3">
        <a href="admin_add_product.php" class="bg-blue-600 text-white px-4 py-2 rounded-xl">Add Product</a>
        <a href="index.php" class="bg-slate-800 text-white px-4 py-2 rounded-xl">Back to Shop</a>
      </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
      <table class="w-full">
        <thead class="bg-slate-50">
          <tr>
            <th class="p-4 text-left">Image</th>
            <th class="p-4 text-left">Name</th>
            <th class="p-4 text-left">Brand</th>
            <th class="p-4 text-left">128GB</th>
            <th class="p-4 text-left">256GB</th>
            <th class="p-4 text-left">512GB</th>
            <th class="p-4 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr class="border-t">
              <td class="p-4"><img src="<?php echo htmlspecialchars($row['image']); ?>" class="w-16 h-16 object-cover rounded-xl"></td>
              <td class="p-4"><?php echo htmlspecialchars($row['name']); ?></td>
              <td class="p-4"><?php echo htmlspecialchars($row['brand']); ?></td>
              <td class="p-4">$<?php echo $row['price_128']; ?></td>
              <td class="p-4">$<?php echo $row['price_256']; ?></td>
              <td class="p-4">$<?php echo $row['price_512']; ?></td>
              <td class="p-4 flex gap-2">
                <a href="admin_edit_product.php?id=<?php echo $row['id']; ?>" class="bg-amber-500 text-white px-3 py-2 rounded-lg">Edit</a>
                <a href="admin_delete_product.php?id=<?php echo $row['id']; ?>" class="bg-red-600 text-white px-3 py-2 rounded-lg" onclick="return confirm('Delete this product?')">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>