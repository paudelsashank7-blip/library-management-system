<?php
session_start();
include("config.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid book ID.");
}
$id = intval($_GET['id']);

// Fetch book data
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    die("Book not found.");
}

if (isset($_POST['update'])) {
    $t = trim($_POST['title']);
    $a = trim($_POST['author']);
    $q = intval($_POST['quantity']);
    $desc = trim($_POST['description']);

    // Handle image upload (optional)
    $img = $data['image']; // keep old image by default
    if (!empty($_FILES['image']['name'])) {
        $img = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, "images/".$img);
    }

    $update = $conn->prepare("UPDATE books SET title=?, author=?, quantity=?, image=?, description=? WHERE id=?");
    $update->bind_param("ssissi", $t, $a, $q, $img, $desc, $id);
    $update->execute();

    header("Location: view_books.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include("sidebar_admin.php"); ?>

<div class="form-container">
    <h2>Edit Book</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Title</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($data['title']); ?>" required>

        <label>Author</label>
        <input type="text" name="author" value="<?php echo htmlspecialchars($data['author']); ?>" required>

        <label>Quantity</label>
        <input type="number" name="quantity" value="<?php echo htmlspecialchars($data['quantity']); ?>" min="0" required>

        <label>Book Image</label>
        <input type="file" name="image">
        <p>Current: <img src="images/<?php echo htmlspecialchars($data['image']); ?>" width="80"></p>

        <label>Description</label>
        <textarea name="description" rows="4"><?php echo htmlspecialchars($data['description']); ?></textarea>

        <button name="update" class="btn">Update</button>
        <a href="view_books.php" class="btn cancel-btn">Cancel</a>
    </form>
</div>

</body>
</html>