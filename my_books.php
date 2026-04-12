<?php
session_start();
include("config.php");

$user_id = $_SESSION['user'];

$result = mysqli_query($conn,"
SELECT books.title, issued_books.issue_date, issued_books.status 
FROM issued_books 
JOIN books ON books.id = issued_books.book_id
WHERE issued_books.user_id = $user_id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Books</title>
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

<h2>My Issued Books</h2>

<table>
<tr>
<th>Book</th>
<th>Issue Date</th>
<th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo htmlspecialchars($row['title']); ?></td>
<td><?php echo htmlspecialchars($row['issue_date']); ?></td>

<td>
<?php 
if($row['status']=="pending"){
    echo "<span style='color: orange;'>Pending</span>";
} elseif($row['status']=="approved"){
    echo "<span style='color: green;'>Approved</span>";
} elseif($row['status']=="rejected"){
    echo "<span style='color: red;'>Rejected</span>";
} elseif($row['status']=="returned"){
    echo "<span style='color: blue;'>Returned</span>";
} else {
    echo htmlspecialchars($row['status']);
}
?>
</td>

</tr>
<?php } ?>

</table>

</body>
</html>