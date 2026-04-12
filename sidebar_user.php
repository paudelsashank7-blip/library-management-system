<?php
$current = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <a href="dashboard_user.php" class="<?php if($current=='dashboard_user.php') echo 'active'; ?>">Dashboard</a>
    <a href="view_books.php" class="<?php if($current=='view_books.php') echo 'active'; ?>">View Books</a>
    <a href="issue_book.php" class="<?php if($current=='issue_book.php') echo 'active'; ?>">Issue Book</a>
    <a href="my_books.php" class="<?php if($current=='my_books.php') echo 'active'; ?>">My Books</a>
    <a href="return_book.php" class="<?php if($current=='return_book.php') echo 'active'; ?>">Return Book</a>
    <a href="logout.php">Logout</a>
</div>