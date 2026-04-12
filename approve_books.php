<?php
session_start();
include("config.php");

if($_SESSION['role']!="admin"){
    header("Location: login.php");
    exit();
}

/* FETCH REQUESTS */
$result = mysqli_query($conn,"
SELECT issued_books.id, books.title, users.username, issued_books.status
FROM issued_books
JOIN books ON books.id = issued_books.book_id
JOIN users ON users.id = issued_books.user_id
");

/* APPROVE */
if(isset($_GET['approve'])){
    $id = intval($_GET['approve']);

    $data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT book_id FROM issued_books WHERE id=$id"));
    $book_id = $data['book_id'];

    // mark as approved
    mysqli_query($conn,"UPDATE issued_books SET status='approved' WHERE id=$id");

    // reduce quantity only here
    mysqli_query($conn,"UPDATE books SET quantity = quantity - 1 WHERE id=$book_id");

    header("Location: approve_books.php");
    exit;
}

/* REJECT */
if(isset($_GET['reject'])){
    $id = intval($_GET['reject']);

    // mark as rejected (do not delete, so history is kept)
    mysqli_query($conn,"UPDATE issued_books SET status='rejected' WHERE id=$id");

    header("Location: approve_books.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Approve Books</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>
   <?php include("sidebar_admin.php"); ?>


<div class="main-content">
    <h2 style="text-align: center;">Book Requests</h2>
<table>
<tr>
<th>User</th>
<th>Book</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo htmlspecialchars($row['username']); ?></td>
<td><?php echo htmlspecialchars($row['title']); ?></td>

<td>
<?php 
if($row['status']=="pending"){
    echo "<span style='color: orange;'>Pending</span>";
} elseif($row['status']=="approved"){
    echo "<span style='color: green;'>Approved</span>";
} else {
    echo "<span style='color: red;'>Rejected</span>";
}
?>
</td>

<td>
<?php if($row['status']=="pending"){ ?>
    <a class="btn btn-edit" href="approve_books.php?approve=<?php echo $row['id']; ?>">Approve</a>
    <a class="btn btn-delete" href="approve_books.php?reject=<?php echo $row['id']; ?>">Reject</a>
<?php } else { echo "Done"; } ?>
</td>

</tr>
<?php } ?>

</table>
</div>

</body>
</html>