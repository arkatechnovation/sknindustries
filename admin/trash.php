<?php
require_once __DIR__ . '/config/session-security.php';
skn_admin_require_session();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/trash.php';
if (!isset($_SESSION['ADMIN_LOGIN'])) {
    header('Location: login.php');
    exit;
}
if (empty($_SESSION['trash_csrf'])) {
    $_SESSION['trash_csrf'] = bin2hex(random_bytes(32));
}
$error = $_SESSION['trash_error'] ?? '';
$notice = $_SESSION['trash_notice'] ?? '';
unset($_SESSION['trash_error'], $_SESSION['trash_notice']);
$items = [];
try {
    skn_trash_init($con);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!hash_equals($_SESSION['trash_csrf'], (string) ($_POST['csrf'] ?? ''))) {
            throw new RuntimeException('Please refresh the page and try again.');
        }
        $action = (string) ($_POST['action'] ?? '');
        skn_trash_action($con, (int) ($_POST['id'] ?? 0), $action);
        $_SESSION['trash_notice'] = $action === 'restore' ? 'Item restored successfully.' : 'Item permanently deleted from Trash.';
        header('Location: trash');
        exit;
    }
    $result = skn_trash_query($con, 'SELECT id, source_table, record_id, label, deleted_at FROM admin_trash ORDER BY deleted_at DESC, id DESC');
    while ($row = mysqli_fetch_assoc($result)) {
        $items[] = $row;
    }
} catch (Throwable $e) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $_SESSION['trash_error'] = $e->getMessage();
        header('Location: trash');
        exit;
    }
    $error = $e->getMessage();
}
function skn_trash_escape($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
$types = skn_trash_types();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Trash | SKN Admin</title>
  <link href="assets/img/favicon.webp" rel="icon">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<?php include 'includes/header.php'; include 'includes/sidebar.php'; ?>
<main id="main" class="main">
  <div class="pagetitle"><h1>Trash</h1></div>
  <p>Deleted items stay here until you restore or permanently delete them. Restore a category before restoring its products.</p>
  <?php if ($notice): ?><div class="alert alert-success" role="status"><?= skn_trash_escape($notice) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= skn_trash_escape($error) ?></div><?php endif; ?>
  <section class="section"><div class="card"><div class="card-body">
    <h2 class="card-title">Deleted items (<?= count($items) ?>)</h2>
    <div class="table-responsive"><table class="table align-middle">
      <thead><tr><th>Type</th><th>Item</th><th>Original ID</th><th>Deleted at (server time)</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (!$items): ?><tr><td colspan="5" class="text-center text-muted py-4">Trash is empty.</td></tr><?php endif; ?>
      <?php foreach ($items as $item): ?>
        <tr>
          <td><?= skn_trash_escape($types[$item['source_table']][1] ?? $item['source_table']) ?></td>
          <td><?= skn_trash_escape($item['label']) ?></td>
          <td><?= (int) $item['record_id'] ?></td>
          <td><?= skn_trash_escape($item['deleted_at']) ?></td>
          <td>
            <form method="post" class="d-flex flex-wrap gap-2">
              <input type="hidden" name="csrf" value="<?= skn_trash_escape($_SESSION['trash_csrf']) ?>">
              <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
              <button class="btn btn-success btn-sm" name="action" value="restore">Restore</button>
              <button class="btn btn-outline-danger btn-sm" name="action" value="purge" onclick="return confirm('Permanently delete this item? You will no longer be able to restore it.');">Permanent Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div></div></section>
</main>
<?php include 'includes/footer.php'; ?>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
