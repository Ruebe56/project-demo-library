<?php $_page = basename($_SERVER['PHP_SELF']); ?>
<aside class="sidebar">
    <div class="sidebar-section">
        <div class="sidebar-label">Main</div>
        <a class="nav-link <?= $_page === 'index.php' ? 'active' : '' ?>" href="index.php">
            <i class="fa-solid fa-house"></i> Dashboard
        </a>
        <a class="nav-link <?= $_page === 'message.php' ? 'active' : '' ?>" href="message.php">
            <i class="fa-solid fa-inbox"></i> Messages
        </a>

        <div class="sidebar-label">Library</div>
        <a class="nav-link <?= in_array($_page, ['book.php','bookdetails.php']) ? 'active' : '' ?>" href="book.php">
            <i class="fa-solid fa-book"></i> All Books
        </a>
        <a class="nav-link <?= $_page === 'addbook.php' ? 'active' : '' ?>" href="addbook.php">
            <i class="fa-solid fa-circle-plus"></i> Add Book
        </a>
        <a class="nav-link <?= in_array($_page, ['requests.php','issue_requests.php','renew_requests.php','return_requests.php']) ? 'active' : '' ?>" href="requests.php">
            <i class="fa-solid fa-list-check"></i> Requests
        </a>
        <a class="nav-link <?= $_page === 'current.php' ? 'active' : '' ?>" href="current.php">
            <i class="fa-solid fa-clipboard-list"></i> Issued Books
        </a>

        <div class="sidebar-label">Users</div>
        <a class="nav-link <?= in_array($_page, ['student.php','studentdetails.php']) ? 'active' : '' ?>" href="student.php">
            <i class="fa-solid fa-users"></i> Students
        </a>
    </div>
    <div class="sidebar-footer">
        <a class="nav-link" href="logout.php">
            <i class="fa-solid fa-right-from-bracket"></i> Sign Out
        </a>
    </div>
</aside>
<div class="main-area">
