<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: governmentlogin.php");
    exit();
}

include('../components/conn.php');

$uploadError = '';
$successMessage = '';

// Handle new post creation
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $admin_name = $_SESSION['admin_username'];
    $title = mysqli_real_escape_string($conn, $_POST['post_title']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    if (!empty($title) && !empty($message) && isset($_FILES["post_image"]) && $_FILES["post_image"]["error"] === 0) {
        $targetDir = "../uploads/post_img/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $imageName = basename($_FILES["post_image"]["name"]);
        $uniqueName = uniqid() . "_" . $imageName;
        $targetFile = $targetDir . $uniqueName;

        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($imageFileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["post_image"]["tmp_name"], $targetFile)) {
                $relativePath = str_replace('../', '', $targetFile);
                $sql = "INSERT INTO governmentportal (post_admin_name, post_title, message, post_image_path) 
                        VALUES ('$admin_name', '$title', '$message', '$relativePath')";
                if (mysqli_query($conn, $sql)) {
                    $successMessage = "Post created successfully!";
                } else {
                    $uploadError = "Database insertion failed.";
                }
            } else {
                $uploadError = "Image upload failed.";
            }
        } else {
            $uploadError = "Only JPG, JPEG, PNG & GIF files are allowed.";
        }
    } else {
        $uploadError = "Title, message, and image are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?>!</h1>

    <div class="flex justify-between mb-6">
        <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition">Logout</a>
        <div class="space-x-2">
            <a href="manage_posts.php" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition">Manage Posts</a>
            <a href="../government" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">View Portal</a>
        </div>
    </div>

    <?php if (!empty($uploadError)): ?>
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded"><?= htmlspecialchars($uploadError) ?></div>
    <?php elseif (!empty($successMessage)): ?>
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded"><?= htmlspecialchars($successMessage) ?></div>
    <?php endif; ?>

    <!-- Post Form -->
    <h2 class="text-xl font-semibold mb-4">Create a Post</h2>
    <form method="POST" enctype="multipart/form-data" class="space-y-4 mb-8">
        <div>
            <label class="block text-gray-700 mb-1">Post Title<span class="text-red-500">*</span></label>
            <input type="text" name="post_title" required class="w-full px-3 py-2 border rounded">
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Message<span class="text-red-500">*</span></label>
            <textarea name="message" rows="3" required class="w-full px-3 py-2 border rounded"></textarea>
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Image<span class="text-red-500">*</span></label>
            <input type="file" name="post_image" accept="image/*" required class="w-full border p-2 rounded">
        </div>

        <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 transition">Submit Post</button>
    </form>
</div>

</body>
</html>
