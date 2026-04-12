<?php
include("config.php");

if(isset($_POST['signup'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $check = mysqli_query($conn,"SELECT * FROM users WHERE username='$u'");

    if(mysqli_num_rows($check)>0){
        $error = "Username already exists";
    } else {
        mysqli_query($conn,"INSERT INTO users(username,password,role) VALUES('$u','$p','user')");
        $success = "Signup successful!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<title>Signup</title>
</head>
<body>

<div class="auth-container">

<div class="auth-box">
    <h2>Create Account</h2>
    <p class="sub">Join the system</p>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>

    <form method="POST">
        <input name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="signup" class="btn btn-full">Signup</button>
    </form>

    <p class="switch">
        Already have an account? <a href="login.php">Login</a>
    </p>
</div>

</div>

</body>
</html>