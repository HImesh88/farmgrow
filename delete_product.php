<?php
session_start();
require_once 'components/conn.php';

if (!isset($_SESSION['phone_number'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_name'], $_POST['created_at'])) {
    $productName = $_POST['product_name'];
    $createdAt = $_POST['created_at'];
    $ownerPhone = $_SESSION['phone_number'];

    // Delete product using name, created_at and owner number
    $delete_stmt = $conn->prepare("DELETE FROM products WHERE product_name = ? AND created_at = ? AND product_owner_number = ?");
    $delete_stmt->bind_param("sss", $productName, $createdAt, $ownerPhone);
    $delete_stmt->execute();

    if ($delete_stmt->affected_rows > 0) {
        $_SESSION['message'] = "Product deleted successfully.";
    } else {
        $_SESSION['message'] = "Product not found or unauthorized.";
    }

    $delete_stmt->close();
}

$conn->close();
header('Location: profile.php');
exit();
