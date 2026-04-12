<?php
session_start();
include("config.php");

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = mysqli_query($conn,"SELECT * FROM users WHERE username='$u' AND password='$p'");

    if(mysqli_num_rows($q)>0){
        $data = mysqli_fetch_assoc($q);

        $_SESSION['user'] = $data['id'];
        $_SESSION['role'] = $data['role'];

        if($data['role']=="admin"){
            header("Location: dashboard_admin.php");
        } else {
            header("Location: dashboard_user.php");
        }
        exit();
    } else {
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<title>Login</title>
</head>
<body>

<div class="auth-container">

<div class="auth-box">
    <h2>Welcome Back</h2>
    <p class="sub">Login to your account</p>

    <?php if(isset($error)) { ?>
        <p class="error"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST">
        <input name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login" class="btn btn-full">Login</button>
    </form>

    <p class="switch">
        Don't have an account? <a href="signup.php">Signup</a>
    </p>
</div>

</div>

</body>
</html>