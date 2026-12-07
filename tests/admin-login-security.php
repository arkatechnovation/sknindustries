<?php
require_once __DIR__ . '/../admin/config/login-security.php';
function check($value, $message) {
    if (!$value) {
        throw new RuntimeException($message);
    }
}
$identity = 'test-' . bin2hex(random_bytes(16));
$path = sys_get_temp_dir() . '/skn-login-' . hash('sha256', realpath(__DIR__ . '/../admin/config') . '|' . $identity) . '.json';
try {
    for ($i = 1; $i <= 4; $i++) {
        check(skn_admin_login_attempt($identity, function () { return false; }, 1000) === 'invalid', 'Early block');
    }
    check(skn_admin_login_attempt($identity, function () { return false; }, 1000) === 'blocked', 'Fifth failure must block');
    $called = false;
    check(skn_admin_login_attempt($identity, function () use (&$called) { $called = true; return true; }, 1899) === 'blocked', 'Block must persist');
    check(!$called, 'Blocked request must not verify credentials');
    check(skn_admin_login_attempt($identity, function () { return true; }, 1900) === 'success', 'Block must expire');
    for ($i = 1; $i <= 4; $i++) {
        check(skn_admin_login_attempt($identity, function () { return false; }, 1901) === 'invalid', 'Success must reset failures');
    }
    echo "Login attempt checks passed.\n";
} finally {
    @unlink($path);
}
