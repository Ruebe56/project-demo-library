<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Student') { header('Location: ../index.php'); exit; }

$id     = (int)($_GET['id'] ?? 0);
$rollno = $_SESSION['RollNo'];
if (!$id) { header('Location: book.php'); exit; }

$stmt = mysqli_prepare($conn, "SELECT b.*, GROUP_CONCAT(a.Author SEPARATOR ', ') AS Authors FROM book b LEFT JOIN author a ON a.BookId=b.BookId WHERE b.BookId=? GROUP BY b.BookId");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$book = mysqli_stmt_get_result($stmt)->fetch_assoc();
mysqli_stmt_close($stmt);
if (!$book) { set_flash('error', 'Book not found.'); header('Location: book.php'); exit; }

// Check if student already has active/pending for this book
$stmt = mysqli_prepare($conn, "SELECT id FROM record WHERE RollNo=? AND BookId=? AND Date_of_Return IS NULL");
mysqli_stmt_bind_param($stmt, 'si', $rollno, $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
$already = mysqli_stmt_num_rows($stmt);
mysqli_stmt_close($stmt);

$csrf = $_SESSION['csrf_token'];
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4><?= htmlspecialchars($book['Title']) ?></h4>
    <p>Book #<?= $book['BookId'] ?></p>
</div>

<div class="card" style="max-width:540px">
    <div class="card-header">Details</div>
    <div class="card-body">
        <table class="table table-borderless mb-0" style="font-size:.875rem">
            <tr><td class="text-muted fw-500" width="120">Author(s)</td><td><?= htmlspecialchars($book['Authors'] ?? '—') ?></td></tr>
            <tr><td class="text-muted fw-500">Publisher</td><td><?= htmlspecialchars($book['Publisher']) ?></td></tr>
            <tr><td class="text-muted fw-500">Year</td><td><?= htmlspecialchars($book['Year']) ?></td></tr>
            <tr><td class="text-muted fw-500">Availability</td><td>
                <?php if ($book['Availability'] > 0): ?>
                    <span class="badge bg-success"><?= $book['Availability'] ?> available</span>
                <?php else: ?>
                    <span class="badge bg-danger">Out of stock</span>
                <?php endif; ?>
            </td></tr>
        </table>
        <div class="mt-4">
            <?php if ($already): ?>
                <span class="text-muted" style="font-size:.875rem"><i class="fa-solid fa-circle-check me-1 text-success"></i>You already have an active or pending request for this book.</span>
            <?php elseif ($book['Availability'] > 0): ?>
                <form method="post" action="issue_request.php" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                    <input type="hidden" name="BookId" value="<?= $id ?>">
                    <button class="btn btn-primary">Request to Borrow</button>
                </form>
            <?php else: ?>
                <button class="btn btn-secondary" disabled>Not Available</button>
            <?php endif; ?>
            <a href="book.php" class="btn btn-outline-secondary ms-2">Back</a>
        </div>
    </div>
</div>

<?php require('incl/footer.php'); ?>
