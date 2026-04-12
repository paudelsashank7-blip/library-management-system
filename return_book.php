<?php
session_start();
include("config.php");

$user_id = $_SESSION['user'];
$msg = "";

// FETCH APPROVED BOOKS
$books = mysqli_query($conn,"
SELECT issued_books.id, books.title, issued_books.issue_date 
FROM issued_books 
JOIN books ON books.id = issued_books.book_id
WHERE issued_books.user_id = $user_id AND status='approved'
");

if(isset($_POST['return'])){
    $issue_id = intval($_POST['issue_id']);

    $data = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT book_id, issue_date FROM issued_books WHERE id=$issue_id
    "));

    $book_id = $data['book_id'];
    $issue_date = $data['issue_date'];

    $today = date("Y-m-d");

    // DAYS CALCULATION
    $days = floor((strtotime($today) - strtotime($issue_date)) / (60*60*24));

    // ✅ IMPROVED FINE RULE
    $fine = 0;
    if($days > 7){
        $fine = ($days - 7) * 5; // Rs 5 per day after 7 days
    }

    // DELETE ISSUE RECORD
    mysqli_query($conn,"DELETE FROM issued_books WHERE id=$issue_id");

    // INCREASE BOOK QUANTITY
    mysqli_query($conn,"UPDATE books SET quantity = quantity + 1 WHERE id=$book_id");

    $msg = "Returned Successfully!";
    if($fine > 0){
        $msg .= " | Fine: Rs $fine";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Return Book</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include("sidebar_user.php"); ?>

<div class="small-form">
<h3>Return Book</h3>

<?php if($msg!="") echo "<p>$msg</p>"; ?>

<form method="POST">

<select name="issue_id" required>
<option value="">Select Book</option>

<?php while($b = mysqli_fetch_assoc($books)){ ?>
<option value="<?php echo $b['id']; ?>">
<?php echo $b['title']; ?> (Issued: <?php echo $b['issue_date']; ?>)
</option>
<?php } ?>

</select>

<button name="return">Return Book</button>

</form>

</div>

</body>
</html>