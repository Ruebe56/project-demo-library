<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }
$csrf = $_SESSION['csrf_token'];
$result = mysqli_query($conn, "SELECT rn.RollNo, rn.BookId, b.Title, u.Name, rec.Due_Date, rec.Renewals_left FROM renew rn JOIN book b ON b.BookId=rn.BookId JOIN user u ON u.RollNo=rn.RollNo JOIN record rec ON rec.RollNo=rn.RollNo AND rec.BookId=rn.BookId AND rec.Date_of_Return IS NULL AND rec.Date_of_Issue IS NOT NULL ORDER BY rn.requested_at DESC");
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>Renewal Requests</h4>
    <p>Pending renewal requests from students</p>
</div>

<div class="table-card">
    <div class="table-card-header">
        <span><i class="fa-solid fa-rotate me-2 text-muted"></i>Pending Renewals (<?= mysqli_num_rows($result) ?>)</span>
    </div>
    <?php if (!mysqli_num_rows($result)): ?>
        <div class="text-center py-5 text-muted"><i class="fa-solid fa-check-circle fa-2x mb-3 d-block"></i>No pending renewals</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table" id="tables">
            <thead><tr><th>Student</th><th>Book</th><th>Due Date</th><th>Renewals Left</th><th>Action</th></tr></thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><strong><?= htmlspecialchars($row['Name']) ?></strong><br><small class="text-muted"><?= htmlspecialchars($row['RollNo']) ?></small></td>
                <td><?= htmlspecialchars($row['Title']) ?><br><small class="text-muted">#<?= $row['BookId'] ?></small></td>
                <td><?= htmlspecialchars($row['Due_Date']) ?></td>
                <td><span class="badge bg-secondary"><?= $row['Renewals_left'] ?></span></td>
                <td>
                    <form method="post" action="acceptrenewal.php" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                        <input type="hidden" name="RollNo" value="<?= htmlspecialchars($row['RollNo']) ?>">
                        <input type="hidden" name="BookId" value="<?= $row['BookId'] ?>">
                        <button class="btn btn-sm btn-primary">Accept +30 days</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require('incl/footer.php'); ?>
