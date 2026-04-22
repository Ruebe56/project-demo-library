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

        <div class="sidebar-label">Books</div>
        <a class="nav-link <?= in_array($_page, ['book.php','bookdetails.php']) ? 'active' : '' ?>" href="book.php">
            <i class="fa-solid fa-book"></i> Browse Books
        </a>
        <a class="nav-link <?= $_page === 'current.php' ? 'active' : '' ?>" href="current.php">
            <i class="fa-solid fa-clipboard-list"></i> My Loans
        </a>
        <a class="nav-link <?= $_page === 'history.php' ? 'active' : '' ?>" href="history.php">
            <i class="fa-solid fa-clock-rotate-left"></i> Borrow History
        </a>
    </div>
    <div class="sidebar-footer">
        <a class="nav-link" href="logout.php">
            <i class="fa-solid fa-right-from-bracket"></i> Sign Out
        </a>
    </div>
</aside>
<div class="main-area">
