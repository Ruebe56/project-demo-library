<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Student') { header('Location: ../index.php'); exit; }
$rollno = $_SESSION['RollNo'];

$stmt = mysqli_prepare($conn, "SELECT r.BookId, b.Title, r.Date_of_Issue, r.Due_Date, r.Date_of_Return, r.Dues FROM record r JOIN book b ON b.BookId=r.BookId WHERE r.RollNo=? AND r.Date_of_Return IS NOT NULL ORDER BY r.Date_of_Return DESC");
mysqli_stmt_bind_param($stmt, 's', $rollno);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
mysqli_stmt_close($stmt);
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>Borrow History</h4>
    <p>Your complete borrowing record</p>
</div>

<div class="table-card">
    <div class="table-card-header"><span><i class="fa-solid fa-clock-rotate-left me-2 text-muted"></i>History (<?= mysqli_num_rows($result) ?>)</span></div>
    <?php if (!mysqli_num_rows($result)): ?>
        <div class="text-center py-5 text-muted">No borrowing history yet</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table" id="tables">
            <thead><tr><th>#</th><th>Title</th><th>Issued</th><th>Due</th><th>Returned</th><th>Fine</th></tr></thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td class="text-muted">#<?= $row['BookId'] ?></td>
                <td><strong><?= htmlspecialchars($row['Title']) ?></strong></td>
                <td><?= $row['Date_of_Issue'] ?></td>
                <td><?= $row['Due_Date'] ?></td>
                <td><?= $row['Date_of_Return'] ?></td>
                <td><?= $row['Dues'] > 0 ? '<span class="badge bg-danger">RM '.number_format($row['Dues'],2).'</span>' : '<span class="badge bg-success">None</span>' ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require('incl/footer.php'); ?>
