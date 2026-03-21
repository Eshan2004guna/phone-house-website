<?php
require_once "admin_guard.php";
require_once "db.php";

$id = (int) ($_GET["id"] ?? 0);

$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin_dashboard.php");
exit();