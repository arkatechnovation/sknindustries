<?php
require_once __DIR__ . '/config/session-security.php';
skn_admin_require_session();
$trashTable = 'product';
$trashIdParam = 'proid';
$trashReturn = 'product-detail';
require __DIR__ . '/includes/trash-delete.php';
