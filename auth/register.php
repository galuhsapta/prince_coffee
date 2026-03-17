<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="css/register.css">
</head>
<body>
      <!-- From Uiverse.io by mi-series --> 
<div class="container">
    <div class="form_area">
        <p class="title">REGISTER</p>
        <form action="proses_register.php" method="POST">
            <div class="form_group">
                <label class="sub_title" for="name">Name</label>
                <input placeholder="Enter your full name" class="form_style" type="text"  id="nama_user" name="nama_user" required>
            </div>
            <div class="form_group">
                <label class="sub_title" for="username">Username</label>
                <input placeholder="Enter your Username" class="form_style" type="text" id="username" name="username" required>
            </div>
            <div class="form_group">
                <label class="sub_title" for="password">Password</label>
                <input placeholder="Enter your password" class="form_style" type="password" id="password" name="password" required>
            </div>
            <input type="hidden" name="level" value="5">
            <div>
                <button class="btn">SIGN UP</button>
                <p>Have an Account? <a class="link" href="index.php">Login Here!</a></p><a class="link" href="">
            </a></div><a class="link" href="">
        
    </a></form></div><a class="link" href="">
</a></div>
</body>
</html>