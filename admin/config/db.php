<?php
error_reporting(0);

require_once __DIR__ . '/session-security.php';

require_once __DIR__ . '/../../includes/env.php';

mysqli_report(MYSQLI_REPORT_OFF);

if (!function_exists('skn_open_connection')) {
    function skn_open_connection($host, $user, $pass, $database = null)
    {
        $connection = @mysqli_connect($host, $user, $pass, $database ?: '');

        if (!$connection) {
            return false;
        }

        if ($database && !@mysqli_select_db($connection, $database)) {
            @mysqli_close($connection);
            return false;
        }

        @mysqli_set_charset($connection, 'utf8mb4');

        return $connection;
    }
}

if (!function_exists('skn_bootstrap_local_tables')) {
    function skn_bootstrap_local_tables($connection)
    {
        $queries = [
            "CREATE TABLE IF NOT EXISTS contact_details (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email1 VARCHAR(255) DEFAULT 'sknsales2@gmail.com',
            email2 VARCHAR(255) DEFAULT '',
            phone1 VARCHAR(50) DEFAULT '9990623421',
            phone2 VARCHAR(50) DEFAULT '',
            phone3 VARCHAR(50) DEFAULT '',
            address1 TEXT NULL,
            googlemap TEXT NULL
        )",
            "CREATE TABLE IF NOT EXISTS slider (
            id INT AUTO_INCREMENT PRIMARY KEY,
            image VARCHAR(255) DEFAULT '',
            image_mobile VARCHAR(255) DEFAULT '',
            date VARCHAR(100) DEFAULT '',
            sort_order INT DEFAULT 0
        )",
            "CREATE TABLE IF NOT EXISTS slider1 (
            id INT AUTO_INCREMENT PRIMARY KEY,
            image VARCHAR(255) DEFAULT ''
        )",
            "CREATE TABLE IF NOT EXISTS product (
            proid INT AUTO_INCREMENT PRIMARY KEY,
            catid INT DEFAULT 0,
            product_name VARCHAR(255) DEFAULT '',
            product_url VARCHAR(255) DEFAULT '',
            image VARCHAR(255) DEFAULT '',
            image1 TEXT NULL,
            image_alt VARCHAR(255) DEFAULT '',
            date VARCHAR(100) DEFAULT '',
            description TEXT NULL,
            slug_url VARCHAR(255) DEFAULT ''
        )",
            "CREATE TABLE IF NOT EXISTS partner (
            id INT AUTO_INCREMENT PRIMARY KEY,
            image VARCHAR(255) DEFAULT ''
        )",
            "CREATE TABLE IF NOT EXISTS pro_categories (
            catid INT AUTO_INCREMENT PRIMARY KEY,
            cat_name VARCHAR(255) DEFAULT '',
            cat_url VARCHAR(255) DEFAULT '',
            image VARCHAR(255) DEFAULT '',
            description TEXT NULL,
            slug_url VARCHAR(255) DEFAULT ''
        )",
            "CREATE TABLE IF NOT EXISTS blog (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) DEFAULT '',
            image VARCHAR(255) DEFAULT '',
            admin_name VARCHAR(255) DEFAULT '',
            date VARCHAR(100) DEFAULT '',
            description TEXT NULL,
            slug_url VARCHAR(255) DEFAULT ''
        )",
            "CREATE TABLE IF NOT EXISTS customer (
            id INT AUTO_INCREMENT PRIMARY KEY,
            image VARCHAR(255) DEFAULT ''
        )",
        ];

        foreach ($queries as $query) {
            @mysqli_query($connection, $query);
        }
    }
}

$dbHost = envValue('DB_HOST', 'localhost');
$dbUser = envValue('DB_USERNAME', 'root');
$dbPass = envValue('DB_PASSWORD', '');
$dbName = envValue('DB_DATABASE', 'skn');

$con = skn_open_connection($dbHost, $dbUser, $dbPass, $dbName);

if ($con && in_array($dbHost, ['localhost', '127.0.0.1'], true)) {
    skn_bootstrap_local_tables($con);
}

if (!$con && in_array($dbHost, ['localhost', '127.0.0.1'], true)) {
    $con = skn_open_connection('localhost', 'root', '');

    if ($con) {
        @mysqli_query($con, "CREATE DATABASE IF NOT EXISTS skn_local CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        @mysqli_select_db($con, 'skn_local');
        skn_bootstrap_local_tables($con);
    }
}

if (!$con) {
    die('Database connection failed.');
}

@mysqli_query($con, "ALTER TABLE product ADD COLUMN image_alt VARCHAR(255) DEFAULT ''");
@mysqli_query($con, "ALTER TABLE slider ADD COLUMN sort_order INT DEFAULT 0");
foreach (['partner', 'customer'] as $logoSchemaTable) {
    $logoOrderColumn = mysqli_query($con, "SHOW COLUMNS FROM `$logoSchemaTable` LIKE 'sort_order'");
    if ($logoOrderColumn && mysqli_num_rows($logoOrderColumn) === 0) {
        mysqli_query($con, "ALTER TABLE `$logoSchemaTable` ADD COLUMN sort_order INT DEFAULT 0");
    }
}
?>
