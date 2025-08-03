<?php
require_once 'components/conn.php';
session_start();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phoneNumber = htmlspecialchars(trim($_POST['phone_number'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (empty($phoneNumber)) $errors['phone_number'] = 'Phone number is required';
    if (empty($password)) $errors['password'] = 'Password is required';

    if (empty($errors)) {
        // local_government 
        $stmt = $conn->prepare("SELECT id, first_name, last_name, phone_number, password, profile_pic, local_government FROM farmer_farmer WHERE phone_number = ?");
        $stmt->bind_param("s", $phoneNumber);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['full_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['phone_number'] = $user['phone_number'];
                $_SESSION['profile_pic'] = $user['profile_pic'];
                $_SESSION['local_government'] = $user['local_government'];

                header("Location: /");
                exit();
            } else {
                $errors['login'] = 'Invalid credentials';
            }
        } else {
            $errors['login'] = 'Invalid credentials';
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://kit.fontawesome.com/a2d04b7f6d.js" crossorigin="anonymous"></script>
</head>
<body class="bg-gradient-to-r from-green-100 to-blue-100 min-h-screen flex items-center justify-center p-4">
  <div class="w-full max-w-md bg-white shadow-lg rounded-2xl overflow-hidden">
    <!-- Decorative top bar -->
    <div class="h-2 bg-gradient-to-r from-green-500 to-blue-500"></div>

    <div class="p-8">
      <!-- Logo and Title -->
      <div class="text-center mb-6">
        <div class="w-20 h-20 bg-gradient-to-r from-green-400 to-blue-500 rounded-full flex items-center justify-center mx-auto shadow-md">
          <i class="fas fa-tractor text-white text-3xl">F<span class="text-green-600">G</span></i>
        </div>
        <h1 class="text-2xl font-bold text-gray-800 mt-4">Welcome Back</h1>
        <p class="text-gray-600">Sign in to your farmer account</p>
      </div>

      <!-- Error Message -->
      <?php if (!empty($errors['login'])): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-4">
          <p><i class="fas fa-exclamation-circle mr-2"></i><?php echo $errors['login']; ?></p>
        </div>
      <?php endif; ?>

      <form method="POST" class="space-y-5">
        <!-- Phone Number -->
        <div>
          <label for="phone_number" class="block text-sm font-medium text-gray-700">
            <i class="fas fa-phone-alt text-green-500 mr-1"></i> Phone Number
          </label>
          <input 
            type="tel" 
            name="phone_number" 
            id="phone_number"
            class="mt-1 w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400"
            placeholder="Enter phone number"
            value="<?php echo htmlspecialchars($_POST['phone_number'] ?? ''); ?>"
            required
          >
          <?php if (!empty($errors['phone_number'])): ?>
            <p class="text-sm text-red-600 mt-1"><?php echo $errors['phone_number']; ?></p>
          <?php endif; ?>
        </div>

        <!-- Password -->
        <div>
          <label for="password" class="block text-sm font-medium text-gray-700">
            <i class="fas fa-lock text-green-500 mr-1"></i> Password
          </label>
          <input 
            type="password" 
            name="password" 
            id="password"
            class="mt-1 w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400"
            placeholder="Enter password"
            required
          >
          <?php if (!empty($errors['password'])): ?>
            <p class="text-sm text-red-600 mt-1"><?php echo $errors['password']; ?></p>
          <?php endif; ?>
        </div>

        <!-- Login Button -->
        <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition">
          <i class="fas fa-sign-in-alt mr-2"></i> Sign In
        </button>
      </form>

      <!-- Sign Up Link -->
      <div class="mt-6 text-center">
        <p class="text-sm text-gray-600">
          Don't have an account?
          <a href="signup.php" class="text-green-600 hover:underline font-medium">Sign up here</a>
        </p>
      </div>
    </div>
  </div>
</body>
</html>
