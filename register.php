<?php
include ("connect.php");
if(!isset($_SESSION['email'])){
    header("Location: register.php");
    exit();
}

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (email, password_hash, role) VALUES (?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("sss", $email, $password, $role);
    $stmt->execute();
    $user_id = $stmt->insert_id;


    if($role === 'admin'){
        $FirstName = $_POST['FirstName'];
        $MiddleName = $_POST['MiddleName'];
        $LastName = $_POST['LastName'];
        $department = $_POST['Position'];
        $sql2 = "INSERT INTO admin (user_id, Position, FirstName, LastName, MiddleName) VALUES (?, ?, ?, ?, ?)";
        $stmt2 = $con->prepare($sql2);
        $stmt2->bind_param("issss", $user_id, $department, $FirstName, $LastName, $MiddleName);
        $stmt2->execute();
    }

    if($role === 'user'){
        $FirstName = $_POST['FirstName'];
        $MiddleName = $_POST['MiddleName'];
        $LastName = $_POST['LastName'];
        $sql2 = "INSERT INTO students (user_id, FirstName, LastName, MiddleName) VALUES (?, ?, ?, ?)";
        $stmt2 = $con->prepare($sql2);
        $stmt2->bind_param("isss", $user_id, $FirstName, $LastName, $MiddleName);
        $stmt2->execute();
    }

    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Library Registration</title>
    <link rel="stylesheet" href="css/register.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="title">Registration Form</div>
        <form method="POST">
            <div class="user-details">
                <div class="input-box">
                    <span class="details">Full Name</span>  
                    <input type="text" placeholder="Enter your name" name="fname" required>
                </div>
                <div class="input-box">
                    <span class="details">Username</span>  
                    <input type="text" placeholder="Enter your username" name="uname" required>
                </div>
                <div class="input-box">
                    <span class="details">Email</span>  
                    <input type="text" placeholder="Enter your email" name="email" required>
                </div>
                <div class="input-box">
                    <span class="details">Phone Number</span>  
                    <input type="text" placeholder="Enter your phone" name="number" required>
                </div>
                <div class="input-box">
                    <span class="details">Password</span>  
                    <input type="text" placeholder="Enter your password" name="password" required>
                </div>
                <div class="input-box">
                    <span class="details">Confirm Password</span>  
                    <input type="text" placeholder="Comfirm Password" name="c_pass" required>
                </div>
            </div> 
            <div class="gender-details">
                <input type="radio" name="gender" id="dot-1" value="Male">
                <input type="radio" name="gender" id="dot-2" value="Female">
                <input type="radio" name="gender" id="dot-3" value="Prefer not to say ">
                <span class="gender-title">Gender</span>
                <div class="category">
                   <label for="dot-1">
                        <span class="dot one" value="Male"></span>
                        <span class="gender"value="Male">Male</span>
                   </label> 
                   <label for="dot-2">
                        <span class="dot two" value="Female"></span>
                        <span class="gender" value="Female">Female</span>
                   </label> 
                   <label for="dot-3">
                        <span class="dot three" value="Prefer not to say "></span>
                        <span class="gender" value="Prefer not to say ">Prefer not to say</span>
                   </label> 
                </div>
            </div>
            <div class="button">
                <input type="submit" name="register" value="Register" >
            </div>
        </form>
    </div>
</body>
</html>