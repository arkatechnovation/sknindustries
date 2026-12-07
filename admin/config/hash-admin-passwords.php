<?php
// Run from PHP CLI only; never expose database maintenance through HTTP.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../../includes/env.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$connection = null;
try {
    $connection = mysqli_connect(envValue('DB_HOST', 'localhost'), envValue('DB_USERNAME', 'root'), envValue('DB_PASSWORD', ''), envValue('DB_DATABASE', 'skn'));
    mysqli_set_charset($connection, 'utf8mb4');
    mysqli_begin_transaction($connection);
    $rows = mysqli_query($connection, 'SELECT id, password FROM admin_users FOR UPDATE');
    $update = mysqli_prepare($connection, 'UPDATE admin_users SET password = ? WHERE id = ?');
    $count = 0;
    $verified = 0;
    while ($row = mysqli_fetch_assoc($rows)) {
        $password = (string) $row['password'];
        if (!empty(password_get_info($password)['algo'])) {
            $verified++;
            continue;
        }
        if ($password === '' || strlen($password) > 72) {
            throw new RuntimeException('Password cannot be safely converted to bcrypt.');
        }
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $id = (int) $row['id'];
        mysqli_stmt_bind_param($update, 'si', $hash, $id);
        mysqli_stmt_execute($update);
        $check = mysqli_prepare($connection, 'SELECT password FROM admin_users WHERE id = ?');
        mysqli_stmt_bind_param($check, 'i', $id);
        mysqli_stmt_execute($check);
        mysqli_stmt_bind_result($check, $saved);
        mysqli_stmt_fetch($check);
        mysqli_stmt_close($check);
        if (!password_verify($password, $saved)) {
            throw new RuntimeException('Stored password verification failed.');
        }
        $count++;
    }
    mysqli_commit($connection);
    echo "Converted {$count} admin password(s); {$verified} already hashed. Stored hashes verified.\n";
} catch (Throwable $error) {
    if ($connection) {
        mysqli_rollback($connection);
    }
    fwrite(STDERR, "Password conversion failed; no successful conversion reported. Check database availability and schema.\n");
    exit(1);
}
