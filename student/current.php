<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Student') { header('Location: ../index.php'); exit; }
$rollno = $_SESSION['RollNo'];
$csrf   = $_SESSION['csrf_token'];

$stmt = mysqli_prepare($conn, "SELECT r.BookId, b.Title, r.Date_of_Issue, r.Due_Date, r.Renewals_left FROM record r JOIN book b ON b.BookId=r.BookId WHERE r.RollNo=? AND r.Date_of_Return IS NULL AND r.Date_of_Issue IS NOT NULL ORDER BY r.Due_Date ASC");
mysqli_stmt_bind_param($stmt, 's', $rollno);
mysqli_stmt_execute($stmt);
$active = mysqli_stmt_get_result($stmt);
mysqli_stmt_close($stmt);

$stmt = mysqli_prepare($conn, "SELECT r.BookId, b.Title FROM record r JOIN book b ON b.BookId=r.BookId WHERE r.RollNo=? AND r.Date_of_Issue IS NULL");
mysqli_stmt_bind_param($stmt, 's', $rollno);
mysqli_stmt_execute($stmt);
$pending = mysqli_stmt_get_result($stmt);
mysqli_stmt_close($stmt);

// Books in return queue
$in_return = [];
$rt = mysqli_prepare($conn, "SELECT BookId FROM `return` WHERE RollNo=?");
mysqli_stmt_bind_param($rt, 's', $rollno);
mysqli_stmt_execute($rt);
$rt_res = mysqli_stmt_get_result($rt);
while ($r = mysqli_fetch_row($rt_res)) $in_return[] = $r[0];
mysqli_stmt_close($rt);

// Books in renew queue
$in_renew = [];
$rn = mysqli_prepare($conn, "SELECT BookId FROM renew WHERE RollNo=?");
mysqli_stmt_bind_param($rn, 's', $rollno);
mysqli_stmt_execute($rn);
$rn_res = mysqli_stmt_get_result($rn);
while ($r = mysqli_fetch_row($rn_res)) $in_renew[] = $r[0];
mysqli_stmt_close($rn);
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>Currently Borrowed</h4>
    <p>Your active loans and pending requests</p>
</div>

<?php if (mysqli_num_rows($pending)): ?>
<div class="table-card mb-4">
    <div class="table-card-header"><span><i class="fa-solid fa-hourglass-half me-2 text-muted"></i>Pending Approval</span></div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>#</th><th>Title</th><th>Status</th></tr></thead>
            <tbody>
            <?php while ($r = mysqli_fetch_assoc($pending)): ?>
            <tr>
                <td class="text-muted">#<?= $r['BookId'] ?></td>
                <td><?= htmlspecialchars($r['Title']) ?></td>
                <td><span class="badge bg-warning text-dark">Awaiting admin approval</span></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="table-card">
    <div class="table-card-header"><span><i class="fa-solid fa-clipboard-list me-2 text-muted"></i>Active Loans</span></div>
    <?php if (!mysqli_num_rows($active)): ?>
        <div class="text-center py-5 text-muted">No books currently borrowed</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table" id="tables">
            <thead><tr><th>Title</th><th>Issued</th><th>Due Date</th><th>Status</th><th>Fine</th><th>Actions</th></tr></thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($active)):
                $today        = new DateTime();
                $due          = new DateTime($row['Due_Date']);
                $overdue      = $today > $due;
                $overdue_days = $overdue ? $today->diff($due)->days : 0;
                $fine         = $overdue_days * FINE_PER_DAY;
                $bid          = $row['BookId'];
            ?>
            <tr>
                <td><strong><?= htmlspecialchars($row['Title']) ?></strong><br><small class="text-muted">#<?= $bid ?></small></td>
                <td><?= $row['Date_of_Issue'] ?></td>
                <td><?= $row['Due_Date'] ?></td>
                <td><?= $overdue ? '<span class="badge bg-danger">Overdue '.$overdue_days.'d</span>' : '<span class="badge bg-success">Active</span>' ?></td>
                <td><?= $overdue ? '<span class="badge bg-danger">RM '.number_format($fine,2).'</span>' : '<span class="text-muted" style="font-size:.75rem">—</span>' ?></td>
                <td>
                    <?php if (in_array($bid, $in_return)): ?>
                        <span class="badge bg-secondary">Return pending</span>
                    <?php else: ?>
                        <form method="post" action="return_request.php" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                            <input type="hidden" name="BookId" value="<?= $bid ?>">
                            <button class="btn btn-sm btn-outline-secondary">Return</button>
                        </form>
                    <?php endif; ?>
                    <?php if ($row['Renewals_left'] > 0): ?>
                        <?php if (in_array($bid, $in_renew)): ?>
                            <span class="badge bg-secondary ms-1">Renewal pending</span>
                        <?php else: ?>
                            <form method="post" action="renew_request.php" class="d-inline ms-1">
                                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                                <input type="hidden" name="BookId" value="<?= $bid ?>">
                                <button class="btn btn-sm btn-primary">Renew</button>
                            </form>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="text-muted ms-1" style="font-size:.75rem">No renewals left</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require('incl/footer.php'); ?>
