<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }
$csrf   = $_SESSION['csrf_token'];
$result = mysqli_query($conn, "SELECT u.RollNo, u.Name, u.Category, u.EmailId, (SELECT COUNT(*) FROM record r WHERE r.RollNo=u.RollNo AND r.Date_of_Return IS NULL AND r.Date_of_Issue IS NOT NULL) AS active FROM user u WHERE u.Type='Student' ORDER BY u.Name");
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>Students</h4>
    <p>All registered student accounts</p>
</div>

<div class="table-card">
    <div class="table-card-header">
        <span><i class="fa-solid fa-users me-2 text-muted"></i>Students (<?= mysqli_num_rows($result) ?>)</span>
    </div>
    <div class="table-responsive">
        <table class="table" id="tables">
            <thead><tr><th>Roll No</th><th>Name</th><th>Category</th><th>Email</th><th>Active Loans</th><th>Actions</th></tr></thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td class="text-muted"><?= htmlspecialchars($row['RollNo']) ?></td>
                <td><strong><?= htmlspecialchars($row['Name']) ?></strong></td>
                <td><span class="badge bg-secondary"><?= htmlspecialchars($row['Category']) ?></span></td>
                <td><?= htmlspecialchars($row['EmailId']) ?></td>
                <td><span class="badge <?= $row['active'] > 0 ? 'bg-primary' : 'bg-light text-dark' ?>"><?= $row['active'] ?></span></td>
                <td>
                    <a href="studentdetails.php?rollno=<?= urlencode($row['RollNo']) ?>" class="btn btn-sm btn-outline-secondary me-1">Details</a>
                    <?php if ($row['active'] == 0): ?>
                    <form method="post" action="remove_student.php" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                        <input type="hidden" name="RollNo" value="<?= htmlspecialchars($row['RollNo']) ?>">
                        <button class="btn btn-sm btn-outline-secondary text-danger" onclick="return confirm('Remove student <?= htmlspecialchars($row['RollNo']) ?>?')">Remove</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require('incl/footer.php'); ?>
