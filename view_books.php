<?php
session_start();
include("config.php");

$result = mysqli_query($conn,"SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Books</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="sidebar">
    <a href="index.php">Home</a>
    <?php if(isset($_SESSION['user'])) { ?>
        <?php if($_SESSION['role'] === 'admin') { ?>
           <?php include("sidebar_admin.php"); ?>
        <?php } else { ?>
         <?php include("sidebar_user.php"); ?>
        <?php } ?>
    <?php } else { ?>
        <a href="login.php">Login</a>
        <a href="signup.php">Signup</a>
    <?php } ?>
</div>

<div class="main-content">
<h2 style="text-align: center;">Book Collection</h2>

<table>
<tr>
<th>ID</th>
<th>Title</th>
<th>Author</th>
<th>Qty</th>
<th>Image</th>
<th>Description</th>
<?php 
// Admins get edit/delete, users get issue
if(isset($_SESSION['user']) && $_SESSION['role'] === 'admin') { 
    echo "<th>Action</th>"; 
} elseif(isset($_SESSION['user']) && $_SESSION['role'] === 'user') {
    echo "<th>Action</th>";
}
?>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo htmlspecialchars($row['id']); ?></td>
<td><?php echo htmlspecialchars($row['title']); ?></td>
<td><?php echo htmlspecialchars($row['author']); ?></td>
<td><?php echo htmlspecialchars($row['quantity']); ?></td>
<td><img src="images/<?php echo htmlspecialchars($row['image']); ?>" width="60"></td>
<td><?php echo htmlspecialchars($row['description']); ?></td>

<?php if(isset($_SESSION['user']) && $_SESSION['role'] === 'admin') { ?>
    <td>
        <a class="action-btn edit-btn" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
        <a class="action-btn delete-btn" href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this book?');">Delete</a>
    </td>
<?php } elseif(isset($_SESSION['user']) && $_SESSION['role'] === 'user') { ?>
    <td>
        <a class="action-btn issue-btn" href="issue_book.php?book=<?php echo $row['id']; ?>">Issue</a>
    </td>
<?php } ?>
</tr>
<?php } ?>

</table>
</div>
<?php if(!isset($_SESSION['user'])) { ?>
    <p style="text-align:center; margin-top:15px; color:#555;">
        Login or Signup to issue books.
    </p>
<?php } ?>

</body>
</html>