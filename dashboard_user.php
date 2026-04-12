<?php
session_start();
if($_SESSION['role']!="user"){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="sidebar">
    <a href="dashboard_user.php">Dashboard</a>
    <a href="view_books.php">View Books</a>
    <a href="issue_book.php">Issue Book</a>
    <a href="my_books.php">My Books</a>
    <a href="return_book.php">Return Book</a>
    <a href="logout.php">Logout</a>
</div>

<div class="content">
    <h2>User Dashboard</h2>

    <div class="grid">
        <div class="card">📖 Browse Books</div>
        <div class="card">📤 Issue Book</div>
        <div class="card">🔄 Return Book</div>
    </div>
</div>

</body>
</html>