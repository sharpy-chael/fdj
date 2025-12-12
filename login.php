<?php
ob_start();  // Prevent blank page (buffer output)
session_start();
include("connect.php");

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password_hash'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];


            if ($user['role'] === 'admin') {
                $query = "SELECT * FROM admin WHERE user_id = '{$user['id']}' LIMIT 1";
                $result = mysqli_query($con, $query);

                if ($result && mysqli_num_rows($result) > 0) {
                    $nurse = mysqli_fetch_assoc($result);
                    $_SESSION['FirstName'] = $nurse['FirstName'];
                    $_SESSION['LastName'] = $nurse['LastName'];
                    $_SESSION['MiddleName'] = $nurse['MiddleName'];
                    $_SESSION['Position'] = $nurse['Position'];
                }

                header("Location: admin.php");
                exit;
            }


            elseif ($user['role'] === 'user') {
                $query = "SELECT * FROM member WHERE user_id = '{$user['id']}' LIMIT 1";
                $result = mysqli_query($con, $query);

                if ($result && mysqli_num_rows($result) > 0) {
                    $teacher = mysqli_fetch_assoc($result);
                    $_SESSION['FirstName'] = $teacher['FirstName'];
                    $_SESSION['LastName'] = $teacher['LastName'];
                    $_SESSION['MiddleName'] = $teacher['MiddleName'];
                }

                header("Location: home.php");
                exit;
            }


        } else {
            $_SESSION['error'] = "Incorrect password";
            header("Location: login.php");
            exit;
        }

    } else {
        $_SESSION['error'] = "Email not found";
        header("Location: login.php");
        exit;
    }
}

ob_end_flush(); // End buffering
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SK FDJ Login Form</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="logo">
            <img style="height: 45px;" src="image.png" alt="Logo">
        </div>
        <div class="h">
            <h1>Welcome to FDJ E-LIBRARY</h1>
        </div>
    </header>

    <div class="login-container">
        <h2>Login</h2>
        <form action="login.php" method="post">
            <label>Email
                <input type="email" name="email" placeholder="Email" required><br>
            </label>
            <label>Password
                <input type="password" name="password" placeholder="Password" required><br>
            </label>
            <button type="submit" name="login">Login</button>
        </form>

        <div class="signup-option">
            <p>Don't have an account? <a href="register.php">Sign up here</a></p>
        </div>
    </div>

    <footer>
        <p><b>&copy; 2025 SK FDJ E-LIBRARY. All rights reserved.</b></p>
    </footer>
</body>
</html>