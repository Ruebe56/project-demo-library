<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }

$rollno = trim($_GET['rollno'] ?? '');
if (!$rollno) { header('Location: student.php'); exit; }

$stmt = mysqli_prepare($conn, "SELECT * FROM user WHERE RollNo=? AND Type='Student'");
mysqli_stmt_bind_param($stmt, 's', $rollno);
mysqli_stmt_execute($stmt);
$student = mysqli_stmt_get_result($stmt)->fetch_assoc();
mysqli_stmt_close($stmt);
if (!$student) { set_flash('error', 'Student not found.'); header('Location: student.php'); exit; }

$active  = mysqli_query($conn, "SELECT r.BookId, b.Title, r.Date_of_Issue, r.Due_Date, r.Renewals_left FROM record r JOIN book b ON b.BookId=r.BookId WHERE r.RollNo='".mysqli_real_escape_string($conn,$rollno)."' AND r.Date_of_Issue IS NOT NULL AND r.Date_of_Return IS NULL");
$history = mysqli_query($conn, "SELECT r.BookId, b.Title, r.Date_of_Issue, r.Date_of_Return, r.Dues FROM record r JOIN book b ON b.BookId=r.BookId WHERE r.RollNo='".mysqli_real_escape_string($conn,$rollno)."' AND r.Date_of_Return IS NOT NULL ORDER BY r.Date_of_Return DESC");
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4><?= htmlspecialchars($student['Name']) ?></h4>
    <p>Student profile — <?= htmlspecialchars($rollno) ?></p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">Profile</div>
            <div class="card-body">
                <table class="table table-borderless mb-0" style="font-size:.875rem">
                    <tr><td class="text-muted fw-500" width="140">Roll No</td><td><?= htmlspecialchars($student['RollNo']) ?></td></tr>
                    <tr><td class="text-muted fw-500">Email</td><td><?= htmlspecialchars($student['EmailId']) ?></td></tr>
                    <tr><td class="text-muted fw-500">Mobile</td><td><?= htmlspecialchars($student['MobNo']) ?></td></tr>
                    <tr><td class="text-muted fw-500">Category</td><td><span class="badge bg-secondary"><?= htmlspecialchars($student['Category']) ?></span></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="table-card mb-4">
    <div class="table-card-header"><span>Currently Borrowed</span></div>
    <?php if (!mysqli_num_rows($active)): ?>
        <div class="text-center py-4 text-muted">No books currently borrowed</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>#</th><th>Title</th><th>Issued</th><th>Due</th><th>Renewals Left</th></tr></thead>
            <tbody>
            <?php while ($r = mysqli_fetch_assoc($active)): ?>
            <tr>
                <td class="text-muted"><?= $r['BookId'] ?></td>
                <td><?= htmlspecialchars($r['Title']) ?></td>
                <td><?= $r['Date_of_Issue'] ?></td>
                <td><?= $r['Due_Date'] ?></td>
                <td><?= $r['Renewals_left'] ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<div class="table-card">
    <div class="table-card-header"><span>Borrow History</span></div>
    <?php if (!mysqli_num_rows($history)): ?>
        <div class="text-center py-4 text-muted">No history</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>#</th><th>Title</th><th>Issued</th><th>Returned</th><th>Fine</th></tr></thead>
            <tbody>
            <?php while ($r = mysqli_fetch_assoc($history)): ?>
            <tr>
                <td class="text-muted"><?= $r['BookId'] ?></td>
                <td><?= htmlspecialchars($r['Title']) ?></td>
                <td><?= $r['Date_of_Issue'] ?></td>
                <td><?= $r['Date_of_Return'] ?></td>
                <td><?= $r['Dues'] > 0 ? 'RM '.number_format($r['Dues'],2) : '—' ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require('incl/footer.php'); ?>
