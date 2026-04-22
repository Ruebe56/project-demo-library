<?php
require('dbconn.php');

if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>All Books</h4>
    <p>Browse and manage the library book collection</p>
</div>

<div class="search-bar">
    <i class="fa-solid fa-magnifying-glass text-muted"></i>
    <form class="d-flex gap-2 flex-fill" action="book.php" method="post">
        <input type="text" name="title" class="form-control" placeholder="Search by name or ID…" <?= isset($_POST['submit']) ? 'value="'.htmlspecialchars($_POST['title']).'"' : '' ?> required>
        <button type="submit" name="submit" class="btn btn-primary px-4">Search</button>
        <?php if (isset($_POST['submit'])): ?>
            <a href="book.php" class="btn btn-outline-secondary">Clear</a>
        <?php endif; ?>
    </form>
</div>

<?php
if (isset($_POST['submit'])) {
    $s    = trim($_POST['title']);
    $like = "%$s%";
    $stmt = mysqli_prepare($conn, "SELECT * FROM book WHERE BookId=? OR Title LIKE ?");
    mysqli_stmt_bind_param($stmt, 'ss', $s, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, "SELECT * FROM book ORDER BY Title");
}
$rowcount = mysqli_num_rows($result);
?>

<div class="table-card">
    <div class="table-card-header">
        <span><i class="fa-solid fa-book me-2 text-muted"></i>Books <?= isset($_POST['submit']) ? "— {$rowcount} result(s)" : '' ?></span>
        <a href="addbook.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-1"></i>Add Book</a>
    </div>
    <?php if (!$rowcount): ?>
        <div class="text-center py-5 text-muted"><i class="fa-solid fa-book-open fa-2x mb-3 d-block"></i>No books found</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table" id="tables">
            <thead>
                <tr><th>ID</th><th>Title</th><th>Availability</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td class="text-muted">#<?= htmlspecialchars($row['BookId']) ?></td>
                    <td><strong><?= htmlspecialchars($row['Title']) ?></strong></td>
                    <td>
                        <?php if ($row['Availability'] > 0): ?>
                            <span class="badge bg-success"><?= $row['Availability'] ?> available</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Out of stock</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="bookdetails.php?id=<?= $row['BookId'] ?>" class="btn btn-sm btn-outline-secondary me-1">Details</a>
                        <a href="edit_book_details.php?id=<?= $row['BookId'] ?>" class="btn btn-sm btn-primary">Edit</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require('incl/footer.php'); ?>
