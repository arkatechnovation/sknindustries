<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/login-security.php';
header('Cache-Control: no-store, private');
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $matchedUsername = null;
    $result = skn_admin_login_attempt($_SERVER['REMOTE_ADDR'] ?? 'unknown', function () use ($con, $username, $password, &$matchedUsername) {
        if ($username === '' || $password === '' || strlen($username) > 100 || strlen($password) > 4096) {
            return false;
        }
        $stmt = mysqli_prepare($con, 'SELECT username, password FROM admin_users WHERE username = ? LIMIT 1');
        if (!$stmt) {
            throw new RuntimeException('Login query unavailable');
        }
        mysqli_stmt_bind_param($stmt, 's', $username);
        if (!mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            throw new RuntimeException('Login query unavailable');
        }
        mysqli_stmt_bind_result($stmt, $storedUsername, $storedPassword);
        $found = mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        if (!$found) {
            return false;
        }
        $info = password_get_info($storedPassword);
        $valid = !empty($info['algo']) ? password_verify($password, $storedPassword) : hash_equals($storedPassword, $password);
        if ($valid) {
            $matchedUsername = $storedUsername;
        }
        return $valid;
    });
    if ($result === 'success') {
        session_regenerate_id(true);
        $_SESSION = [
            'ADMIN_LOGIN' => 'yes',
            'ADMIN_USERNAME' => $matchedUsername,
            'ADMIN_LAST_ACTIVITY' => time(),
        ];
        header('Location: index.php');
        exit;
    }
    $msg = $result === 'blocked'
        ? 'Too many incorrect attempts. Please try again after 15 minutes.'
        : ($result === 'unavailable' ? 'Login temporarily unavailable. Please try again later.' : 'Please enter correct login details.');
}
