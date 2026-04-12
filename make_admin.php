<?php
include("config.php");
$id = $_GET['id'];

mysqli_query($conn,"UPDATE users SET role='admin' WHERE id=$id");

header("Location: dashboard_admin.php");
?>