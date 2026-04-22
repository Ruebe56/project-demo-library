<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }
$csrf = $_SESSION['csrf_token'];
$result = mysqli_query($conn, "SELECT r.id, r.RollNo, r.BookId, b.Title, u.Name, u.Category, r.Time FROM record r JOIN book b ON b.BookId=r.BookId JOIN user u ON u.RollNo=r.RollNo WHERE r.Date_of_Issue IS NULL ORDER BY r.Time DESC");
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>Issue Requests</h4>
    <p>Pending borrow requests from students</p>
</div>

<div class="table-card">
    <div class="table-card-header">
        <span><i class="fa-solid fa-book-open me-2 text-muted"></i>Pending Requests (<?= mysqli_num_rows($result) ?>)</span>
    </div>
    <?php if (!mysqli_num_rows($result)): ?>
        <div class="text-center py-5 text-muted"><i class="fa-solid fa-check-circle fa-2x mb-3 d-block"></i>No pending issue requests</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table" id="tables">
            <thead><tr><th>Student</th><th>Book</th><th>Category</th><th>Requested</th><th>Actions</th></tr></thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><strong><?= htmlspecialchars($row['Name']) ?></strong><br><small class="text-muted"><?= htmlspecialchars($row['RollNo']) ?></small></td>
                <td><?= htmlspecialchars($row['Title']) ?><br><small class="text-muted">#<?= $row['BookId'] ?></small></td>
                <td><span class="badge bg-secondary"><?= htmlspecialchars($row['Category']) ?></span></td>
                <td><?= htmlspecialchars($row['Time']) ?></td>
                <td>
                    <form method="post" action="accept.php" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                        <input type="hidden" name="RecordId" value="<?= $row['id'] ?>">
                        <button class="btn btn-sm btn-primary">Accept</button>
                    </form>
                    <form method="post" action="reject.php" class="d-inline ms-1">
                        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                        <input type="hidden" name="RecordId" value="<?= $row['id'] ?>">
                        <button class="btn btn-sm btn-outline-secondary" onclick="return confirm('Reject this request?')">Reject</button>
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
