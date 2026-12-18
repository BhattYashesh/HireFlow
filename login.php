<?php
require_once 'config.php';
$error = '';
try {
    // Demo account is created after schema import, so the project works immediately.
    ensure_demo_employer();
    seed_demo_data();
} catch (Throwable $ex) {
    $error = 'Database connection failed. Import database.sql and check the credentials in config.php. Details: ' . $ex->getMessage();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$error) {
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $stmt = db()->prepare('SELECT id,password_hash FROM employer_profiles WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $row = $stmt->fetch();
    if ($row && password_verify($password, $row['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['employer_id'] = (int)$row['id'];
        redirect('index.php');
    }
    $error = 'Invalid username or password.';
}
if (current_employer_id()) redirect('index.php');
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Sign in · HireFlow</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-page"><div class="login-shell"><div class="login-brand"><div class="brand-mark">H</div><span>HireFlow</span></div><div class="login-card"><div class="eyebrow">EMPLOYER WORKSPACE</div><h1>Find your next<br><span>great teammate.</span></h1><p class="muted">Sign in to discover talent, post opportunities and manage interviews.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="stack-form"><label>Username<input name="username" required value="student" autocomplete="username"></label><label>Password<input type="password" name="password" required value="student" autocomplete="current-password"></label><button class="btn primary full" type="submit">Sign in <span>→</span></button></form><div class="demo-note"><span class="dot"></span> Demo credentials: <b>student</b> / <b>student</b></div><p class="tiny muted">Local demo project. Change demo credentials before using real data.</p><p class="tiny muted">Looking for work? <a href="employee-login.php">Employee sign in</a> · <a href="employee-signup.php">Create employee account</a></p></div><div class="login-footer">Talent is everywhere. Your next hire starts here.</div></div></body></html>
