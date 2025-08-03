<?php
session_start();
require_once 'components/conn.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$fullName = $_SESSION['full_name'] ?? '';
$phoneNumber = $_SESSION['phone_number'] ?? '';
$profilePic = $_SESSION['profile_pic'] ?? 'default.png';
$address = $_SESSION['local_government'] ?? '';

// Fetch user's own products
$product_stmt = $conn->prepare("SELECT * FROM products WHERE product_owner_number = ? ORDER BY created_at DESC");
$product_stmt->bind_param("s", $phoneNumber);
$product_stmt->execute();
$my_products = $product_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'soft-pink': '#ffd6e7',
            'coral': '#ff7e8a',
            'lavender': '#e2d4ff',
          }
        }
      }
    }
  </script>
</head>
<body class="bg-[#fff5f7]">
  <div class="w-full bg-gradient-to-r from-soft-pink to-lavender rounded-b-3xl shadow-sm p-4">
    <div class="max-w-4xl mx-auto flex flex-wrap gap-4 items-center justify-between">
      <div class="flex items-center space-x-4">
        <div class="relative">
          <img src="<?= htmlspecialchars($profilePic) ?>" alt="Profile" class="w-14 h-14 rounded-full border-4 border-white/80 object-cover shadow-md">
          <div class="absolute -bottom-1 -right-1 bg-coral w-5 h-5 rounded-full border-2 border-white flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-white" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
          </div>
        </div>
        <div>
          <h1 class="text-xl font-bold text-gray-800"><?= htmlspecialchars($fullName) ?></h1>
          <p class="text-sm text-gray-600 flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
            </svg>
            <?= htmlspecialchars($phoneNumber) ?>
          </p>
        </div>
      </div>
      <div class="flex gap-2 items-center w-full sm:w-auto justify-center sm:justify-end">
        <a href="logout.php" class="bg-white/90 hover:bg-white text-coral px-4 py-2 rounded-full text-sm font-medium shadow-sm flex items-center transition-all">
          <i class="fa fa-sign-out-alt mr-1"></i> Logout
        </a>
        <a href="/" class="bg-white/90 hover:bg-white text-coral px-4 py-2 rounded-full text-sm font-medium shadow-sm flex items-center transition-all">
          <i class="fa fa-arrow-left mr-1"></i> Back
        </a>
      </div>
    </div>
  </div>

  <div class="p-4 sm:p-6 max-w-4xl mx-auto mt-4">
    <?php if (!empty($_SESSION['message'])): ?>
      <div class="mb-4 text-center text-sm text-green-700 bg-green-100 rounded p-2">
        <?= htmlspecialchars($_SESSION['message']) ?>
      </div>
      <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <h2 class="text-xl font-semibold text-gray-800 mb-4 text-center sm:text-left">My Products</h2>

    <?php if ($my_products && $my_products->num_rows > 0): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php while($product = $my_products->fetch_assoc()): ?>
                <div class="bg-white rounded-xl border border-gray-200 shadow hover:shadow-lg transition p-4 flex flex-col text-sm">
                    <?php if (!empty($product['image_path'])): ?>
                        <img src="<?= htmlspecialchars($product['image_path']) ?>" alt="Product Image" class="w-full h-40 object-cover rounded-md mb-3">
                    <?php else: ?>
                        <div class="w-full h-40 bg-gray-100 flex items-center justify-center text-gray-400 rounded-md mb-3">No Image</div>
                    <?php endif; ?>

                    <h3 class="font-semibold text-gray-900 truncate"><?= htmlspecialchars($product['product_name']) ?></h3>
                    <p class="text-gray-600 text-sm line-clamp-2"><?= htmlspecialchars($product['product_desc']) ?></p>
                    <p class="text-gray-800 font-semibold mt-1">₹<?= htmlspecialchars($product['product_price']) ?></p>
                    <p class="text-gray-700"><?= htmlspecialchars($product['product_quantity']) . ' ' . htmlspecialchars($product['unit']) ?></p>
                    <p class="text-xs text-gray-500 pt-2">📍 <?= htmlspecialchars($product['product_address']) ?></p>
                    <p class="text-xs text-gray-500">Expires: <?= htmlspecialchars($product['product_expire']) ?></p>

                    <!-- Delete Button -->
                   <form action="delete_product.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');" class="mt-2">
    <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>">
    <input type="hidden" name="created_at" value="<?= htmlspecialchars($product['created_at']) ?>">
    <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-600 px-3 py-1 rounded-full text-xs font-medium transition">
        <i class="fa fa-trash mr-1"></i> Delete
    </button>
</form>

                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="text-gray-500 text-center mt-6">You have not listed any products yet.</p>
    <?php endif; ?>
  </div>
</body>
</html>

<?php
$product_stmt->close();
$conn->close();
?>
