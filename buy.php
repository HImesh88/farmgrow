<?php
require_once 'components/conn.php';
session_start();

if (!isset($_SESSION['phone_number'])) {
    echo "<p class='text-center mt-10 text-red-500'>Please log in to view products.</p>";
    exit;
}

$phone = $_SESSION['phone_number'];

// Fetch user info
$user_stmt = $conn->prepare("SELECT district, local_government FROM farmer_farmer WHERE phone_number = ?");
$user_stmt->bind_param("s", $phone);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();

if (!$user) {
    echo "<p class='text-center mt-10 text-red-500'>User profile not found.</p>";
    exit;
}

$user_district = $user['district'];
$user_lg = $user['local_government'];

// Handle selected filter
$selected_area = $_GET['filter'] ?? 'district';

// Use `added_at` for LIFO ordering
if ($selected_area === 'district') {
    $product_stmt = $conn->prepare("SELECT * FROM products WHERE district = ? ORDER BY added_at DESC");
    $product_stmt->bind_param("s", $user_district);
    $area_label = "District: " . $user_district;
} else {
    $product_stmt = $conn->prepare("SELECT * FROM products WHERE product_address = ? ORDER BY added_at DESC");
    $product_stmt->bind_param("s", $selected_area);
    $area_label = "Local Area: " . $selected_area;
}

$product_stmt->execute();
$products = $product_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>FarmGrow | Products</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

<!-- Header -->
<header class="bg-gray-100 px-4 sm:px-6 py-4 flex flex-col sm:flex-row justify-between items-center shadow-sm gap-2">
    <div class="text-2xl font-bold">Farm<span class="text-green-700">Grow</span></div>
    <a href="/" class="bg-green-600 text-white text-sm px-4 py-2 rounded-md hover:bg-green-700 transition">
        ← Back
    </a>
</header>

<main class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Filter and Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <h1 class="text-xl sm:text-2xl font-semibold text-gray-800"><?= htmlspecialchars($area_label) ?></h1>
        <form method="get" class="flex flex-wrap gap-2 items-center">
            <label for="filter" class="text-sm text-gray-700">View products from:</label>
            <select name="filter" id="filter" onchange="this.form.submit()" class="border border-gray-300 rounded-md px-3 py-2 text-sm">
                <option value="district" <?= ($selected_area === 'district') ? 'selected' : '' ?>>
                    All in <?= htmlspecialchars($user_district) ?>
                </option>
                <!-- Municipalities list -->
                <option value="Arjundhara Municipality" <?= ($selected_area === 'Arjundhara Municipality') ? 'selected' : '' ?>>Arjundhara Municipality</option>
                <option value="Barhadashi Rural Municipality" <?= ($selected_area === 'Barhadashi Rural Municipality') ? 'selected' : '' ?>>Barhadashi Rural Municipality</option>
                <option value="Bhadrapur Municipality" <?= ($selected_area === 'Bhadrapur Municipality') ? 'selected' : '' ?>>Bhadrapur Municipality</option>
                <option value="Birtamod Municipality" <?= ($selected_area === 'Birtamod Municipality') ? 'selected' : '' ?>>Birtamod Municipality</option>
                <option value="Budhabare Rural Municipality" <?= ($selected_area === 'Budhabare Rural Municipality') ? 'selected' : '' ?>>Budhabare Rural Municipality</option>
                <option value="Damak Municipality" <?= ($selected_area === 'Damak Municipality') ? 'selected' : '' ?>>Damak Municipality</option>
                <option value="Gauradaha Municipality" <?= ($selected_area === 'Gauradaha Municipality') ? 'selected' : '' ?>>Gauradaha Municipality</option>
                <option value="Gauriganj Rural Municipality" <?= ($selected_area === 'Gauriganj Rural Municipality') ? 'selected' : '' ?>>Gauriganj Rural Municipality</option>
                <option value="Haldibari Rural Municipality" <?= ($selected_area === 'Haldibari Rural Municipality') ? 'selected' : '' ?>>Haldibari Rural Municipality</option>
                <option value="Jhapa Rural Municipality" <?= ($selected_area === 'Jhapa Rural Municipality') ? 'selected' : '' ?>>Jhapa Rural Municipality</option>
                <option value="Kachankawal Rural Municipality" <?= ($selected_area === 'Kachankawal Rural Municipality') ? 'selected' : '' ?>>Kachankawal Rural Municipality</option>
                <option value="Kamal Rural Municipality" <?= ($selected_area === 'Kamal Rural Municipality') ? 'selected' : '' ?>>Kamal Rural Municipality</option>
                <option value="Mechinagar Municipality" <?= ($selected_area === 'Mechinagar Municipality') ? 'selected' : '' ?>>Mechinagar Municipality</option>
            </select>
        </form>
    </div>

    <!-- Product Grid -->
    <?php if ($products && $products->num_rows > 0): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
            <?php while($row = $products->fetch_assoc()): ?>
                <div class="bg-white rounded-xl border border-gray-200 shadow hover:shadow-lg transition p-3 flex flex-col text-sm">
                    <?php if (!empty($row['image_path'])): ?>
                        <img src="<?= htmlspecialchars($row['image_path']); ?>" alt="Product Image" class="w-full h-40 object-cover rounded-md mb-3">
                    <?php else: ?>
                        <div class="w-full h-40 bg-gray-100 flex items-center justify-center text-gray-400 rounded-md mb-3">No Image</div>
                    <?php endif; ?>

                    <h2 class="font-semibold text-gray-900 truncate"><?= htmlspecialchars($row['product_name']); ?></h2>
                    <p class="text-gray-600 text-sm line-clamp-2"><?= htmlspecialchars($row['product_desc']); ?></p>
                    <p class="text-gray-800 font-semibold mt-1">₹<?= htmlspecialchars($row['product_price']); ?></p>
                    <p class="text-gray-700"><?= htmlspecialchars($row['product_quantity']) . ' ' . htmlspecialchars($row['unit']); ?></p>

                    <div class="mt-2 text-xs text-gray-600">
                        <p>👤 Owner: <span class="text-gray-800 font-medium"><?= htmlspecialchars($row['product_owner']); ?></span></p>
                        <p>📞 Contact: <span class="text-gray-800 font-medium"><?= htmlspecialchars($row['product_owner_number']); ?></span></p>
                    </div>

                    <div class="mt-auto text-xs text-gray-500 pt-2">
                        <p>📍 <?= htmlspecialchars($row['product_address']); ?></p>
                        <p>🗓️ Expires: <?= htmlspecialchars($row['product_expire']); ?></p>
                    </div>

                    <a href="https://wa.me/+977<?= $row['product_owner_number']; ?>?text=Hey%20i%20want%20to%20buy%20your%20<?= urlencode($row['product_name']); ?>" class="mt-3 w-full bg-green-600 text-white py-2 text-sm rounded-md hover:bg-green-700 transition text-center">Buy Now</a>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="text-center text-lg text-gray-500 mt-12">No products found in this area.</p>
    <?php endif; ?>
</main>

</body>
</html>

<?php
$product_stmt->close();
$user_stmt->close();
$conn->close();
?>
