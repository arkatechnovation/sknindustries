<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function skn_admin_logout()
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
    }
    session_destroy();
}

function skn_admin_require_session()
{
    header('Cache-Control: no-store, private');
    if (($_SESSION['ADMIN_LOGIN'] ?? '') !== 'yes'
        || empty($_SESSION['ADMIN_LAST_ACTIVITY'])
        || time() - $_SESSION['ADMIN_LAST_ACTIVITY'] >= 1800) {
        skn_admin_logout();
        header('Location: login.php');
        exit;
    }
    $_SESSION['ADMIN_LAST_ACTIVITY'] = time();
}
