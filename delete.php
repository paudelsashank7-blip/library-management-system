<?php
session_start();
include("config.php");

// ✅ Only admins should be able to delete
if ($_SESSION['role'] !== 'admin') {
    die("Access denied.");
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // ✅ Check if the book is currently issued
    $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM issued_books WHERE book_id=? AND status='pending'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if ($result['cnt'] > 0) {
        // Book is issued → block deletion
        echo "<p style='color:red;text-align:center;'>This book cannot be deleted because it is currently issued to a user.</p>";
        echo "<p style='text-align:center;'><a href='view_books.php'>Back to Books</a></p>";
    } else {
        // ✅ Safe to delete
        $delete = $conn->prepare("DELETE FROM books WHERE id=?");
        $delete->bind_param("i", $id);
        $delete->execute();

        header("Location: view_books.php");
        exit;
    }
} else {
    die("Invalid book ID.");
}
?>