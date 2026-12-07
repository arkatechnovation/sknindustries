<?php
require_once __DIR__ . '/config/session-security.php';
skn_admin_require_session();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/../includes/instagram.php';
require_once __DIR__ . '/includes/image-upload.php';
ob_start();
if (empty($_SESSION['instagram_token'])) {
    $_SESSION['instagram_token'] = bin2hex(random_bytes(32));
}
$token = $_SESSION['instagram_token'];
$notice = $_SESSION['instagram_notice'] ?? '';
unset($_SESSION['instagram_notice']);
$error = '';
$storageReady = true;
$form = ['id' => 0, 'instagram_url' => '', 'caption' => '', 'status' => 'draft', 'display_order' => 0, 'is_video' => 0, 'cover_image' => ''];
$showForm = isset($_GET['add']) || isset($_GET['edit']);

function skn_instagram_input($key)
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        throw new InvalidArgumentException('Invalid form field. Please reload and try again.');
    }
    return trim($value);
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!is_string($_POST['token'] ?? null) || !hash_equals($token, $_POST['token'])) {
            http_response_code(403);
            throw new InvalidArgumentException('Your form expired. Reload this page and try again.');
        }
        $action = skn_instagram_input('action');
        $newImage = '';
        $oldImage = '';
        $inTransaction = false;
        try {
            if ($action === 'profile') {
                $raw = skn_instagram_input('profile_url');
                $profile = $raw === '' ? '' : skn_instagram_url($raw, true);
                if ($profile === false) {
                    throw new InvalidArgumentException('Enter a valid HTTPS Instagram profile URL, such as https://www.instagram.com/yourcompany/.');
                }
                $stmt = skn_instagram_query($con, 'UPDATE instagram_settings SET profile_url = ? WHERE id = 1', 's', [$profile]);
                mysqli_stmt_close($stmt);
            } elseif (in_array($action, ['save', 'delete', 'toggle', 'order'], true)) {
                $id = filter_var(skn_instagram_input('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
                if ($id === false || ($action !== 'save' && $id < 1)) {
                    throw new InvalidArgumentException('Invalid post.');
                }
                if ($action === 'save') {
                    $showForm = true;
                    $form = ['id' => $id, 'instagram_url' => skn_instagram_input('instagram_url'),
                        'caption' => skn_instagram_input('caption'), 'status' => skn_instagram_input('status'),
                        'display_order' => skn_instagram_input('display_order'), 'is_video' => isset($_POST['is_video']) ? 1 : 0, 'cover_image' => ''];
                    $url = skn_instagram_url($form['instagram_url']);
                    $order = filter_var($form['display_order'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 2147483647]]);
                    if (!$url || $order === false || !in_array($form['status'], ['published', 'draft'], true)
                        || preg_match('//u', $form['caption']) !== 1 || mb_strlen($form['caption'], 'UTF-8') > 2000) {
                        throw new InvalidArgumentException('Use a valid Instagram post/reel URL, a caption up to 2,000 characters, a valid status and a non-negative display order.');
                    }
                }
                if (!mysqli_begin_transaction($con)) {
                    throw new RuntimeException('Unable to start save. Please try again.');
                }
                $inTransaction = true;
                $existing = null;
                if ($id > 0) {
                    $stmt = skn_instagram_query($con, 'SELECT * FROM instagram_posts WHERE id = ? FOR UPDATE', 'i', [$id]);
                    $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
                    mysqli_stmt_close($stmt);
                    if (!$existing) {
                        throw new InvalidArgumentException('This post no longer exists.');
                    }
                    $form['cover_image'] = $existing['cover_image'];
                }
                if ($action === 'save') {
                    $upload = $_FILES['cover_image'] ?? [];
                    if (!is_array($upload) || (isset($upload['name']) && !is_string($upload['name']))) {
                        throw new InvalidArgumentException('Invalid cover image upload.');
                    }
                    if (($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                        if (!in_array(strtolower(pathinfo($upload['name'] ?? '', PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp'], true)) {
                            throw new InvalidArgumentException('Choose a JPG, JPEG, PNG or WEBP image.');
                        }
                        $newImage = skn_upload_optimized_image($upload, __DIR__ . '/home/instagram', 'instagram', 960, 82);
                        if (!$newImage) {
                            throw new InvalidArgumentException('Upload failed. Choose a valid JPG, PNG or WEBP up to 10 MB (maximum 8192 pixels per side and 16 megapixels). Check the server upload limit if necessary.');
                        }
                    }
                    $image = $newImage ?: ($existing['cover_image'] ?? '');
                    if (!$image || !is_file(skn_instagram_image_path($image) ?: '')) {
                        throw new InvalidArgumentException('A cover image is required. Please select an image.');
                    }
                    if ($existing) {
                        $stmt = skn_instagram_query($con, 'UPDATE instagram_posts SET instagram_url=?, cover_image=?, caption=?, status=?, display_order=?, is_video=? WHERE id=?',
                            'ssssiii', [$url, $image, $form['caption'], $form['status'], $order, $form['is_video'], $id]);
                        if ($newImage) {
                            $oldImage = $existing['cover_image'];
                        }
                    } else {
                        $stmt = skn_instagram_query($con, 'INSERT INTO instagram_posts (instagram_url, cover_image, caption, status, display_order, is_video) VALUES (?, ?, ?, ?, ?, ?)',
                            'ssssii', [$url, $image, $form['caption'], $form['status'], $order, $form['is_video']]);
                    }
                } elseif ($action === 'delete') {
                    $stmt = skn_instagram_query($con, 'DELETE FROM instagram_posts WHERE id=?', 'i', [$id]);
                    $oldImage = $existing['cover_image'];
                } elseif ($action === 'toggle') {
                    $status = $existing['status'] === 'published' ? 'draft' : 'published';
                    $stmt = skn_instagram_query($con, 'UPDATE instagram_posts SET status=? WHERE id=?', 'si', [$status, $id]);
                } else {
                    $order = filter_var(skn_instagram_input('display_order'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 2147483647]]);
                    if ($order === false) {
                        throw new InvalidArgumentException('Display order must be a non-negative whole number.');
                    }
                    $stmt = skn_instagram_query($con, 'UPDATE instagram_posts SET display_order=? WHERE id=?', 'ii', [$order, $id]);
                }
                mysqli_stmt_close($stmt);
                if (!mysqli_commit($con)) {
                    throw new RuntimeException('Unable to complete save. Please try again.');
                }
                $inTransaction = false;
            } else {
                throw new InvalidArgumentException('Unknown action.');
            }
        } catch (Throwable $e) {
            if ($inTransaction) {
                mysqli_rollback($con);
            }
            if ($newImage) {
                skn_instagram_remove_image($con, $newImage);
            }
            throw $e;
        }
        if ($oldImage) {
            // The save is committed before removing the previous file.
            try { skn_instagram_remove_image($con, $oldImage); } catch (Throwable $e) { error_log('Instagram cleanup unavailable.'); }
        }
        $_SESSION['instagram_notice'] = 'Changes saved successfully.';
        header('Location: instagram-posts.php');
        exit;
    }
    if (isset($_GET['edit'])) {
        $id = filter_var($_GET['edit'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) { throw new InvalidArgumentException('Invalid post.'); }
        $stmt = skn_instagram_query($con, 'SELECT * FROM instagram_posts WHERE id=?', 'i', [$id]);
        $record = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);
        if (!$record) { throw new InvalidArgumentException('This post no longer exists.'); }
        $form = $record;
    }
} catch (Throwable $e) {
    $error = $e instanceof InvalidArgumentException ? $e->getMessage() : 'Instagram storage is unavailable. Check that the Instagram migration has been applied.';
    if (!($e instanceof InvalidArgumentException)) { error_log('Instagram admin operation failed: ' . $e->getMessage()); }
}

$posts = [];
$counts = ['total' => 0, 'published' => 0, 'draft' => 0];
$profileUrl = '';
$page = max(1, (int) (is_scalar($_GET['page'] ?? 1) ? ($_GET['page'] ?? 1) : 1));
$pages = 1;
try {
    $stmt = skn_instagram_query($con, "SELECT COUNT(*) AS total, COALESCE(SUM(status='published'),0) AS published, COALESCE(SUM(status='draft'),0) AS draft FROM instagram_posts");
    $counts = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    $pages = max(1, (int) ceil($counts['total'] / 20));
    $page = min($page, $pages);
    $offset = ($page - 1) * 20;
    $stmt = skn_instagram_query($con, 'SELECT * FROM instagram_posts ORDER BY display_order, id DESC LIMIT 20 OFFSET ?', 'i', [$offset]);
    $posts = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    $stmt = skn_instagram_query($con, 'SELECT profile_url FROM instagram_settings WHERE id=1');
    $profileUrl = (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)))['profile_url'] ?? '';
    mysqli_stmt_close($stmt);
} catch (Throwable $e) {
    $storageReady = false;
    $error = 'Instagram storage is unavailable. Run php database/migrate-instagram.php on the server.';
}
function skn_instagram_token($token)
{
    echo '<input type="hidden" name="token" value="' . skn_instagram_escape($token) . '">';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Instagram Posts | SKN Admin</title>
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/instagram.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; include __DIR__ . '/includes/sidebar.php'; ?>
<main id="main" class="main">
  <div class="pagetitle d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div><h1>Instagram Posts</h1><p>Manage Instagram posts displayed on your website.</p></div>
    <a href="instagram-posts.php?add=1#post-form" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add New Post</a>
  </div>
  <?php if ($notice): ?><div class="alert alert-success" role="status"><?= skn_instagram_escape($notice) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= skn_instagram_escape($error) ?></div><?php endif; ?>
  <div class="row g-3 mb-4">
    <?php foreach (['total' => 'Total Posts', 'published' => 'Published Posts', 'draft' => 'Draft / Unpublished Posts'] as $key => $label): ?>
    <div class="col-md-4"><div class="card mb-0"><div class="card-body pt-3"><p class="text-muted mb-1"><?= $label ?></p><strong class="fs-2"><?= (int) $counts[$key] ?></strong></div></div></div>
    <?php endforeach; ?>
  </div>
  <?php if ($storageReady): ?>
  <div class="card"><div class="card-body pt-3">
    <h2 class="card-title pt-0">Instagram Profile</h2>
    <form method="post" class="row g-2 align-items-end">
      <?php skn_instagram_token($token); ?><input type="hidden" name="action" value="profile">
      <div class="col-md-9"><label for="profile-url" class="form-label">Company Instagram profile URL</label><input id="profile-url" type="url" name="profile_url" class="form-control" maxlength="255" placeholder="https://www.instagram.com/yourcompany/" value="<?= skn_instagram_escape($profileUrl) ?>"><div class="form-text">Used by the homepage View All Posts button. Leave blank to hide that button.</div></div>
      <div class="col-md-3"><button class="btn btn-outline-primary" type="submit">Save Profile</button></div>
    </form>
  </div></div>
  <?php if ($showForm): ?>
  <section id="post-form" class="card"><div class="card-body pt-3">
    <h2 class="card-title pt-0"><?= $form['id'] ? 'Edit Post' : 'Add New Post' ?></h2>
    <form method="post" enctype="multipart/form-data" id="instagram-post-form" class="row g-3">
      <?php skn_instagram_token($token); ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int) $form['id'] ?>">
      <div class="col-12"><label for="post-url" class="form-label">Instagram Post URL *</label><input type="url" id="post-url" name="instagram_url" class="form-control" required maxlength="255" placeholder="https://www.instagram.com/p/POST_ID/" value="<?= skn_instagram_escape($form['instagram_url']) ?>"><div class="form-text">HTTPS Instagram post, reel or TV URLs only. No content is fetched from Instagram.</div></div>
      <div class="col-md-6"><label for="cover-image" class="form-label">Cover Image <?= !$form['id'] ? '*' : '(optional replacement)' ?></label><input type="file" id="cover-image" name="cover_image" class="form-control" accept=".jpg,.jpeg,.png,.webp" <?= !$form['id'] ? 'required' : '' ?>><div class="form-text">JPG, JPEG, PNG or WEBP, up to 10 MB. Images are optimized to WebP.</div><p id="upload-error" class="text-danger" role="alert"></p>
        <?php $preview = skn_instagram_image_path($form['cover_image']); ?>
        <img id="cover-preview" class="instagram-preview" alt="Cover preview" <?= $preview && is_file($preview) ? 'src="home/instagram/' . skn_instagram_escape($form['cover_image']) . '"' : 'hidden' ?>>
      </div>
      <div class="col-md-6"><label for="caption" class="form-label">Post Caption (optional)</label><textarea id="caption" name="caption" class="form-control" rows="5" maxlength="2000"><?= skn_instagram_escape($form['caption']) ?></textarea></div>
      <div class="col-md-6"><label for="post-status" class="form-label">Display Status</label><select id="post-status" name="status" class="form-select"><option value="draft" <?= $form['status'] === 'draft' ? 'selected' : '' ?>>Draft / Unpublished</option><option value="published" <?= $form['status'] === 'published' ? 'selected' : '' ?>>Published</option></select></div>
      <div class="col-md-6"><label for="display-order" class="form-label">Display Order</label><input type="number" id="display-order" name="display_order" min="0" max="2147483647" required class="form-control" value="<?= skn_instagram_escape($form['display_order']) ?>"><div class="form-text">Lower numbers appear first. Equal numbers show newest posts first.</div></div>
      <div class="col-12 form-check ms-2"><input id="is-video" name="is_video" type="checkbox" class="form-check-input" value="1" <?= $form['is_video'] ? 'checked' : '' ?>><label for="is-video" class="form-check-label">Show a video/play indicator</label></div>
      <div class="col-12"><button type="submit" id="save-post" class="btn btn-primary">Save Post</button> <a class="btn btn-outline-secondary" href="instagram-posts.php">Cancel</a><span id="upload-status" class="ms-2" role="status"></span></div>
    </form>
  </div></section>
  <?php endif; ?>
  <section class="card"><div class="card-body pt-3">
    <h2 class="card-title pt-0">All Posts</h2>
    <?php if (!$posts): ?><div class="text-center py-5"><i class="bi bi-instagram fs-1" aria-hidden="true"></i><p class="mt-3">No Instagram posts yet. Add a cover image and post URL to start sharing your journey.</p><a href="instagram-posts.php?add=1#post-form" class="btn btn-primary">Add New Post</a></div>
    <?php else: ?>
    <div class="table-responsive"><table class="table align-middle instagram-table"><thead><tr><th scope="col">Cover Image</th><th scope="col">Instagram URL</th><th scope="col">Caption</th><th scope="col">Status</th><th scope="col">Display Order</th><th scope="col">Created Date</th><th scope="col">Actions</th></tr></thead><tbody>
      <?php foreach ($posts as $post): ?><tr>
        <td><?php $path = skn_instagram_image_path($post['cover_image']); if ($path && is_file($path)): ?><img src="home/instagram/<?= skn_instagram_escape($post['cover_image']) ?>" width="72" height="72" class="instagram-thumbnail" loading="lazy" alt="Post cover"><?php else: ?><span class="text-warning">Image missing — edit to replace</span><?php endif; ?></td>
        <td><?php if ($url = skn_instagram_url($post['instagram_url'])): ?><a href="<?= skn_instagram_escape($url) ?>" target="_blank" rel="noopener noreferrer"><?= skn_instagram_escape($url) ?></a><?php endif; ?></td>
        <td class="instagram-caption"><?= skn_instagram_escape($post['caption']) ?></td>
        <td><span class="badge <?= $post['status'] === 'published' ? 'bg-success' : 'bg-secondary' ?>"><?= $post['status'] === 'published' ? 'Published' : 'Draft' ?></span></td>
        <td><form method="post" class="d-flex gap-1"><?php skn_instagram_token($token); ?><input type="hidden" name="action" value="order"><input type="hidden" name="id" value="<?= (int) $post['id'] ?>"><input class="form-control form-control-sm instagram-order" aria-label="Display order for post <?= (int) $post['id'] ?>" name="display_order" type="number" min="0" max="2147483647" required value="<?= (int) $post['display_order'] ?>"><button class="btn btn-sm btn-outline-primary" type="submit">Save</button></form></td>
        <td class="text-nowrap"><?= skn_instagram_escape($post['created_at']) ?></td>
        <td><div class="d-flex flex-wrap gap-2"><a class="btn btn-sm btn-outline-primary" href="instagram-posts.php?edit=<?= (int) $post['id'] ?>#post-form">Edit</a>
          <form method="post"><?php skn_instagram_token($token); ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int) $post['id'] ?>"><button type="submit" class="btn btn-sm btn-outline-secondary"><?= $post['status'] === 'published' ? 'Unpublish' : 'Publish' ?></button></form>
          <form method="post" class="instagram-delete"><?php skn_instagram_token($token); ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $post['id'] ?>"><button type="submit" class="btn btn-sm btn-outline-danger">Delete</button></form>
        </div></td>
      </tr><?php endforeach; ?>
    </tbody></table></div>
    <?php if ($pages > 1): ?><nav aria-label="Instagram posts pages" class="d-flex gap-3 align-items-center"><?php if ($page > 1): ?><a class="btn btn-outline-primary btn-sm" href="?page=<?= $page - 1 ?>">Previous</a><?php endif; ?><span>Page <?= $page ?> of <?= $pages ?></span><?php if ($page < $pages): ?><a class="btn btn-outline-primary btn-sm" href="?page=<?= $page + 1 ?>">Next</a><?php endif; ?></nav><?php endif; ?>
    <?php endif; ?>
  </div></section>
  <?php endif; ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/instagram.js" defer></script>
</body></html>
