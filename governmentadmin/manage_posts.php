<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: governmentlogin.php");
    exit();
}

include('../components/conn.php');

// Handle deletion using POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $postid = (int) $_POST['delete_id'];

    // Get image path before deleting
    $res = mysqli_query($conn, "SELECT post_image_path FROM governmentportal WHERE postid = $postid");
    $row = mysqli_fetch_assoc($res);
    if ($row && !empty($row['post_image_path'])) {
        $imagePath = '../' . $row['post_image_path'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    // Delete post
    mysqli_query($conn, "DELETE FROM governmentportal WHERE postid = $postid");
    header("Location: manage_posts.php");
    exit();
}

// Fetch posts
$adminName = $_SESSION['admin_username'];
$query = "SELECT * FROM governmentportal WHERE post_admin_name = '$adminName' ORDER BY post_date DESC";
$posts = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Posts</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-4">
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-bold">Manage Your Posts</h1>
        <div class="space-x-2">
            <a href="index.php" class="bg-blue-600 text-white px-3 py-1.5 rounded hover:bg-blue-700 transition">← Dashboard</a>
            <a href="logout.php" class="bg-red-500 text-white px-3 py-1.5 rounded hover:bg-red-600 transition">Logout</a>
        </div>
    </div>

    <?php if (mysqli_num_rows($posts) > 0): ?>
        <div class="space-y-4">
            <?php while ($post = mysqli_fetch_assoc($posts)): ?>
                <div class="border border-gray-300 rounded p-4 shadow hover:shadow-md transition bg-white">
                    <div class="flex justify-between text-sm text-gray-500">
                        <span><?= htmlspecialchars($post['post_date']) ?></span>
                        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this post?');">
                            <input type="hidden" name="delete_id" value="<?= $post['postid'] ?>">
                            <button type="submit" class="text-red-600 hover:underline">🗑 Delete</button>
                        </form>
                    </div>
                    <?php if (!empty($post['post_title'])): ?>
                        <h3 class="text-lg font-semibold text-gray-800 mt-1"><?= htmlspecialchars($post['post_title']) ?></h3>
                    <?php endif; ?>
                    <p class="text-gray-700 mt-1 whitespace-pre-line"><?= htmlspecialchars($post['message']) ?></p>

                    <?php if (!empty($post['post_image_path'])): ?>
                        <div class="mt-2">
                            <img src="/<?= htmlspecialchars($post['post_image_path']) ?>" alt="Post Image"
                                 class="max-w-20 rounded border border-gray-300">
                        </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="text-center text-gray-600">No posts created yet.</div>
    <?php endif; ?>
</div>
</body>
</html>
