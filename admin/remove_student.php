<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }
verify_csrf();

$rollno = trim($_POST['RollNo'] ?? '');
if (!$rollno) { set_flash('error', 'Invalid request.'); header('Location: student.php'); exit; }

$stmt = mysqli_prepare($conn, "DELETE FROM user WHERE RollNo=? AND Type='Student'");
mysqli_stmt_bind_param($stmt, 's', $rollno);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

set_flash('success', "Student {$rollno} removed.");
header('Location: student.php'); exit;
