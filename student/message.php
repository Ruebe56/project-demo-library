<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Student') { header('Location: ../index.php'); exit; }
$rollno = $_SESSION['RollNo'];

// Mark all messages as read
mysqli_query($conn, "UPDATE message SET is_read=1 WHERE RollNo='".mysqli_real_escape_string($conn,$rollno)."'");

$stmt = mysqli_prepare($conn, "SELECT Msg, Date, Time FROM message WHERE RollNo=? ORDER BY Date DESC, Time DESC");
mysqli_stmt_bind_param($stmt, 's', $rollno);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
mysqli_stmt_close($stmt);
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>Messages</h4>
    <p>Notifications from the library admin</p>
</div>

<div class="table-card">
    <div class="table-card-header"><span><i class="fa-solid fa-inbox me-2 text-muted"></i>Messages (<?= mysqli_num_rows($result) ?>)</span></div>
    <?php if (!mysqli_num_rows($result)): ?>
        <div class="text-center py-5 text-muted">No messages</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table" id="tables">
            <thead><tr><th>Message</th><th>Date</th><th>Time</th></tr></thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= htmlspecialchars($row['Msg']) ?></td>
                <td><?= $row['Date'] ?></td>
                <td><?= $row['Time'] ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require('incl/footer.php'); ?>
