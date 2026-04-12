<?php
include("config.php");

if(isset($_GET['id'])) {

    $id = intval($_GET['id']);

    // change admin → user instead of deleting
    $update = mysqli_query($conn,
        "UPDATE users SET role='user' WHERE id=$id AND role='admin'"
    );

    if($update) {
        echo "<script>
            alert('Admin demoted to user successfully');
            window.location.href='dashboard_admin.php';
        </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

}
?>