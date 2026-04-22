<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Student') { header('Location: ../index.php'); exit; }

$result = null;
if (isset($_POST['submit'])) {
    $s    = trim($_POST['title']);
    $like = "%$s%";
    $stmt = mysqli_prepare($conn, "SELECT b.*, GROUP_CONCAT(a.Author SEPARATOR ', ') AS Authors FROM book b LEFT JOIN author a ON a.BookId=b.BookId WHERE b.BookId=? OR b.Title LIKE ? GROUP BY b.BookId ORDER BY b.Title");
    mysqli_stmt_bind_param($stmt, 'ss', $s, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, "SELECT b.*, GROUP_CONCAT(a.Author SEPARATOR ', ') AS Authors FROM book b LEFT JOIN author a ON a.BookId=b.BookId GROUP BY b.BookId ORDER BY b.Title");
}
$rowcount = mysqli_num_rows($result);
$csrf = $_SESSION['csrf_token'];
$rollno = $_SESSION['RollNo'];
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>All Books</h4>
    <p>Browse and request books from the library</p>
</div>

<div class="search-bar">
    <i class="fa-solid fa-magnifying-glass text-muted"></i>
    <form class="d-flex gap-2 flex-fill" method="post">
        <input type="text" name="title" class="form-control" placeholder="Search by title or ID…" <?= isset($_POST['submit']) ? 'value="'.htmlspecialchars($_POST['title']).'"' : '' ?> required>
        <button type="submit" name="submit" class="btn btn-primary px-4">Search</button>
        <?php if (isset($_POST['submit'])): ?><a href="book.php" class="btn btn-outline-secondary">Clear</a><?php endif; ?>
    </form>
</div>

<div class="table-card">
    <div class="table-card-header">
        <span><i class="fa-solid fa-book me-2 text-muted"></i>Books <?= isset($_POST['submit']) ? "— {$rowcount} result(s)" : '' ?></span>
    </div>
    <?php if (!$rowcount): ?>
        <div class="text-center py-5 text-muted">No books found</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table" id="tables">
            <thead><tr><th>ID</th><th>Title</th><th>Authors</th><th>Availability</th><th></th></tr></thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td class="text-muted">#<?= $row['BookId'] ?></td>
                <td><strong><?= htmlspecialchars($row['Title']) ?></strong></td>
                <td><?= htmlspecialchars($row['Authors'] ?? '—') ?></td>
                <td>
                    <?php if ($row['Availability'] > 0): ?>
                        <span class="badge bg-success"><?= $row['Availability'] ?> available</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Out of stock</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="bookdetails.php?id=<?= $row['BookId'] ?>" class="btn btn-sm btn-outline-secondary me-1">Details</a>
                    <?php if ($row['Availability'] > 0): ?>
                    <form method="post" action="issue_request.php" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                        <input type="hidden" name="BookId" value="<?= $row['BookId'] ?>">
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

<?php require('incl/footer.php'); ?>
