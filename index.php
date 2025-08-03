<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FarmGrow</title>
    <link rel="shortcut icon" href="assets/f3.png" type="image/x-icon">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="../path/to/flowbite/dist/flowbite.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <?php
     session_start();
    if (!isset($_SESSION['phone_number'])) {
    header("Location: login.php");
    exit;
    }
     ?> 
    <?php include './components/navbar.php'; ?>
    <?php include './components/mainbody.php'; ?>
    <?php include './components/footer.php'; ?>
    <?php
include 'components/conn.php';

$today = date('Y-m-d');


$sql = "DELETE FROM products WHERE DATE(product_expire) = '$today'";

if ($conn->query($sql) === FALSE) {
    echo "❌ Error deleting records: " . $conn->error;
}

$conn->close();
?>

</body>
</html>