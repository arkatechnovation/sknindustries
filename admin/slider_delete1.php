<?php
require_once __DIR__ . '/config/session-security.php';
skn_admin_require_session();
$trashTable = 'slider1';
$trashIdParam = 'id';
$trashReturn = 'index';
require __DIR__ . '/includes/trash-delete.php';
