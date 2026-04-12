<?php
$current = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">

    <a href="dashboard_admin.php" class="<?php if($current=='dashboard_admin.php') echo 'active'; ?>">
        Dashboard
    </a>

    <a href="add_book.php" class="<?php if($current=='add_book.php') echo 'active'; ?>">
        Add Book
    </a>

    <a href="view_books.php" class="<?php if($current=='view_books.php') echo 'active'; ?>">
        View Books
    </a>

    <a href="approve_books.php" class="<?php if($current=='approve_books.php') echo 'active'; ?>">
        Approve Requests
    </a>
 <a href="logout.php" class="<?php if($current=='logout.php') echo 'active'; ?>">
        Logout
    </a>
</div>