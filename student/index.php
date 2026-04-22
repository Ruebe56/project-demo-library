<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Student') { header('Location: ../index.php'); exit; }
$rollno = $_SESSION['RollNo'];
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<?php
$active     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM record WHERE RollNo='".mysqli_real_escape_string($conn,$rollno)."' AND Date_of_Issue IS NOT NULL AND Date_of_Return IS NULL"))[0];
$overdue    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM record WHERE RollNo='".mysqli_real_escape_string($conn,$rollno)."' AND Date_of_Issue IS NOT NULL AND Date_of_Return IS NULL AND Due_Date < CURDATE()"))[0];
$pending    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM record WHERE RollNo='".mysqli_real_escape_string($conn,$rollno)."' AND Date_of_Issue IS NULL"))[0];
$unread     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM message WHERE RollNo='".mysqli_real_escape_string($conn,$rollno)."' AND is_read=0"))[0];
?>

<div class="page-header">
    <h4>My Dashboard</h4>
    <p>Your library at a glance</p>
</div>

<div class="row g-3">
    <div class="col-sm-6 col-xl-3">
        <a class="stat-card text-decoration-none" href="current.php">
            <div class="stat-icon indigo"><i class="fa-solid fa-book-open"></i></div>
            <div><div class="stat-value"><?= $active ?></div><div class="stat-label">Books Borrowed</div></div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a class="stat-card text-decoration-none" href="current.php">
            <div class="stat-icon rose"><i class="fa-solid fa-clock"></i></div>
            <div><div class="stat-value"><?= $overdue ?></div><div class="stat-label">Overdue</div></div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a class="stat-card text-decoration-none" href="current.php">
            <div class="stat-icon amber"><i class="fa-solid fa-hourglass-half"></i></div>
            <div><div class="stat-value"><?= $pending ?></div><div class="stat-label">Pending Requests</div></div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a class="stat-card text-decoration-none" href="message.php">
            <div class="stat-icon sky"><i class="fa-solid fa-inbox"></i></div>
            <div><div class="stat-value"><?= $unread ?></div><div class="stat-label">Unread Messages</div></div>
        </a>
    </div>
</div>

<?php require('incl/footer.php'); ?>
