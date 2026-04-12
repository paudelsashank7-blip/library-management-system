<?php
session_start();
include("config.php");

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: login.php");
    exit();
}

// TOTAL BOOKS
$res = mysqli_query($conn,"SELECT COUNT(*) as c FROM books");
$totalBooks = mysqli_fetch_assoc($res)['c'];

// TOTAL USERS
$res2 = mysqli_query($conn,"SELECT COUNT(*) as c FROM users");
$totalUsers = mysqli_fetch_assoc($res2)['c'];

// ISSUED BOOKS
$res3 = mysqli_query($conn,"SELECT COUNT(*) as c FROM issued_books");
$totalIssued = mysqli_fetch_assoc($res3)['c'];

// USERS LIST
$users = mysqli_query($conn,"SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
<title>Admin Dashboard</title>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
    <h2>📚 Library Admin</h2>
    <a href="logout.php" class="logout">Logout</a>
</div>

<!-- SIDEBAR -->
<?php include("sidebar_admin.php"); ?>

<!-- MAIN -->
<div class="main">

    <h2>Dashboard Overview</h2>

    <!-- STATS -->
    <div class="stats-container">

        <div class="stat-card card-blue">
            <h3><?php echo $totalBooks; ?></h3>
            <p>Total Books</p>
        </div>

        <div class="stat-card card-green">
            <h3><?php echo $totalUsers; ?></h3>
            <p>Total Users</p>
        </div>

        <div class="stat-card card-orange">
            <h3><?php echo $totalIssued; ?></h3>
            <p>Issued Books</p>
        </div>

    </div>

    <!-- USERS -->
    <h3>Users</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Action</th>
        </tr>

        <?php while($u = mysqli_fetch_assoc($users)) { ?>
        <tr>
            <td><?php echo $u['id']; ?></td>
            <td><?php echo $u['username']; ?></td>
            <td><?php echo $u['role']; ?></td>
            <td>

                <?php if($u['role'] == "user") { ?>
                    <a href="make_admin.php?id=<?php echo $u['id']; ?>" class="btn">
                        Make Admin
                    </a>
                <?php } ?>

                <?php if($u['role'] == "admin") { ?>
                    <a href="remove_admin.php?id=<?php echo $u['id']; ?>" 
                       class="btn" style="background:orange;">
                        Demote
                    </a>
                <?php } ?>

                <a href="delete_user.php?id=<?php echo $u['id']; ?>"
                   onclick="return confirm('Delete this user?');"
                   class="btn" style="background:red;">
                   Delete
                </a>

            </td>
        </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>