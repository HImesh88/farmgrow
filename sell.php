<?php
include 'components/conn.php';
session_start();
$productowner = $_SESSION['full_name'];
$productownernumber = $_SESSION['phone_number'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['product_name'] ?? '';
    $desc = $_POST['product_desc'] ?? '';
    $price = $_POST['product_price'] ?? '';
    $quantity = $_POST['product_quantity'] ?? '';
    $expire = $_POST['product_expire'] ?? '';
    $unit = $_POST['product_unit'] ?? '';
    $address = $_POST['local_government'] ?? '';
    $image_path = '';
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $image_tmp = $_FILES['product_image']['tmp_name'];
        $image_name = basename($_FILES['product_image']['name']);
        $target_dir = 'uploads/product_img/';
        $target_file = $target_dir . time() . '_' . $image_name;

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        if (move_uploaded_file($image_tmp, $target_file)) {
            $image_path = $target_file;
        } else {
            echo "<p class='text-red-500 text-sm text-center mt-4'>❌ Failed to upload image.</p>";
            exit;
        }
    } else {
        echo "<p class='text-red-500 text-sm text-center mt-4'>❌ Image is required.</p>";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO products (product_name, product_desc, product_price, product_quantity, product_expire, unit, image_path, product_address, product_owner, product_owner_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdissssss", $name, $desc, $price, $quantity, $expire, $unit, $image_path, $address, $productowner, $productownernumber);

    if ($stmt->execute()) {
        header("Location: buy.php");
        exit();
    } else {
        echo "<p class='text-red-500 text-sm text-center mt-4'>❌ Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Sell Product</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-kblue-100 via-white to-green-100 min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-gray-100 px-4 sm:px-6 py-4 flex flex-wrap justify-between items-center shadow-sm">
        <div class="text-2xl font-bold text-green-700">FarmGrow</div>
        <a href="/" class="mt-2 sm:mt-0 bg-green-600 text-white text-sm px-4 py-2 rounded-md hover:bg-green-700 transition">
            ← Back
        </a>
    </header>

    <!-- Form Section -->
    <main class="flex-grow flex justify-center items-start pt-4 px-4 overflow-y-auto">
        <div class="bg-white shadow-xl rounded-2xl p-6 w-full max-w-md">
            <h2 class="text-xl font-bold text-center text-gray-800 mb-4">📦 Sell a Product</h2>

            <form action="sell.php" method="POST" enctype="multipart/form-data" class="space-y-4 text-sm">
                <div>
                    <label class="block text-gray-600 mb-1">Product Name</label>
                    <input type="text" name="product_name" required class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-gray-600 mb-1">Description</label>
                    <textarea name="product_desc" rows="2" required class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-gray-600 mb-1">Price</label>
                        <input type="number" step="0.01" name="product_price" required class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-600 mb-1">Quantity</label>
                        <input type="number" name="product_quantity" required class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-gray-600 mb-1">Expire Date</label>
                        <input type="date" name="product_expire" required class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-600 mb-1">Unit</label>
                        <select name="product_unit" required class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                            <option value="" disabled selected>Select Unit</option>
                            <option value="kg">kg</option>
                            <option value="g">g</option>
                            <option value="lb">lb</option>
                            <option value="oz">oz</option>
                            <option value="piece">piece</option>
                            <option value="liter">liter</option>
                            <option value="ml">ml</option>
                            <option value="pack">pack</option>
                        </select>
                    </div>
                </div>

                <!-- Local Government Address -->
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700">Local Government</label>
                    <select name="product_address" required class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                        <option value="" disabled selected>Select Local Government</option>
                        <option value="Arjundhara Municipality">Arjundhara Municipality</option>
                        <option value="Barhadashi Rural Municipality">Barhadashi Rural Municipality</option>
                        <option value="Bhadrapur Municipality">Bhadrapur Municipality</option>
                        <option value="Birtamod Municipality">Birtamod Municipality</option>
                        <option value="Budhabare Rural Municipality">Budhabare Rural Municipality</option>
                        <option value="Damak Municipality">Damak Municipality</option>
                        <option value="Gauradaha Municipality">Gauradaha Municipality</option>
                        <option value="Gauriganj Rural Municipality">Gauriganj Rural Municipality</option>
                        <option value="Haldibari Rural Municipality">Haldibari Rural Municipality</option>
                        <option value="Jhapa Rural Municipality">Jhapa Rural Municipality</option>
                        <option value="Kachankawal Rural Municipality">Kachankawal Rural Municipality</option>
                        <option value="Kamal Rural Municipality">Kamal Rural Municipality</option>
                        <option value="Mechinagar Municipality">Mechinagar Municipality</option>
                    </select>
                </div>

                <!-- Image Upload -->
                <div>
                    <label class="block text-gray-600 mb-1">Product Image</label>
                    <input type="file" name="product_image" accept="image/*" required class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>

                <!-- Submit -->
                <div class="text-center pt-3">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-medium px-4 py-2 rounded-lg transition-all shadow">
                        🚀 Sell Product
                    </button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
