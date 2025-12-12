<?php
session_start();
include('connect.php');

// Redirect to login if not logged in
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['user_email'];

// Fetch user data
$stmt = $conn->prepare("SELECT username, email, pass FROM info WHERE email = ?");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "<script>alert('User not found.');</script>";
    exit();
}

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Update Profile
    if (isset($_POST['update_profile'])) {
        $new_username = trim($_POST['username']);
        $new_email = trim($_POST['email']);

        $stmt = $conn->prepare("UPDATE info SET username = ?, email = ? WHERE email = ?");
        $stmt->bind_param("sss", $new_username, $new_email, $user_email);

        if ($stmt->execute()) {
            echo "<script>alert('Profile updated successfully!');</script>";
            $_SESSION['user_email'] = $new_email;
            $user['username'] = $new_username;
            $user['email'] = $new_email;
            $user_email = $new_email;
        } else {
            echo "<script>alert('Error updating profile: " . $stmt->error . "');</script>";
        }
        $stmt->close();
    }

    // Change Password
    if (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if (password_verify($current_password, $user['pass'])) {
            if ($new_password === $confirm_password) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE info SET pass = ? WHERE email = ?");
                $stmt->bind_param("ss", $hashed_password, $user_email);

                if ($stmt->execute()) {
                    echo "<script>alert('Password changed successfully!');</script>";
                } else {
                    echo "<script>alert('Error changing password: " . $stmt->error . "');</script>";
                }
                $stmt->close();
            } else {
                echo "<script>alert('New passwords do not match.');</script>";
            }
        } else {
            echo "<script>alert('Current password is incorrect.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile | SK FDJ</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen p-4 md:p-10">

<?php include('header.php'); ?>

<div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-8 mt-10">

    <!-- Profile Update -->
    <div class="glass p-6">
        <h2 class="text-xl font-semibold text-blue-600 mb-4 text-center"><i class="fas fa-user-edit mr-2"></i>Update Profile</h2>
        <form method="POST" class="space-y-4">
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']); ?>" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-200" required>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-200" required>
            <button type="submit" name="update_profile" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded transition">Update Profile</button>
        </form>
    </div>

    <!-- Password Change -->
    <div class="glass p-6">
        <h2 class="text-xl font-semibold text-blue-600 mb-4 text-center"><i class="fas fa-key mr-2"></i>Change Password</h2>
        <form method="POST" class="space-y-4">
            <input type="password" name="current_password" placeholder="Current Password" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-200" required>
            <input type="password" name="new_password" placeholder="New Password" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-200" required>
            <input type="password" name="confirm_password" placeholder="Confirm New Password" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-200" required>
            <button type="submit" name="change_password" class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-2 rounded transition">Change Password</button>
        </form>
    </div>

</div>

</body>
</html>