<?php
session_start();
require_once "db.php";

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"])) {
    echo json_encode([
        "success" => false,
        "message" => "Please log in first."
    ]);
    exit();
}

$userId = (int) $_SESSION["user_id"];
$action = $_GET["action"] ?? $_POST["action"] ?? "";

if ($action === "get") {
    $sql = "SELECT 
                p.id,
                p.name,
                p.brand,
                p.image,
                c.chosen_storage AS storage,
                c.chosen_price AS price,
                c.quantity AS qty
            FROM cart_items c
            JOIN products p ON c.product_id = p.id
            WHERE c.user_id = ?
            ORDER BY c.id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    $cart = [];
    while ($row = $result->fetch_assoc()) {
        $row["id"] = (int) $row["id"];
        $row["price"] = (float) $row["price"];
        $row["qty"] = (int) $row["qty"];
        $cart[] = $row;
    }

    echo json_encode(["success" => true, "cart" => $cart]);
    exit();
}

if ($action === "add") {
    $productId = (int) ($_POST["product_id"] ?? 0);
    $storage = trim($_POST["storage"] ?? "");
    $price = (float) ($_POST["price"] ?? 0);

    if ($productId <= 0 || $storage === "" || $price <= 0) {
        echo json_encode(["success" => false, "message" => "Invalid cart data."]);
        exit();
    }

    $sql = "INSERT INTO cart_items (user_id, product_id, chosen_storage, chosen_price, quantity)
            VALUES (?, ?, ?, ?, 1)
            ON DUPLICATE KEY UPDATE quantity = quantity + 1, chosen_price = VALUES(chosen_price)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisd", $userId, $productId, $storage, $price);
    $ok = $stmt->execute();

    echo json_encode(["success" => $ok]);
    exit();
}

if ($action === "update") {
    $productId = (int) ($_POST["product_id"] ?? 0);
    $storage = trim($_POST["storage"] ?? "");
    $qty = (int) ($_POST["qty"] ?? 0);

    if ($qty <= 0) {
        $sql = "DELETE FROM cart_items WHERE user_id = ? AND product_id = ? AND chosen_storage = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iis", $userId, $productId, $storage);
        $ok = $stmt->execute();
        echo json_encode(["success" => $ok]);
        exit();
    }

    $sql = "UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ? AND chosen_storage = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiis", $qty, $userId, $productId, $storage);
    $ok = $stmt->execute();
    echo json_encode(["success" => $ok]);
    exit();
}

if ($action === "remove") {
    $productId = (int) ($_POST["product_id"] ?? 0);
    $storage = trim($_POST["storage"] ?? "");

    $sql = "DELETE FROM cart_items WHERE user_id = ? AND product_id = ? AND chosen_storage = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $userId, $productId, $storage);
    $ok = $stmt->execute();
    echo json_encode(["success" => $ok]);
    exit();
}

echo json_encode(["success" => false, "message" => "Invalid action."]);