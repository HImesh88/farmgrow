<?php
include('../components/conn.php');
$sql = "SELECT * FROM governmentportal ORDER BY post_date DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Government Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 min-h-screen">

    <!-- Header -->
    <header class="bg-white px-4 py-2.5 shadow-sm flex justify-between items-center sticky top-0 z-10">
        <div class="text-xl font-bold text-gray-800">
            Farm<span class="text-green-600">Grow</span>
        </div>
        <a href="/" class="text-white bg-green-600 px-2.5 py-1 rounded text-md hover:bg-green-700 transition">
            ← Back
        </a>
    </header>

    <!-- Main Content -->
    <main class="max-w-2xl mx-auto px-3 py-4 space-y-3">

        <h2 class="text-md font-bold text-gray-800 mb-3 border-b pb-1.5 border-green-600">
            🌿 Government Updates
        </h2>

        <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="bg-white rounded-lg shadow p-3 hover:shadow-md transition space-y-2 border border-gray-300">

            <!-- Post Header -->
            <div class="flex justify-between text-xs text-gray-500">
                <span>
                    <?= htmlspecialchars($row['post_date']) ?>
                </span>
                <span class="text-green-700 font-medium">👤
                    <?= htmlspecialchars($row['post_admin_name']) ?>
                </span>
            </div>

            <!-- Post Title -->
            <?php if (!empty($row['post_title'])): ?>
            <h3 class="text-lg font-semibold text-gray-900">
                <?= htmlspecialchars($row['post_title']) ?>
            </h3>
            <?php endif; ?>

            <!-- Message -->
            <p class="text-gray-800 text-sm leading-snug whitespace-pre-line">
                <?= htmlspecialchars($row['message']) ?>
            </p>

            <!-- Image Preview -->
            <?php if (!empty($row['post_image_path'])): ?>
    <div class="pt-1 flex justify-center">
        <a href="/<?= htmlspecialchars($row['post_image_path']) ?>" target="_blank">
            <img src="/<?= htmlspecialchars($row['post_image_path']) ?>"
                 alt="Post Image"
                 class="max-w-60 h-auto rounded border-2 border-gray-300 hover:scale-[1.02] transition">
        </a>
    </div>
<?php endif; ?>
        </div>
        <?php endwhile; ?>
        <?php else: ?>
        <div class="text-gray-600 bg-white rounded p-2 shadow text-center text-sm border border-gray-300">
            No posts available yet.
        </div>
        <?php endif; ?>

    </main>

    <!-- Footer -->
    <footer class="text-center text-xs text-gray-500 py-3 border-t border-gray-200 mt-4">
        ©
        <?= date("Y") ?> FarmGrow
    </footer>

</body>

</html>