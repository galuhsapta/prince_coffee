<?php
session_start();

if (isset($_SESSION['level'])) {
    if ($_SESSION['level'] != "") {
        header("location:../dashboard");
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="css/login.css">
</head>

<body>

    <div class="container">
        <div class="form_area">
            <p class="title">Login</p>
            <form action="cek_login.php" method="POST">
                <div class="form_group">
                    <label class="sub_title" for="username">Username</label>
                    <input type="text" id="username" placeholder="Enter your username" name="username" class="form_style" required>
                </div>
                <div class="form_group">
                    <label class="sub_title" for="password">Password</label>
                    <input type="password" placeholder="Enter your Password" id="password" name="password" class="form_style" required>
                </div>
                <div>
                    <button class="btn" type="submit">LOGIN</button>
                </div>
            </form>
            <button class="btn2" type="submit" onclick="window.location.href='register.php'">REGISTER</button>
        </div>

</body>

</html>