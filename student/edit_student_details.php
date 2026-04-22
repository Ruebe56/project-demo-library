<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Student') { header('Location: ../index.php'); exit; }
$rollno = $_SESSION['RollNo'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name  = trim($_POST['Name'] ?? '');
    $email = trim($_POST['EmailId'] ?? '');
    $mob   = trim($_POST['MobNo'] ?? '');
    $pass  = trim($_POST['Password'] ?? '');

    if ($pass) {
        $hash = password_hash($pass, PASSWORD_BCRYPT);
        $stmt = mysqli_prepare($conn, "UPDATE user SET Name=?, EmailId=?, MobNo=?, Password=? WHERE RollNo=?");
        mysqli_stmt_bind_param($stmt, 'sssss', $name, $email, $mob, $hash, $rollno);
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE user SET Name=?, EmailId=?, MobNo=? WHERE RollNo=?");
        mysqli_stmt_bind_param($stmt, 'ssss', $name, $email, $mob, $rollno);
    }
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    set_flash('success', 'Profile updated.');
    header('Location: profile.php'); exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM user WHERE RollNo=?");
mysqli_stmt_bind_param($stmt, 's', $rollno);
mysqli_stmt_execute($stmt);
$student = mysqli_stmt_get_result($stmt)->fetch_assoc();
mysqli_stmt_close($stmt);
$csrf = $_SESSION['csrf_token'];
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>Edit Profile</h4>
    <p>Update your account details</p>
</div>

<div class="card" style="max-width:480px">
    <div class="card-header">Edit Details</div>
    <div class="card-body">
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="Name" class="form-control" value="<?= htmlspecialchars($student['Name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="EmailId" class="form-control" value="<?= htmlspecialchars($student['EmailId']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mobile</label>
                <input type="text" name="MobNo" class="form-control" value="<?= htmlspecialchars($student['MobNo']) ?>">
            </div>
            <div class="mb-4">
                <label class="form-label">New Password <small class="text-muted fw-400">(leave blank to keep current)</small></label>
                <input type="password" name="Password" class="form-control">
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary">Save</button>
                <a href="profile.php" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require('incl/footer.php'); ?>
