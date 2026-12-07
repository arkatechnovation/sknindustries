<?php
// Store complete records so existing public queries need no changes.
function skn_trash_types()
{
    return [
        'product' => ['proid', 'Product', 'product_name'],
        'pro_categories' => ['catid', 'Category', 'cat_name'],
        'blog' => ['id', 'Blog', 'title'],
        'slider' => ['id', 'Slider', 'image'],
        'slider1' => ['id', 'Right slider', 'image'],
        'partner' => ['id', 'Partner', 'image'],
        'customer' => ['id', 'Customer', 'image'],
    ];
}

function skn_trash_query($con, $sql)
{
    $result = mysqli_query($con, $sql);
    if ($result === false) {
        throw new RuntimeException('Database operation failed. Please try again.');
    }
    return $result;
}

function skn_trash_init($con)
{
    skn_trash_query($con, "CREATE TABLE IF NOT EXISTS admin_trash (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        source_table VARCHAR(64) NOT NULL,
        record_id BIGINT UNSIGNED NOT NULL,
        label VARCHAR(255) NOT NULL,
        row_data LONGTEXT NOT NULL,
        deleted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX (deleted_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

function skn_trash_move($con, $table, $id)
{
    $types = skn_trash_types();
    if (!isset($types[$table]) || $id <= 0) {
        throw new RuntimeException('Invalid item.');
    }
    skn_trash_init($con);
    $key = $types[$table][0];
    if (!mysqli_begin_transaction($con)) {
        throw new RuntimeException('Could not start deletion.');
    }
    try {
        $result = skn_trash_query($con, "SELECT * FROM `$table` WHERE `$key` = " . (int) $id . ' FOR UPDATE');
        $row = mysqli_fetch_assoc($result);
        if (!$row) {
            throw new RuntimeException('Item was not found or is already in Trash.');
        }
        $json = json_encode($row, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $label = (string) ($row[$types[$table][2]] ?: $types[$table][1] . ' #' . $id);
        $label = mb_substr($label, 0, 255);
        $stmt = mysqli_prepare($con, 'INSERT INTO admin_trash (source_table, record_id, label, row_data) VALUES (?, ?, ?, ?)');
        if (!$stmt) {
            throw new RuntimeException('Could not save item in Trash.');
        }
        mysqli_stmt_bind_param($stmt, 'siss', $table, $id, $label, $json);
        $saved = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        if (!$saved) {
            throw new RuntimeException('Could not save item in Trash.');
        }
        skn_trash_query($con, "DELETE FROM `$table` WHERE `$key` = " . (int) $id);
        if (!mysqli_commit($con)) {
            throw new RuntimeException('Could not finish deletion.');
        }
    } catch (Throwable $e) {
        mysqli_rollback($con);
        throw $e;
    }
}

function skn_trash_action($con, $id, $action)
{
    if ($id <= 0 || !in_array($action, ['restore', 'purge'], true)) {
        throw new RuntimeException('Invalid Trash action.');
    }
    if (!mysqli_begin_transaction($con)) {
        throw new RuntimeException('Could not start Trash action.');
    }
    try {
        $result = skn_trash_query($con, 'SELECT * FROM admin_trash WHERE id = ' . (int) $id . ' FOR UPDATE');
        $item = mysqli_fetch_assoc($result);
        if (!$item) {
            throw new RuntimeException('Item is no longer in Trash.');
        }
        if ($action === 'restore') {
            $types = skn_trash_types();
            $table = $item['source_table'];
            if (!isset($types[$table])) {
                throw new RuntimeException('This item type cannot be restored.');
            }
            $row = json_decode($item['row_data'], true, 512, JSON_THROW_ON_ERROR);
            $columns = [];
            $values = [];
            $schema = skn_trash_query($con, "SHOW COLUMNS FROM `$table`");
            while ($column = mysqli_fetch_assoc($schema)) {
                $name = $column['Field'];
                if (array_key_exists($name, $row)) {
                    $columns[] = '`' . str_replace('`', '``', $name) . '`';
                    $values[] = $row[$name] === null ? 'NULL' : "'" . mysqli_real_escape_string($con, (string) $row[$name]) . "'";
                }
            }
            // Keep the original ID and refuse collisions instead of overwriting another record.
            if (!mysqli_query($con, "INSERT INTO `$table` (" . implode(',', $columns) . ') VALUES (' . implode(',', $values) . ')')) {
                throw new RuntimeException('Restore failed. The original ID or another unique value may already exist. The item remains in Trash.');
            }
        }
        skn_trash_query($con, 'DELETE FROM admin_trash WHERE id = ' . (int) $id);
        if (!mysqli_commit($con)) {
            throw new RuntimeException('Could not finish Trash action.');
        }
    } catch (Throwable $e) {
        mysqli_rollback($con);
        throw $e;
    }
}
