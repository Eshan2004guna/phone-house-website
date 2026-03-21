<?php
require_once "admin_guard.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Product</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-6">
  <div class="max-w-2xl mx-auto bg-white rounded-3xl p-8 shadow-sm">
    <h1 class="text-3xl font-bold mb-6">Add Product</h1>

    <form action="admin_save_product.php" method="POST" class="space-y-4">
      <input type="text" name="name" placeholder="Product Name" class="w-full border p-3 rounded-xl" required>
      <input type="text" name="brand" placeholder="Brand" class="w-full border p-3 rounded-xl" required>
      <input type="text" name="image" placeholder="Image URL" class="w-full border p-3 rounded-xl" required>
      <input type="number" step="0.01" name="price_128" placeholder="128GB Price" class="w-full border p-3 rounded-xl" required>
      <input type="number" step="0.01" name="price_256" placeholder="256GB Price" class="w-full border p-3 rounded-xl" required>
      <input type="number" step="0.01" name="price_512" placeholder="512GB Price" class="w-full border p-3 rounded-xl" required>

      <select name="default_storage" class="w-full border p-3 rounded-xl" required>
        <option value="128GB">128GB</option>
        <option value="256GB">256GB</option>
        <option value="512GB">512GB</option>
      </select>

      <div class="flex gap-3">
        <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-xl">Save Product</button>
        <a href="admin_dashboard.php" class="bg-slate-200 px-6 py-3 rounded-xl">Cancel</a>
      </div>
    </form>
  </div>
</body>
</html>