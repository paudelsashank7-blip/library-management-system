<?php
include("config.php");

if(isset($_GET['id'])) {

    $id = intval($_GET['id']);

    mysqli_query($conn, "DELETE FROM users WHERE id=$id");

    echo "<script>
        alert('User deleted successfully');
        window.location.href='dashboard_admin.php';
    </script>";
}
?>