<?php
require_once 'components/conn.php';

$errors = [];
$allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
$maxFileSize = 2 * 1024 * 1024;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = htmlspecialchars(trim($_POST['first_name'] ?? ''));
    $lastName = htmlspecialchars(trim($_POST['last_name'] ?? ''));
    $phoneNumber = htmlspecialchars(trim($_POST['phone_number'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $province = htmlspecialchars(trim($_POST['province'] ?? ''));
    $district = htmlspecialchars(trim($_POST['district'] ?? ''));
    $localGovernment = htmlspecialchars(trim($_POST['local_government'] ?? ''));

    $profilePic = '';
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['profile_pic'];
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $allowedExtensions)) {
            $errors['profile_pic'] = 'Only JPG, JPEG, PNG & GIF files are allowed';
        } elseif ($file['size'] > $maxFileSize) {
            $errors['profile_pic'] = 'File size must be less than 2MB';
        } else {
            $uploadDir = 'uploads/profile_pics/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $filename = uniqid() . '.' . $extension;
            $destination = $uploadDir . $filename;
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $profilePic = $destination;
            } else {
                $errors['profile_pic'] = 'Failed to upload image';
            }
        }
    }

    if (empty($firstName)) $errors['first_name'] = 'First name is required';
    if (empty($lastName)) $errors['last_name'] = 'Last name is required';
    if (empty($phoneNumber)) $errors['phone_number'] = 'Phone number is required';
    if (empty($password)) $errors['password'] = 'Password is required';
    if (empty($confirmPassword)) $errors['confirm_password'] = 'Confirm password is required';
    if ($password !== $confirmPassword) $errors['confirm_password'] = 'Passwords do not match';
    if (empty($province)) $errors['province'] = 'Province is required';
    if (empty($district)) $errors['district'] = 'District is required';
    if (empty($localGovernment)) $errors['local_government'] = 'Local Government is required';

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO farmer_farmer (
            first_name, last_name, phone_number, password,
            province, district, local_government,
            profile_pic, is_active, created_at, updated_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, NOW(), NOW())");
        $stmt->bind_param(
            "ssssssss",
            $firstName, $lastName, $phoneNumber, $hashedPassword,
            $province, $district, $localGovernment,
            $profilePic
        );
        if ($stmt->execute()) {
            echo "<script>window.location.href = './login.php';</script>";
            exit();
        } else {
            $errors['database'] = 'Registration failed: ' . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Farmer Registration</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .file-upload { position: relative; display: inline-block; }
        .file-upload-input {
            position: absolute; left: 0; top: 0;
            opacity: 0; width: 100%; height: 100%;
            cursor: pointer;
        }
        .preview-image {
            max-width: 150px; max-height: 150px;
            display: block; margin: 10px auto;
            border-radius: 50%; object-fit: cover;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-green-50 to-blue-50">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-2xl bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="md:flex">
                <div class="hidden md:block md:w-1/2 bg-gradient-to-b from-green-400 to-blue-500 p-8 flex items-center justify-center text-white text-center">
                    <i class="fas fa-user-circle text-8xl mb-4 opacity-80"></i>
                    <div>
                        <h2 class="text-2xl font-bold">Join Our Farming Community</h2>
                        <p class="mt-2 opacity-90">Register now to access exclusive farmer resources</p>
                    </div>
                </div>
                <div class="w-full md:w-1/2 p-8">
                    <h1 class="text-2xl font-bold text-center mb-6 text-gray-800">
                        <i class="fas fa-user-plus mr-2 text-green-500"></i> Farmer Registration
                    </h1>

                    <?php if (isset($errors['database'])): ?>
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <?= $errors['database']; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-4" enctype="multipart/form-data">
                        <div class="text-center">
                            <div class="file-upload inline-block">
                                <label for="profile-upload" class="cursor-pointer">
                                    <div class="w-24 h-24 rounded-full bg-gray-200 mx-auto flex items-center justify-center overflow-hidden border-2 border-dashed border-gray-300 hover:border-green-400 transition">
                                        <img id="image-preview" src="#" alt="Preview" class="preview-image hidden">
                                        <span id="upload-icon" class="text-gray-400"><i class="fas fa-camera text-2xl"></i></span>
                                    </div>
                                </label>
                                <input id="profile-upload" type="file" name="profile_pic" class="file-upload-input" accept="image/*">
                            </div>
                            <?php if (isset($errors['profile_pic'])): ?>
                                <p class="text-red-500 text-xs mt-1"><?= $errors['profile_pic']; ?></p>
                            <?php endif; ?>
                            <p class="text-xs text-gray-500 mt-1">Click to upload profile photo (max 2MB)</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1 text-gray-700">First Name</label>
                                <input type="text" name="first_name" required class="w-full px-3 py-2 border rounded-lg" value="<?= htmlspecialchars($_POST['first_name'] ?? ''); ?>">
                                <?php if (isset($errors['first_name'])): ?>
                                    <p class="text-red-500 text-xs mt-1"><?= $errors['first_name']; ?></p>
                                <?php endif; ?>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1 text-gray-700">Last Name</label>
                                <input type="text" name="last_name" required class="w-full px-3 py-2 border rounded-lg" value="<?= htmlspecialchars($_POST['last_name'] ?? ''); ?>">
                                <?php if (isset($errors['last_name'])): ?>
                                    <p class="text-red-500 text-xs mt-1"><?= $errors['last_name']; ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">Phone Number</label>
                            <input type="tel" name="phone_number" required class="w-full px-3 py-2 border rounded-lg" value="<?= htmlspecialchars($_POST['phone_number'] ?? ''); ?>">
                            <?php if (isset($errors['phone_number'])): ?>
                                <p class="text-red-500 text-xs mt-1"><?= $errors['phone_number']; ?></p>
                            <?php endif; ?>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">Password</label>
                            <input type="password" name="password" required class="w-full px-3 py-2 border rounded-lg">
                            <?php if (isset($errors['password'])): ?>
                                <p class="text-red-500 text-xs mt-1"><?= $errors['password']; ?></p>
                            <?php endif; ?>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">Confirm Password</label>
                            <input type="password" name="confirm_password" required class="w-full px-3 py-2 border rounded-lg">
                            <?php if (isset($errors['confirm_password'])): ?>
                                <p class="text-red-500 text-xs mt-1"><?= $errors['confirm_password']; ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="space-y-4">
                            <h3 class="text-lg font-medium text-gray-700 border-b pb-2">Address Information</h3>
                            <div>
                                <label class="block text-sm font-medium mb-1 text-gray-700">Province</label>
                                <select name="province" class="w-full px-3 py-2 border rounded-lg bg-gray-100" required>
                                    <option value="Province No. 1" selected>Koshi</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1 text-gray-700">District</label>
                                <select name="district" class="w-full px-3 py-2 border rounded-lg" required>
                                    <option value="Jhapa" selected>Jhapa</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1 text-gray-700">Local Government</label>
                                <select name="local_government" class="w-full px-3 py-2 border rounded-lg" required>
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
                        </div>

                        <button type="submit" class="w-full bg-green-500 text-white py-3 rounded-lg hover:bg-green-600">Register Now</button>
                        <p class="text-center text-sm text-gray-600 mt-2">Already have an account? <a href="login.php" class="text-green-600">Sign in here</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JS: Image Preview -->
    <script>
        document.getElementById('profile-upload').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    document.getElementById('image-preview').src = event.target.result;
                    document.getElementById('image-preview').classList.remove('hidden');
                    document.getElementById('upload-icon').classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>

</html>
