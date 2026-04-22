<?php
$_nav_rollno = $_SESSION['RollNo'] ?? '';
$_nav_name   = '';
if ($_nav_rollno) {
    $s = mysqli_prepare($conn, "SELECT Name FROM user WHERE RollNo=?");
    mysqli_stmt_bind_param($s, 's', $_nav_rollno);
    mysqli_stmt_execute($s);
    mysqli_stmt_bind_result($s, $_nav_name);
    mysqli_stmt_fetch($s);
    mysqli_stmt_close($s);
}
$_nav_initials = strtoupper(substr($_nav_name ?: $_nav_rollno, 0, 2));
?>
<nav class="navbar top-navbar fixed-top">
    <div class="container-fluid px-3">
        <a class="navbar-brand" href="index.php">
            <div class="brand-icon"><i class="fa-solid fa-book-open"></i></div>
            RUEBE LIBRARY
        </a>
        <div class="dropdown ms-auto">
            <div class="user-badge" data-bs-toggle="dropdown">
                <div class="user-avatar"><?= htmlspecialchars($_nav_initials) ?></div>
                <span class="d-none d-md-inline"><?= htmlspecialchars($_nav_name ?: $_nav_rollno) ?></span>
                <i class="fa-solid fa-chevron-down ms-1" style="font-size:.6rem; opacity:.6"></i>
            </div>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <div class="px-3 py-2 border-bottom mb-1">
                        <div style="font-size:.85rem; font-weight:800; color:#1C1B18"><?= htmlspecialchars($_nav_name) ?></div>
                        <div style="font-size:.75rem; color:#78716C; font-weight:600;"><?= htmlspecialchars(strtoupper($_nav_rollno)) ?></div>
                    </div>
                </li>
                <li><a class="dropdown-item" href="profile.php"><i class="fa-solid fa-user me-2 text-muted"></i>My Profile</a></li>
                <li><hr class="dropdown-divider my-1"></li>
                <li><a class="dropdown-item text-danger" href="logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Sign Out</a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="layout">
