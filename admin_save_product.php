<?php
require_once "admin_guard.php";
require_once "db.php";

$name = trim($_POST["name"]);
$brand = trim($_POST["brand"]);
$image = trim($_POST["image"]);
$price128 = (float) $_POST["price_128"];
$price256 = (float) $_POST["price_256"];
$price512 = (float) $_POST["price_512"];
$defaultStorage = $_POST["default_storage"];

$sql = "INSERT INTO products (name, brand, image, price_128, price_256, price_512, default_storage)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssddds", $name, $brand, $image, $price128, $price256, $price512, $defaultStorage);
$stmt->execute();

header("Location: admin_dashboard.php");
exit();