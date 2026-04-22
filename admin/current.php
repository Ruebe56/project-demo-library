<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }
$result = mysqli_query($conn, "SELECT r.RollNo, r.BookId, b.Title, u.Name, r.Date_of_Issue, r.Due_Date, r.Renewals_left FROM record r JOIN book b ON b.BookId=r.BookId JOIN user u ON u.RollNo=r.RollNo WHERE r.Date_of_Issue IS NOT NULL AND r.Date_of_Return IS NULL ORDER BY r.Due_Date ASC");
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>Issued Books</h4>
    <p>All currently borrowed books</p>
</div>

<div class="table-card">
    <div class="table-card-header">
        <span><i class="fa-solid fa-clipboard-list me-2 text-muted"></i>Active Loans (<?= mysqli_num_rows($result) ?>)</span>
    </div>
    <?php if (!mysqli_num_rows($result)): ?>
        <div class="text-center py-5 text-muted"><i class="fa-solid fa-book fa-2x mb-3 d-block"></i>No books currently issued</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table" id="tables">
            <thead><tr><th>Student</th><th>Book</th><th>Issued</th><th>Due Date</th><th>Renewals Left</th><th>Status</th><th>Fine</th></tr></thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)):
                $today        = new DateTime();
                $due          = new DateTime($row['Due_Date']);
                $overdue      = $today > $due;
                $overdue_days = $overdue ? $today->diff($due)->days : 0;
                $fine         = $overdue_days * FINE_PER_DAY;
            ?>
            <tr>
                <td><strong><?= htmlspecialchars($row['Name']) ?></strong><br><small class="text-muted"><?= htmlspecialchars($row['RollNo']) ?></small></td>
                <td><?= htmlspecialchars($row['Title']) ?><br><small class="text-muted">#<?= $row['BookId'] ?></small></td>
                <td><?= htmlspecialchars($row['Date_of_Issue']) ?></td>
                <td><?= htmlspecialchars($row['Due_Date']) ?></td>
                <td><span class="badge bg-secondary"><?= $row['Renewals_left'] ?></span></td>
                <td><?= $overdue ? '<span class="badge bg-danger">Overdue</span>' : '<span class="badge bg-success">Active</span>' ?></td>
                <td><?= $overdue ? '<span class="badge bg-danger">RM '.number_format($fine,2).'</span>' : '<span class="text-muted" style="font-size:.75rem">—</span>' ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require('incl/footer.php'); ?>
