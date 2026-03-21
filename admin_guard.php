<?php
session_start();

if (!isset($_SESSION["user_id"]) || ($_SESSION["user_role"] ?? "user") !== "admin") {
    header("Location: login.php");
    exit();
}
?>