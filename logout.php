<?php
require_once 'config.php';
$wasEmployee = current_employee_id() > 0;
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();
header('Location: ' . ($wasEmployee ? 'employee-login.php' : 'login.php'));
exit;
