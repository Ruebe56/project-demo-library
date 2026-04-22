<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $to  = trim($_POST['RollNo'] ?? '');
    $msg = trim($_POST['Msg'] ?? '');
    if ($to && $msg) {
        $stmt = mysqli_prepare($conn, "INSERT INTO message (RollNo, Msg, Date, Time) VALUES (?, ?, CURDATE(), CURTIME())");
        mysqli_stmt_bind_param($stmt, 'ss', $to, $msg);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        set_flash('success', "Message sent to {$to}.");
    }
    header('Location: message.php'); exit;
}

$csrf    = $_SESSION['csrf_token'];
$msgs    = mysqli_query($conn, "SELECT m.M_Id, m.RollNo, u.Name, m.Msg, m.Date, m.Time, m.is_read FROM message m LEFT JOIN user u ON u.RollNo=m.RollNo ORDER BY m.Date DESC, m.Time DESC");
$students = mysqli_query($conn, "SELECT RollNo, Name FROM user WHERE Type='Student' ORDER BY Name");
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>Messages</h4>
    <p>Send messages to students and view message history</p>
</div>

<div class="card mb-4">
    <div class="card-header">Send Message</div>
    <div class="card-body">
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Student</label>
                    <select name="RollNo" class="form-select" required>
                        <option value="">Select student…</option>
                        <?php while ($s = mysqli_fetch_assoc($students)): ?>
                        <option value="<?= htmlspecialchars($s['RollNo']) ?>"><?= htmlspecialchars($s['Name']) ?> (<?= htmlspecialchars($s['RollNo']) ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Message</label>
                    <input type="text" name="Msg" class="form-control" placeholder="Type your message…" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100">Send</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="table-card">
    <div class="table-card-header"><span><i class="fa-solid fa-inbox me-2 text-muted"></i>Message History</span></div>
    <div class="table-responsive">
        <table class="table" id="tables">
            <thead><tr><th>To</th><th>Message</th><th>Date</th><th>Time</th></tr></thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($msgs)): ?>
            <tr>
                <td><strong><?= htmlspecialchars($row['Name'] ?? $row['RollNo']) ?></strong><br><small class="text-muted"><?= htmlspecialchars($row['RollNo']) ?></small></td>
                <td><?= htmlspecialchars($row['Msg']) ?></td>
                <td><?= htmlspecialchars($row['Date']) ?></td>
                <td><?= htmlspecialchars($row['Time']) ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require('incl/footer.php'); ?>
