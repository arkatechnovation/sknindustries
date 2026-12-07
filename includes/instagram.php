<?php
// Shared validation and storage rules; this file performs no writes on inclusion.
function skn_instagram_escape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function skn_instagram_url($value, $profile = false)
{
    if (!is_string($value) || strlen($value) > 255 || !filter_var($value, FILTER_VALIDATE_URL)) {
        return false;
    }
    $parts = parse_url($value);
    if (($parts['scheme'] ?? '') !== 'https'
        || !in_array(strtolower($parts['host'] ?? ''), ['instagram.com', 'www.instagram.com'], true)
        || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {
        return false;
    }
    $path = $parts['path'] ?? '';
    $pattern = $profile ? '~^/([A-Za-z0-9_.]{1,30})/?$~D' : '~^/(p|reel|tv)/([A-Za-z0-9_-]{1,100})/?$~D';
    if (!preg_match($pattern, $path, $matches)) {
        return false;
    }
    if ($profile && (in_array(strtolower($matches[1]), ['p', 'reel', 'reels', 'tv', 'explore', 'accounts', 'direct', 'stories', 'about'], true)
        || strpos($matches[1], '..') !== false || substr($matches[1], -1) === '.')) {
        return false;
    }
    return 'https://www.instagram.com/' . trim($path, '/') . '/';
}

function skn_instagram_image_path($name)
{
    if (!is_string($name) || !preg_match('/^instagram-[a-f0-9]{32}\.webp$/D', $name)) {
        return false;
    }
    return __DIR__ . '/../admin/home/instagram/' . $name;
}

function skn_instagram_query($con, $sql, $types = '', $values = [])
{
    $stmt = mysqli_prepare($con, $sql);
    if (!$stmt) {
        throw new RuntimeException('Instagram storage unavailable. Run the Instagram migration if this is a new installation.');
    }
    if ($types !== '') {
        mysqli_stmt_bind_param($stmt, $types, ...$values);
    }
    if (!mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        throw new RuntimeException('Unable to save Instagram changes. Please try again.');
    }
    return $stmt;
}

function skn_instagram_remove_image($con, $name)
{
    $path = skn_instagram_image_path($name);
    if (!$path || !is_file($path)) {
        return;
    }
    // Never remove a file still referenced by a saved post.
    $stmt = skn_instagram_query($con, 'SELECT id FROM instagram_posts WHERE cover_image = ? LIMIT 1', 's', [$name]);
    $referenced = mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0;
    mysqli_stmt_close($stmt);
    if (!$referenced && !@unlink($path)) {
        error_log('Instagram image cleanup failed: ' . basename($path));
    }
}
