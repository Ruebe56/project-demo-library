<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<?php
$pending_issues  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM record WHERE Date_of_Issue IS NULL"))[0];
$pending_renews  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM renew"))[0];
$pending_returns = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM `return`"))[0];
?>

<div class="page-header">
    <h4>Requests</h4>
    <p>Manage pending issue, renewal, and return requests</p>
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
