<?php
require_once __DIR__ . '/config/session-security.php';
skn_admin_require_session();
$trashTable = 'blog';
$trashIdParam = 'id';
$trashReturn = 'blog-detail';
require __DIR__ . '/includes/trash-delete.php';
