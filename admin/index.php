<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<?php
$total_books    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM book"))[0];
$total_students = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM user WHERE Type='Student'"))[0];
$pending_issues = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM record WHERE Date_of_Issue IS NULL"))[0];
$pending_renews = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM renew"))[0];
$pending_returns= mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM `return`"))[0];
$active_loans   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM record WHERE Date_of_Issue IS NOT NULL AND Date_of_Return IS NULL"))[0];
$unread_msgs    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM message WHERE is_read=0"))[0];
?>

<div class="page-header">
    <h4>Dashboard</h4>
    <p>Library management overview</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <a class="stat-card text-decoration-none" href="book.php">
            <div class="stat-icon indigo"><i class="fa-solid fa-book"></i></div>
            <div><div class="stat-value"><?= $total_books ?></div><div class="stat-label">Total Books</div></div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a class="stat-card text-decoration-none" href="student.php">
            <div class="stat-icon emerald"><i class="fa-solid fa-users"></i></div>
            <div><div class="stat-value"><?= $total_students ?></div><div class="stat-label">Students</div></div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a class="stat-card text-decoration-none" href="current.php">
            <div class="stat-icon sky"><i class="fa-solid fa-clipboard-list"></i></div>
            <div><div class="stat-value"><?= $active_loans ?></div><div class="stat-label">Active Loans</div></div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a class="stat-card text-decoration-none" href="message.php">
            <div class="stat-icon amber"><i class="fa-solid fa-inbox"></i></div>
            <div><div class="stat-value"><?= $unread_msgs ?></div><div class="stat-label">Unread Messages</div></div>
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-sm-4">
        <a class="stat-card text-decoration-none" href="issue_requests.php">
            <div class="stat-icon indigo"><i class="fa-solid fa-book-open"></i></div>
            <div><div class="stat-value"><?= $pending_issues ?></div><div class="stat-label">Issue Requests</div></div>
        </a>
    </div>
    <div class="col-sm-4">
        <a class="stat-card text-decoration-none" href="renew_requests.php">
            <div class="stat-icon emerald"><i class="fa-solid fa-rotate"></i></div>
            <div><div class="stat-value"><?= $pending_renews ?></div><div class="stat-label">Renewal Requests</div></div>
        </a>
    </div>
    <div class="col-sm-4">
        <a class="stat-card text-decoration-none" href="return_requests.php">
            <div class="stat-icon rose"><i class="fa-solid fa-undo"></i></div>
            <div><div class="stat-value"><?= $pending_returns ?></div><div class="stat-label">Return Requests</div></div>
        </a>
    </div>
</div>

<?php require('incl/footer.php'); ?>
