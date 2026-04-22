<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Student') { header('Location: ../index.php'); exit; }
$rollno = $_SESSION['RollNo'];
$stmt   = mysqli_prepare($conn, "SELECT * FROM user WHERE RollNo=?");
mysqli_stmt_bind_param($stmt, 's', $rollno);
mysqli_stmt_execute($stmt);
$student = mysqli_stmt_get_result($stmt)->fetch_assoc();
mysqli_stmt_close($stmt);
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>My Profile</h4>
    <p>Your account details</p>
</div>

<div class="card" style="max-width:480px">
    <div class="card-header">Account Info</div>
    <div class="card-body">
        <table class="table table-borderless mb-0" style="font-size:.875rem">
            <tr><td class="text-muted fw-500" width="120">Roll No</td><td><?= htmlspecialchars($student['RollNo']) ?></td></tr>
            <tr><td class="text-muted fw-500">Name</td><td><?= htmlspecialchars($student['Name']) ?></td></tr>
            <tr><td class="text-muted fw-500">Email</td><td><?= htmlspecialchars($student['EmailId']) ?></td></tr>
            <tr><td class="text-muted fw-500">Mobile</td><td><?= htmlspecialchars($student['MobNo']) ?></td></tr>
            <tr><td class="text-muted fw-500">Category</td><td><span class="badge bg-secondary"><?= htmlspecialchars($student['Category']) ?></span></td></tr>
        </table>
        <div class="mt-3">
            <a href="edit_student_details.php" class="btn btn-primary btn-sm">Edit Profile</a>
        </div>
    </div>
</div>

<?php require('incl/footer.php'); ?>
