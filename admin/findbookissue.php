<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }

$result   = null;
$rowcount = 0;
$book     = null;
if (isset($_POST['submit'])) {
    $id = (int)$_POST['BookId'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM book WHERE BookId=?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $book = mysqli_stmt_get_result($stmt)->fetch_assoc();
    mysqli_stmt_close($stmt);

    if ($book) {
        $stmt = mysqli_prepare($conn, "SELECT r.RollNo, u.Name, r.Date_of_Issue, r.Due_Date, r.Date_of_Return FROM record r JOIN user u ON u.RollNo=r.RollNo WHERE r.BookId=? ORDER BY r.Date_of_Issue DESC");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $result   = mysqli_stmt_get_result($stmt);
        $rowcount = mysqli_num_rows($result);
    }
}
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>Book Issue History</h4>
    <p>Find all borrowing records for a specific book</p>
</div>

<div class="search-bar">
    <i class="fa-solid fa-magnifying-glass text-muted"></i>
    <form class="d-flex gap-2 flex-fill" method="post">
        <input type="number" name="BookId" class="form-control" placeholder="Enter Book ID…" <?= isset($_POST['submit']) ? 'value="'.htmlspecialchars($_POST['BookId']).'"' : '' ?> required min="1" style="max-width:200px">
        <button type="submit" name="submit" class="btn btn-primary px-4">Search</button>
        <?php if (isset($_POST['submit'])): ?><a href="findbookissue.php" class="btn btn-outline-secondary">Clear</a><?php endif; ?>
    </form>
</div>

<?php if ($result !== null): ?>
<?php if (!$book): ?>
    <div class="alert alert-danger">Book not found.</div>
<?php else: ?>
<div class="mb-3 text-muted" style="font-size:.875rem">Results for: <strong><?= htmlspecialchars($book['Title']) ?></strong> (#<?= $book['BookId'] ?>) — <?= $rowcount ?> record(s)</div>
<div class="table-card">
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Student</th><th>Issued</th><th>Due</th><th>Returned</th><th>Status</th></tr></thead>
            <tbody>
            <?php while ($r = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><strong><?= htmlspecialchars($r['Name']) ?></strong><br><small class="text-muted"><?= htmlspecialchars($r['RollNo']) ?></small></td>
                <td><?= $r['Date_of_Issue'] ?? '—' ?></td>
                <td><?= $r['Due_Date'] ?? '—' ?></td>
                <td><?= $r['Date_of_Return'] ?? '—' ?></td>
                <td>
                    <?php if (!$r['Date_of_Issue']): ?>
                        <span class="badge bg-warning text-dark">Pending</span>
                    <?php elseif (!$r['Date_of_Return']): ?>
                        <span class="badge bg-primary">Active</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Returned</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<?php endif; ?>

<?php require('incl/footer.php'); ?>
