<?php
require('dbconn.php');

if (isset($_POST['signin'])) {
    verify_csrf();
    $u = trim($_POST['RollNo']);
    $p = $_POST['Password'];

    $stmt = mysqli_prepare($conn, "SELECT Password, Type FROM user WHERE RollNo = ?");
    mysqli_stmt_bind_param($stmt, 's', $u);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $stored_hash, $user_type);
    $found = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    $authenticated = false;
    if ($found) {
        if (password_verify($p, $stored_hash)) {
            $authenticated = true;
        } elseif ($stored_hash === $p) {
            $new_hash = password_hash($p, PASSWORD_BCRYPT);
            $upd = mysqli_prepare($conn, "UPDATE user SET Password = ? WHERE RollNo = ?");
            mysqli_stmt_bind_param($upd, 'ss', $new_hash, $u);
            mysqli_stmt_execute($upd);
            mysqli_stmt_close($upd);
            $authenticated = true;
        }
    }

    if ($authenticated) {
        session_regenerate_id(true);
        $_SESSION['RollNo'] = $u;
        $_SESSION['Type']   = $user_type;
        header('Location: ' . ($user_type === 'Admin' ? 'admin/index.php' : 'student/index.php'));
        exit;
    } else {
        $login_error = 'Incorrect Roll No or Password.';
    }
}

