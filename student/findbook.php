<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Student') { header('Location: ../index.php'); exit; }
$rollno = $_SESSION['RollNo'];
$csrf   = $_SESSION['csrf_token'];

$result   = null;
$rowcount = 0;
if (isset($_POST['submit'])) {
    $s    = trim($_POST['query']);
    $like = "%$s%";
    $stmt = mysqli_prepare($conn, "SELECT b.*, GROUP_CONCAT(a.Author SEPARATOR ', ') AS Authors FROM book b LEFT JOIN author a ON a.BookId=b.BookId WHERE b.BookId=? OR b.Title LIKE ? GROUP BY b.BookId ORDER BY b.Title");
    mysqli_stmt_bind_param($stmt, 'ss', $s, $like);
    mysqli_stmt_execute($stmt);
    $result   = mysqli_stmt_get_result($stmt);
    $rowcount = mysqli_num_rows($result);
}
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>Find Book</h4>
    <p>Search the library catalogue</p>
</div>

<div class="search-bar">
    <i class="fa-solid fa-magnifying-glass text-muted"></i>
    <form class="d-flex gap-2 flex-fill" method="post">
        <input type="text" name="query" class="form-control" placeholder="Search by title or ID…" <?= isset($_POST['submit']) ? 'value="'.htmlspecialchars($_POST['query']).'"' : '' ?> required>
        <button type="submit" name="submit" class="btn btn-primary px-4">Search</button>
        <?php if (isset($_POST['submit'])): ?><a href="findbook.php" class="btn btn-outline-secondary">Clear</a><?php endif; ?>
    </form>
</div>

<?php if ($result !== null): ?>
<div class="table-card">
    <div class="table-card-header"><span><?= $rowcount ?> result(s)</span></div>
    <?php if (!$rowcount): ?>
        <div class="text-center py-4 text-muted">No books found</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>ID</th><th>Title</th><th>Authors</th><th>Availability</th><th></th></tr></thead>
            <tbody>
            <?php while ($r = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td class="text-muted">#<?= $r['BookId'] ?></td>
                <td><strong><?= htmlspecialchars($r['Title']) ?></strong></td>
                <td><?= htmlspecialchars($r['Authors'] ?? '—') ?></td>
                <td><span class="badge <?= $r['Availability'] > 0 ? 'bg-success' : 'bg-danger' ?>"><?= $r['Availability'] > 0 ? $r['Availability'].' available' : 'Out of stock' ?></span></td>
                <td>
                    <a href="bookdetails.php?id=<?= $r['BookId'] ?>" class="btn btn-sm btn-outline-secondary me-1">Details</a>
                    <?php if ($r['Availability'] > 0): ?>
                    <form method="post" action="issue_request.php" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                        <input type="hidden" name="BookId" value="<?= $r['BookId'] ?>">
                        <button class="btn btn-sm btn-primary">Request</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php require('incl/footer.php'); ?>
