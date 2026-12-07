<?php
require_once __DIR__ . '/config/session-security.php';
skn_admin_require_session();
$trashTable = 'pro_categories';
$trashIdParam = 'catid';
$trashReturn = 'product-detail';
require __DIR__ . '/includes/trash-delete.php';
