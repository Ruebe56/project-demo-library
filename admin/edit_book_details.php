<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }

$id = (int)($_GET['id'] ?? $_POST['BookId'] ?? 0);
if (!$id) { header('Location: book.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title     = trim($_POST['Title'] ?? '');
    $publisher = trim($_POST['Publisher'] ?? '');
    $year      = trim($_POST['Year'] ?? '');
    $qty       = (int)($_POST['Availability'] ?? 0);

    $stmt = mysqli_prepare($conn, "UPDATE book SET Title=?, Publisher=?, Year=?, Availability=? WHERE BookId=?");
    mysqli_stmt_bind_param($stmt, 'sssii', $title, $publisher, $year, $qty, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    set_flash('success', "Book #{$id} updated.");
    header("Location: bookdetails.php?id={$id}"); exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM book WHERE BookId=?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$book = mysqli_stmt_get_result($stmt)->fetch_assoc();
mysqli_stmt_close($stmt);
if (!$book) { set_flash('error', 'Book not found.'); header('Location: book.php'); exit; }
$csrf = $_SESSION['csrf_token'];
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>Edit Book</h4>
    <p>#<?= $book['BookId'] ?> — <?= htmlspecialchars($book['Title']) ?></p>
</div>

<div class="card" style="max-width:560px">
    <div class="card-header">Edit Details</div>
    <div class="card-body">
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <input type="hidden" name="BookId" value="<?= $id ?>">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="Title" class="form-control" value="<?= htmlspecialchars($book['Title']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Publisher</label>
                <input type="text" name="Publisher" class="form-control" value="<?= htmlspecialchars($book['Publisher']) ?>" required>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-6">
                    <label class="form-label">Year</label>
                    <input type="text" name="Year" class="form-control" value="<?= htmlspecialchars($book['Year']) ?>" maxlength="4" required>
                </div>
                <div class="col-6">
                    <label class="form-label">Availability</label>
                    <input type="number" name="Availability" class="form-control" value="<?= $book['Availability'] ?>" min="0" required>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary">Save Changes</button>
                <a href="bookdetails.php?id=<?= $id ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require('incl/footer.php'); ?>
