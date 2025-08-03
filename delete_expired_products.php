<?php
include 'components/conn.php';

$sql = "DELETE FROM products WHERE DATE(created_at) = DATE(product_expire)";

if ($conn->query($sql) === TRUE) {
    echo "✅ Expired products removed successfully.";
} else {
    echo "❌ Error deleting records: " . $conn->error;
}

$conn->close();
?>