if (isset($_POST['signup'])) {
    verify_csrf();
    $name     = trim($_POST['Name']);
    $email    = trim($_POST['Email']);
    $password = password_hash($_POST['Password'], PASSWORD_BCRYPT);
    $mobno    = trim($_POST['PhoneNumber']);
    $rollno   = trim($_POST['RollNo']);
    $category = $_POST['Category'];
    $type     = 'Student';

    $stmt = mysqli_prepare($conn, "INSERT INTO user (Name, Type, Category, RollNo, EmailId, MobNo, Password) VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'sssssss', $name, $type, $category, $rollno, $email, $mobno, $password);
    if (mysqli_stmt_execute($stmt)) {
        $signup_success = 'Registration successful. Please sign in.';
    } else {
        $signup_error = 'Roll No or email already exists.';
    }
    mysqli_stmt_close($stmt);
}

$active_tab = (!empty($signup_error) || !empty($signup_success)) ? 'signup' : 'signin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruebe Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0; padding: 0;
            font-family: 'Nunito', sans-serif;
            min-height: 100vh;
            background: #FAF8F5;
            display: flex;
        }

        /* ── Left panel ── */
        .auth-left {
            width: 42%;
            background: #1C1B18;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 52px 48px;
            position: relative;
            overflow: hidden;
        }
        .auth-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 70% 60% at 20% 80%, rgba(194,65,12,.22) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 80% 20%, rgba(194,65,12,.10) 0%, transparent 55%);
        }
        .auth-left > * { position: relative; z-index: 1; }

        .auth-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .auth-logo-icon {
            width: 42px; height: 42px;
            background: #C2410C;
            border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            color: #fff;
        }
        .auth-logo-text {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.1rem;
            color: #F5F0EB;
            letter-spacing: .3px;
        }

        .auth-headline {
            margin-top: auto;
            padding-bottom: 8px;
        }
        .auth-headline h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: #F5F0EB;
            line-height: 1.2;
            margin: 0 0 18px;
        }
        .auth-headline h1 em {
            font-style: italic;
            color: #FDBA74;
        }
        .auth-headline p {
            color: #A8A29E;
            font-size: .95rem;
            font-weight: 500;
            line-height: 1.7;
            margin: 0;
        }

        .auth-quote {
            border-left: 3px solid #C2410C;
            padding-left: 16px;
            margin-top: 40px;
        }
        .auth-quote p {
            color: #78716C;
            font-size: .82rem;
            font-weight: 500;
            font-style: italic;
            margin: 0 0 4px;
        }
        .auth-quote span { color: #57534E; font-size: .78rem; font-weight: 700; }

        /* ── Right panel ── */
        .auth-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 32px;
        }
        .auth-form-wrap { width: 100%; max-width: 420px; }

        .auth-form-wrap h2 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.6rem;
            color: #1C1B18;
            margin: 0 0 6px;
        }
        .auth-form-wrap .subtitle {
            color: #78716C;
            font-size: .875rem;
            font-weight: 500;
            margin-bottom: 28px;
        }

        .auth-tabs {
            display: flex;
            gap: 4px;
            background: #F0EDE9;
            border-radius: 10px;
            padding: 4px;
            margin-bottom: 28px;
        }
        .auth-tab {
            flex: 1;
            text-align: center;
            padding: 8px 12px;
            border-radius: 7px;
            font-size: .85rem;
            font-weight: 700;
            color: #78716C;
            cursor: pointer;
            border: none;
            background: transparent;
            transition: all .18s;
        }
        .auth-tab.active {
            background: #fff;
            color: #1C1B18;
            box-shadow: 0 1px 4px rgba(28,27,24,.12);
        }

        .tab-pane { display: none; }
        .tab-pane.show { display: block; }

        .form-label {
            font-size: .75rem;
            font-weight: 800;
            color: #78716C;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 6px;
            display: block;
        }
        .form-control, .form-select {
            width: 100%;
            border: 1.5px solid #E7E5E4;
            border-radius: 9px;
            padding: 10px 14px;
            font-size: .9rem;
            font-family: 'Nunito', sans-serif;
            font-weight: 600;
            background: #FDFCFA;
            color: #1C1B18;
            transition: border-color .15s, box-shadow .15s;
            outline: none;
        }
        .form-control:focus, .form-select:focus {
            border-color: #C2410C;
            box-shadow: 0 0 0 3px rgba(194,65,12,.12);
            background: #fff;
        }
        .form-control::placeholder { color: #C4BDB9; font-weight: 500; }

        .btn-auth {
            width: 100%;
            padding: 11px;
            background: #C2410C;
            color: #fff;
            border: none;
            border-radius: 9px;
            font-family: 'Nunito', sans-serif;
            font-size: .9rem;
            font-weight: 800;
            cursor: pointer;
            transition: background .15s, transform .12s, box-shadow .15s;
            letter-spacing: .2px;
        }
        .btn-auth:hover {
            background: #9A3412;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(194,65,12,.3);
        }

        .alert {
            padding: 10px 14px;
            border-radius: 9px;
            font-size: .85rem;
            font-weight: 600;
            border: none;
            margin-bottom: 18px;
        }
        .alert-danger  { background: #FFF1F2; color: #9F1239; }
        .alert-success { background: #ECFDF5; color: #065F46; }

        .mb-3 { margin-bottom: 16px; }
        .row { display: flex; flex-wrap: wrap; margin: 0 -8px; }
        .col-md-6 { width: 50%; padding: 0 8px; }
        @media (max-width: 500px) { .col-md-6 { width: 100%; } }

        .auth-footer {
            margin-top: 28px;
            text-align: center;
            color: #A8A29E;
            font-size: .78rem;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .auth-left { display: none; }
            .auth-right { padding: 32px 20px; }
        }
    </style>
</head>
<body>

<!-- Left panel -->
<div class="auth-left">
    <div class="auth-logo">
        <div class="auth-logo-icon"><i class="fa-solid fa-book-open"></i></div>
        <span class="auth-logo-text">Ruebe Library</span>
    </div>

    <div class="auth-headline">
        <h1>Your gateway to <em>knowledge.</em></h1>
        <p>Browse thousands of books, manage your loans,<br>and track your reading journey — all in one place.</p>

        <div class="auth-quote">
            <p>"A reader lives a thousand lives before he dies. The man who never reads lives only one."</p>
            <span>— George R.R. Martin</span>
        </div>
    </div>
</div>

<!-- Right panel -->
<div class="auth-right">
    <div class="auth-form-wrap">
        <h2>Welcome back</h2>
        <p class="subtitle">Sign in to your library account</p>

        <?php if (!empty($login_error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($login_error) ?></div>
        <?php endif; ?>
        <?php if (!empty($signup_success)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($signup_success) ?></div>
        <?php endif; ?>
        <?php if (!empty($signup_error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($signup_error) ?></div>
        <?php endif; ?>

        <!-- Tabs -->
        <div class="auth-tabs">
            <button class="auth-tab <?= $active_tab === 'signin' ? 'active' : '' ?>" onclick="switchTab('signin')">Sign In</button>
            <button class="auth-tab <?= $active_tab === 'signup' ? 'active' : '' ?>" onclick="switchTab('signup')">Sign Up</button>
        </div>

        <!-- Sign In -->
        <div class="tab-pane <?= $active_tab === 'signin' ? 'show' : '' ?>" id="pane-signin">
            <form action="index.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <div class="mb-3">
                    <label class="form-label">Roll No</label>
                    <input type="text" name="RollNo" class="form-control" placeholder="Enter your roll number" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="Password" class="form-control" placeholder="Enter your password" required>
                </div>
                <button type="submit" name="signin" class="btn-auth">Sign In</button>
            </form>
        </div>

        <!-- Sign Up -->
        <div class="tab-pane <?= $active_tab === 'signup' ? 'show' : '' ?>" id="pane-signup">
            <form action="index.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="Name" class="form-control" placeholder="Full name" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Roll Number</label>
                        <input type="text" name="RollNo" class="form-control" placeholder="Roll No" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="Email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="PhoneNumber" class="form-control" placeholder="Phone number" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="Password" class="form-control" placeholder="Password" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category</label>
                        <select name="Category" class="form-select">
                            <option value="GEN">General (GEN)</option>
                            <option value="OBC">OBC</option>
                            <option value="SC">SC</option>
                            <option value="ST">ST</option>
                        </select>
                    </div>
                </div>
                <button type="submit" name="signup" class="btn-auth">Create Account</button>
            </form>
        </div>

        <div class="auth-footer">&copy; 2025 Ruebe Library &mdash; All rights reserved.</div>
    </div>
</div>

<script>
function switchTab(tab) {
    document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('show'));
    document.querySelector('[onclick="switchTab(\'' + tab + '\')"]').classList.add('active');
    document.getElementById('pane-' + tab).classList.add('show');
}
</script>
</body>
</html>
