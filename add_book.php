<?php
session_start();
include("config.php");

if(isset($_POST['add'])){
    $title = $_POST['title'];
    $author = $_POST['author'];
    $qty = $_POST['quantity'];
    $desc = $_POST['description'];

    $img = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "images/".$img);

    mysqli_query($conn,"INSERT INTO books(title,author,quantity,image,description)
    VALUES('$title','$author','$qty','$img','$desc')");

    header("Location: view_books.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Book</title>

<link rel="stylesheet" href="css/style.css">

</head>
<body>
<?php include("sidebar_admin.php"); ?>
<h1 style="text-align: center;">Add Book</h1>
<form method="POST" enctype="multipart/form-data">
<input name="title" placeholder="Title" required>
<input name="author" placeholder="Author" required>
<input name="quantity" placeholder="Qty" required>
<input type="file" name="image" required>
<textarea name="description" placeholder="Book Description"></textarea>
<button name="add">Add Book</button>
</form>

</body>
</html>