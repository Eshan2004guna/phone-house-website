<?php
require_once "admin_guard.php";
require_once "db.php";

$id = (int) ($_GET["id"] ?? 0);
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header("Location: admin_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Product</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-6">
  <div class="max-w-2xl mx-auto bg-white rounded-3xl p-8 shadow-sm">
    <h1 class="text-3xl font-bold mb-6">Edit Product</h1>

    <form action="admin_update_product.php" method="POST" class="space-y-4">
      <input type="hidden" name="id" value="<?php echo $product['id']; ?>">

      <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" class="w-full border p-3 rounded-xl" required>
      <input type="text" name="brand" value="<?php echo htmlspecialchars($product['brand']); ?>" class="w-full border p-3 rounded-xl" required>
      <input type="text" name="image" value="<?php echo htmlspecialchars($product['image']); ?>" class="w-full border p-3 rounded-xl" required>
      <input type="number" step="0.01" name="price_128" value="<?php echo $product['price_128']; ?>" class="w-full border p-3 rounded-xl" required>
      <input type="number" step="0.01" name="price_256" value="<?php echo $product['price_256']; ?>" class="w-full border p-3 rounded-xl" required>
      <input type="number" step="0.01" name="price_512" value="<?php echo $product['price_512']; ?>" class="w-full border p-3 rounded-xl" required>

      <select name="default_storage" class="w-full border p-3 rounded-xl" required>
        <option value="128GB" <?php if ($product['default_storage']==='128GB') echo 'selected'; ?>>128GB</option>
        <option value="256GB" <?php if ($product['default_storage']==='256GB') echo 'selected'; ?>>256GB</option>
        <option value="512GB" <?php if ($product['default_storage']==='512GB') echo 'selected'; ?>>512GB</option>
      </select>

      <div class="flex gap-3">
        <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-xl">Update Product</button>
        <a href="admin_dashboard.php" class="bg-slate-200 px-6 py-3 rounded-xl">Cancel</a>
      </div>
    </form>
  </div>
</body>
</html>