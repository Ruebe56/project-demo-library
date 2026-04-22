<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }
$csrf = $_SESSION['csrf_token'];
$result = mysqli_query($conn, "SELECT rt.RollNo, rt.BookId, b.Title, u.Name, rec.Due_Date FROM `return` rt JOIN book b ON b.BookId=rt.BookId JOIN user u ON u.RollNo=rt.RollNo JOIN record rec ON rec.RollNo=rt.RollNo AND rec.BookId=rt.BookId AND rec.Date_of_Return IS NULL AND rec.Date_of_Issue IS NOT NULL ORDER BY rt.requested_at DESC");
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>Return Requests</h4>
    <p>Pending book return requests</p>
</div>

<div class="table-card">
    <div class="table-card-header">
        <span><i class="fa-solid fa-undo me-2 text-muted"></i>Pending Returns (<?= mysqli_num_rows($result) ?>)</span>
    </div>
    <?php if (!mysqli_num_rows($result)): ?>
        <div class="text-center py-5 text-muted"><i class="fa-solid fa-check-circle fa-2x mb-3 d-block"></i>No pending returns</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table" id="tables">
            <thead><tr><th>Student</th><th>Book</th><th>Due Date</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)):
                $today    = new DateTime();
                $due      = new DateTime($row['Due_Date']);
                $overdue  = $today > $due ? $today->diff($due)->days : 0;
                $fine     = $overdue > 0 ? $overdue * FINE_PER_DAY : 0;
            ?>
            <tr>
                <td><strong><?= htmlspecialchars($row['Name']) ?></strong><br><small class="text-muted"><?= htmlspecialchars($row['RollNo']) ?></small></td>
                <td><?= htmlspecialchars($row['Title']) ?><br><small class="text-muted">#<?= $row['BookId'] ?></small></td>
                <td><?= htmlspecialchars($row['Due_Date']) ?></td>
                <td>
                    <?php if ($overdue > 0): ?>
                        <span class="badge bg-danger">Overdue <?= $overdue ?>d — RM <?= number_format($fine, 2) ?></span>
                    <?php else: ?>
                        <span class="badge bg-success">On time</span>
                    <?php endif; ?>
                </td>
                <td>
                    <form method="post" action="acceptreturn.php" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                        <input type="hidden" name="RollNo" value="<?= htmlspecialchars($row['RollNo']) ?>">
                        <input type="hidden" name="BookId" value="<?= $row['BookId'] ?>">
                        <button class="btn btn-sm btn-primary">Confirm Return</button>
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
