<?php
require_once __DIR__ . '/config/session-security.php';
skn_admin_logout();
header('Location: login.php');
exit;
