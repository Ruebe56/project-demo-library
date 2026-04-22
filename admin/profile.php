<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }

$rollno = $_SESSION['RollNo'];
$stmt   = mysqli_prepare($conn, "SELECT * FROM user WHERE RollNo=?");
mysqli_stmt_bind_param($stmt, 's', $rollno);
mysqli_stmt_execute($stmt);
$admin = mysqli_stmt_get_result($stmt)->fetch_assoc();
mysqli_stmt_close($stmt);
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>Profile</h4>
    <p>Your administrator account</p>
</div>

<div class="card" style="max-width:480px">
    <div class="card-header">Account Info</div>
    <div class="card-body">
        <table class="table table-borderless mb-0" style="font-size:.875rem">
            <tr><td class="text-muted fw-500" width="120">Roll No</td><td><?= htmlspecialchars($admin['RollNo']) ?></td></tr>
            <tr><td class="text-muted fw-500">Name</td><td><?= htmlspecialchars($admin['Name']) ?></td></tr>
            <tr><td class="text-muted fw-500">Email</td><td><?= htmlspecialchars($admin['EmailId']) ?></td></tr>
            <tr><td class="text-muted fw-500">Mobile</td><td><?= htmlspecialchars($admin['MobNo']) ?></td></tr>
            <tr><td class="text-muted fw-500">Role</td><td><span class="badge bg-primary">Admin</span></td></tr>
        </table>
        <div class="mt-3">
            <a href="edit_admin_details.php" class="btn btn-primary btn-sm">Edit Profile</a>
        </div>
    </div>
</div>

<?php require('incl/footer.php'); ?>
