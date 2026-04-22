<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: book.php'); exit; }

$stmt = mysqli_prepare($conn, "SELECT * FROM book WHERE BookId=?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$book = mysqli_stmt_get_result($stmt)->fetch_assoc();
mysqli_stmt_close($stmt);
if (!$book) { set_flash('error', 'Book not found.'); header('Location: book.php'); exit; }

$authors = mysqli_query($conn, "SELECT Author FROM author WHERE BookId={$id}");
$holders = mysqli_query($conn, "SELECT r.RollNo, u.Name, r.Date_of_Issue, r.Due_Date FROM record r JOIN user u ON u.RollNo=r.RollNo WHERE r.BookId={$id} AND r.Date_of_Return IS NULL AND r.Date_of_Issue IS NOT NULL");
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4><?= htmlspecialchars($book['Title']) ?></h4>
    <p>Book details — #<?= $book['BookId'] ?></p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-header">Details</div>
            <div class="card-body">
                <table class="table table-borderless mb-0" style="font-size:.875rem">
                    <tr><td class="text-muted fw-500" width="120">ID</td><td>#<?= $book['BookId'] ?></td></tr>
                    <tr><td class="text-muted fw-500">Publisher</td><td><?= htmlspecialchars($book['Publisher']) ?></td></tr>
                    <tr><td class="text-muted fw-500">Year</td><td><?= htmlspecialchars($book['Year']) ?></td></tr>
                    <tr><td class="text-muted fw-500">Available</td><td><?= $book['Availability'] ?></td></tr>
                    <tr><td class="text-muted fw-500">Authors</td><td><?php while ($a = mysqli_fetch_row($authors)) echo htmlspecialchars($a[0]).'<br>'; ?></td></tr>
                </table>
                <div class="mt-3">
                    <a href="edit_book_details.php?id=<?= $book['BookId'] ?>" class="btn btn-primary btn-sm">Edit</a>
                    <a href="book.php" class="btn btn-outline-secondary btn-sm ms-2">Back</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="table-card">
    <div class="table-card-header"><span>Currently Issued To</span></div>
    <?php if (!mysqli_num_rows($holders)): ?>
        <div class="text-center py-4 text-muted">No one currently has this book</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Student</th><th>Issued</th><th>Due</th></tr></thead>
            <tbody>
            <?php while ($r = mysqli_fetch_assoc($holders)): ?>
            <tr>
                <td><strong><?= htmlspecialchars($r['Name']) ?></strong><br><small class="text-muted"><?= htmlspecialchars($r['RollNo']) ?></small></td>
                <td><?= $r['Date_of_Issue'] ?></td>
                <td><?= $r['Due_Date'] ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require('incl/footer.php'); ?>
