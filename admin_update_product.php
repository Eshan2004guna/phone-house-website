<?php
require_once "admin_guard.php";
require_once "db.php";

$id = (int) $_POST["id"];
$name = trim($_POST["name"]);
$brand = trim($_POST["brand"]);
$image = trim($_POST["image"]);
$price128 = (float) $_POST["price_128"];
$price256 = (float) $_POST["price_256"];
$price512 = (float) $_POST["price_512"];
$defaultStorage = $_POST["default_storage"];

$sql = "UPDATE products
        SET name=?, brand=?, image=?, price_128=?, price_256=?, price_512=?, default_storage=?
        WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssdddsi", $name, $brand, $image, $price128, $price256, $price512, $defaultStorage, $id);
$stmt->execute();

header("Location: admin_dashboard.php");
exit();