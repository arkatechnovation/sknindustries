<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/trash.php';
if (!isset($_SESSION['ADMIN_LOGIN'])) {
    header('Location: login.php');
    exit;
}
try {
    skn_trash_move($con, $trashTable, (int) ($_GET[$trashIdParam] ?? 0));
    $_SESSION['trash_notice'] = 'Item moved to Trash. You can restore it from the Trash page.';
    header('Location: ' . $trashReturn);
} catch (Throwable $e) {
    $_SESSION['trash_error'] = $e->getMessage();
    header('Location: trash');
}
exit;
