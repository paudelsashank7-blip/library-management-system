<?php
session_start();
include("config.php");

$msg = "";

// FETCH BOOKS
$books = mysqli_query($conn,"SELECT * FROM books WHERE quantity > 0");

if(isset($_POST['issue'])){
    $book_id = intval($_POST['book']);
    $user_id = $_SESSION['user'];

    // ❗ Check if already requested or issued
    $checkAlready = mysqli_query($conn,"
        SELECT * FROM issued_books 
        WHERE user_id=$user_id AND book_id=$book_id AND status IN ('pending','approved')
    ");

    if(mysqli_num_rows($checkAlready) > 0){
        $msg = "You already requested or issued this book!";
    } else {

        // Check quantity again
        $check = mysqli_query($conn,"SELECT quantity FROM books WHERE id=$book_id");
        $data = mysqli_fetch_assoc($check);

        if($data['quantity'] > 0){

            mysqli_query($conn,"
                INSERT INTO issued_books(book_id,user_id,issue_date,status)
                VALUES($book_id,$user_id,CURDATE(),'pending')
            ");

            $msg = "Book request submitted! Waiting for approval.";

        } else {
            $msg = "Book Out of Stock!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Issue Book</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include("sidebar_user.php"); ?>

<div class="small-form">
    <h3>Issue Book</h3>

    <?php if($msg!="") echo "<p>$msg</p>"; ?>

    <form method="POST">

        <select name="book" required>
            <option value="">Select Book</option>
            <?php while($b = mysqli_fetch_assoc($books)){ ?>
                <option value="<?php echo $b['id']; ?>">
                    <?php echo $b['title']; ?> (<?php echo $b['quantity']; ?> left)
                </option>
            <?php } ?>
        </select>

        <button name="issue">Request Book</button>

    </form>
</div>

</body>
</html>