<?php
require_once 'config.php';
$error = '';
try {
    ensure_demo_employee();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username'] ?? '');
        $password = (string)($_POST['password'] ?? '');
        $stmt = db()->prepare('SELECT id,password_hash FROM employee_profiles WHERE username=? AND password_hash IS NOT NULL LIMIT 1');
        $stmt->execute([$username]);
        $row = $stmt->fetch();
        if ($row && password_verify($password, $row['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['employee_id'] = (int)$row['id'];
            unset($_SESSION['employer_id']);
            redirect('employee/index.php');
        }
        $error = 'Invalid employee username or password.';
    }
} catch (Throwable $ex) {
    $error = 'Database connection failed. Import database.sql and check DB settings in config.php. ' . $ex->getMessage();
}
if (current_employee_id()) redirect('employee/index.php');
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Employee sign in · HireFlow</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-page"><div class="login-shell"><div class="login-brand"><div class="brand-mark">H</div><span>HireFlow</span></div><div class="login-card"><div class="eyebrow">EMPLOYEE WORKSPACE</div><h1>Discover your<br><span>next opportunity.</span></h1><p class="muted">Sign in to explore companies, find jobs and manage interviews.</p>
<?php if ($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?>
<form method="post" class="stack-form"><label>Username<input name="username" required autocomplete="username" value="employee"></label><label>Password<input type="password" name="password" required autocomplete="current-password" value="employee"></label><button class="btn primary full" type="submit">Sign in <span>→</span></button></form>
<div class="demo-note"><span class="dot"></span> Demo credentials: <b>employee</b> / <b>employee</b></div>
<p class="tiny muted">New here? <a href="employee-signup.php">Create employee account</a></p><p class="tiny muted">Hiring for a company? <a href="login.php">Employer sign in</a></p></div></div></body></html>
