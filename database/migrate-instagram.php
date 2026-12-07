<?php
// Run once per environment: php database/migrate-instagram.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../admin/config/db.php';
$sql = file_get_contents(__DIR__ . '/migrations/20261207_instagram.sql');
if (!mysqli_multi_query($con, $sql)) {
    fwrite(STDERR, "Instagram migration failed.\n");
    exit(1);
}
do {
    if ($result = mysqli_store_result($con)) {
        mysqli_free_result($result);
    }
    if (mysqli_errno($con)) {
        fwrite(STDERR, "Instagram migration failed.\n");
        exit(1);
    }
    $more = mysqli_more_results($con);
    if ($more && !mysqli_next_result($con)) {
        fwrite(STDERR, "Instagram migration failed.\n");
        exit(1);
    }
} while ($more);
echo "Instagram tables are ready. Existing records preserved.\n";
