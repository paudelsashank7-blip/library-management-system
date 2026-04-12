<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Library</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI&display=swap" rel="stylesheet">
    
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <h2>📚 Library</h2>
    <div>
        <a href="login.php" class="btn">Login</a>
        <a href="signup.php" class="btn">Signup</a>
    </div>
</div>
<div class="container">
    <p style="text-align:center; font-size:18px;">
        Discover, Issue and Manage Books Easily 📚
    </p>
</div>
<!-- HERO -->
<div class="hero">

    <div class="hero-content">
        <h1>📚 Welcome to Digital Library</h1>
        <p>Discover, issue and manage books easily</p>

        <a href="view_books.php" class="btn">Explore Books</a>
    </div>

</div>

<!-- CONTENT -->
<div class="container">

    <h2>📖 Featured Books</h2>

    <div class="grid">

    <?php
    $result = mysqli_query($conn,"SELECT * FROM books LIMIT 6");
    while($row = mysqli_fetch_assoc($result)) {
    ?>

        <div class="card">
           <img src="images/<?php echo $row['image']; ?>" alt="book">
            <h3><?php echo $row['title']; ?></h3>
            <p><?php echo $row['author']; ?></p>
        </div>
    
    <?php } ?>

    </div>

</div>

<!-- FOOTER -->
<div class="footer">
    <p>Library Management System © 2026</p>
</div>

</body>
</html>