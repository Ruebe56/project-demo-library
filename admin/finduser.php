<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }

$result   = null;
$rowcount = 0;
if (isset($_POST['submit'])) {
    $s    = trim($_POST['query']);
    $like = "%$s%";
    $stmt = mysqli_prepare($conn, "SELECT * FROM user WHERE Type='Student' AND (RollNo=? OR Name LIKE ? OR EmailId LIKE ?) ORDER BY Name");
    mysqli_stmt_bind_param($stmt, 'sss', $s, $like, $like);
    mysqli_stmt_execute($stmt);
    $result   = mysqli_stmt_get_result($stmt);
    $rowcount = mysqli_num_rows($result);
}
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>Find User</h4>
    <p>Search student accounts</p>
</div>

<div class="search-bar">
    <i class="fa-solid fa-magnifying-glass text-muted"></i>
    <form class="d-flex gap-2 flex-fill" method="post">
        <input type="text" name="query" class="form-control" placeholder="Search by name, roll no, or email…" <?= isset($_POST['submit']) ? 'value="'.htmlspecialchars($_POST['query']).'"' : '' ?> required>
        <button type="submit" name="submit" class="btn btn-primary px-4">Search</button>
        <?php if (isset($_POST['submit'])): ?><a href="finduser.php" class="btn btn-outline-secondary">Clear</a><?php endif; ?>
    </form>
</div>

<?php if ($result !== null): ?>
<div class="table-card">
    <div class="table-card-header"><span><?= $rowcount ?> result(s)</span></div>
    <?php if (!$rowcount): ?>
        <div class="text-center py-4 text-muted">No students found</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Roll No</th><th>Name</th><th>Category</th><th>Email</th><th></th></tr></thead>
            <tbody>
            <?php while ($r = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td class="text-muted"><?= htmlspecialchars($r['RollNo']) ?></td>
                <td><strong><?= htmlspecialchars($r['Name']) ?></strong></td>
                <td><span class="badge bg-secondary"><?= htmlspecialchars($r['Category']) ?></span></td>
                <td><?= htmlspecialchars($r['EmailId']) ?></td>
                <td><a href="studentdetails.php?rollno=<?= urlencode($r['RollNo']) ?>" class="btn btn-sm btn-outline-secondary">Details</a></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php require('incl/footer.php'); ?>
