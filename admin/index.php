<?php
require_once __DIR__ . '/config/session-security.php';
skn_admin_require_session();
ob_start();

require_once __DIR__ . '/includes/image-upload.php';

if (empty($_SESSION['logo_order_token'])) {
    $_SESSION['logo_order_token'] = bin2hex(random_bytes(32));
}
if (isset($_POST['logo_order_update'])) {
    if (!isset($_SESSION['ADMIN_LOGIN'])) {
        header('Location: login.php');
        exit;
    }
    if (!hash_equals($_SESSION['logo_order_token'], (string) ($_POST['logo_order_token'] ?? ''))) {
        http_response_code(403);
        exit('Invalid request. Please reload and try again.');
    }
    $logoTable = $_POST['logo_order_update'];
    $logoId = filter_var($_POST['logo_id'] ?? null, FILTER_VALIDATE_INT);
    $logoOrder = filter_var($_POST['logo_order'] ?? null, FILTER_VALIDATE_INT);
    if (!in_array($logoTable, ['partner', 'customer'], true) || !$logoId || $logoId < 1 || !$logoOrder || $logoOrder < 1) {
        http_response_code(400);
        exit('Please enter a valid order number.');
    }
    include 'config/db.php';
    mysqli_begin_transaction($con);
    $logoRows = mysqli_query($con, "SELECT id FROM `$logoTable` ORDER BY CASE WHEN sort_order > 0 THEN 0 ELSE 1 END, sort_order ASC, id ASC FOR UPDATE");
    $logoIds = [];
    while ($logoRow = mysqli_fetch_assoc($logoRows)) {
        $logoIds[] = (int) $logoRow['id'];
    }
    $oldPosition = array_search($logoId, $logoIds, true);
    if ($oldPosition === false) {
        mysqli_rollback($con);
        http_response_code(404);
        exit('Logo no longer exists. Please reload.');
    }
    array_splice($logoIds, $oldPosition, 1);
    array_splice($logoIds, min($logoOrder - 1, count($logoIds)), 0, [$logoId]);
    $orderUpdate = mysqli_prepare($con, "UPDATE `$logoTable` SET sort_order = ? WHERE id = ?");
    foreach ($logoIds as $position => $orderedId) {
        $savedOrder = $position + 1;
        mysqli_stmt_bind_param($orderUpdate, 'ii', $savedOrder, $orderedId);
        if (!mysqli_stmt_execute($orderUpdate)) {
            mysqli_rollback($con);
            http_response_code(500);
            exit('Unable to save logo order.');
        }
    }
    if (!mysqli_commit($con)) {
        http_response_code(500);
        exit('Unable to save logo order.');
    }
    mysqli_stmt_close($orderUpdate);
    header('Location: index#' . $logoTable . '-logos');
    exit;
}

function skn_ensure_slider_mobile_column($con)
{
    $columnCheck = mysqli_query($con, "SHOW COLUMNS FROM slider LIKE 'image_mobile'");
    if ($columnCheck && mysqli_num_rows($columnCheck) === 0) {
        mysqli_query($con, "ALTER TABLE slider ADD COLUMN image_mobile VARCHAR(255) DEFAULT '' AFTER image");
    }

    $dateCheck = mysqli_query($con, "SHOW COLUMNS FROM slider LIKE 'date'");
    if ($dateCheck && mysqli_num_rows($dateCheck) === 0) {
        mysqli_query($con, "ALTER TABLE slider ADD COLUMN date VARCHAR(100) DEFAULT ''");
    }

    $orderCheck = mysqli_query($con, "SHOW COLUMNS FROM slider LIKE 'sort_order'");
    if ($orderCheck && mysqli_num_rows($orderCheck) === 0) {
        mysqli_query($con, "ALTER TABLE slider ADD COLUMN sort_order INT DEFAULT 0");
    }
}

function skn_upload_home_file($field, $location)
{
    return skn_upload_optimized_image($_FILES[$field] ?? [], $location, $field, 1920, 82);
}

if (isset($_POST['slider_insert'])) {
    $timestamp = time(); // Get current Unix timestamp
    $date = date('d-M-Y', $timestamp);
    $location = "home/";

    include 'config/db.php';
    skn_ensure_slider_mobile_column($con);

    $e1 = skn_upload_home_file('image', $location);
    $mobileImage = skn_upload_home_file('image_mobile', $location);

    if ($e1 === false || $e1 === '') {
        echo "<script>alert('Desktop banner is required'); window.location.href='index'; </script>";
        exit;
    }

    if ($mobileImage === false) {
        echo "<script>alert('Error moving mobile uploaded file'); window.location.href='index'; </script>";
        exit;
    }

    $sortOrder = 1;
    $orderResult = mysqli_query($con, "SELECT COALESCE(MAX(sort_order), 0) + 1 AS next_order FROM slider");
    if ($orderResult && $orderRow = mysqli_fetch_assoc($orderResult)) {
        $sortOrder = max(1, (int) $orderRow['next_order']);
    }

    // Use prepared statement to prevent SQL injection
    $ins = mysqli_prepare($con, "INSERT INTO slider (image, image_mobile, date, sort_order) VALUES (?, ?, ?, ?)");

    // Bind parameters to the statement
    mysqli_stmt_bind_param($ins, "sssi", $e1, $mobileImage, $date, $sortOrder);

    if (mysqli_stmt_execute($ins)) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                var smsPopup = document.createElement('div');
                smsPopup.innerText = 'Data inserted successfully';
                smsPopup.style.position = 'fixed';
                smsPopup.style.bottom = '10px';
                smsPopup.style.right = '10px';
                smsPopup.style.backgroundColor = '#4caf50';
                smsPopup.style.color = '#fff';
                smsPopup.style.padding = '10px';
                smsPopup.style.borderRadius = '5px';
                smsPopup.style.boxShadow = '0 0 10px rgba(0, 0, 0, 0.1)';
                document.body.appendChild(smsPopup);
                setTimeout(function() {
                    smsPopup.remove();
                    window.location.href = 'index';
                }, 1000);
            });
            </script>";
    } else {
        echo "<script>alert('Error executing SQL query'); window.location.href='index'; </script>";
        exit;
    }

    // Close the statement and connection
    mysqli_stmt_close($ins);
    mysqli_close($con);
}

if (isset($_POST['slider_order_update'])) {
    include 'config/db.php';
    skn_ensure_slider_mobile_column($con);

    $orders = $_POST['slider_order'] ?? [];
    $upd = mysqli_prepare($con, "UPDATE slider SET sort_order = ? WHERE id = ?");

    if ($upd) {
        foreach ($orders as $sliderId => $sortOrder) {
            $sliderId = (int) $sliderId;
            $sortOrder = max(1, (int) $sortOrder);

            if ($sliderId > 0) {
                mysqli_stmt_bind_param($upd, "ii", $sortOrder, $sliderId);
                mysqli_stmt_execute($upd);
            }
        }

        mysqli_stmt_close($upd);
    }

    echo "<script>alert('Banner order updated successfully'); window.location.href='index';</script>";
    exit;
}

if (isset($_POST['slider_update'])) {
    $slider_id = $_POST['id'];
    $existingImage = $_POST['existing_image'] ?? '';
    $existingMobileImage = $_POST['existing_image_mobile'] ?? '';
    $timestamp = time(); // Get current Unix timestamp
    $date = date('d-M-Y', $timestamp);
    $location = "home/";

    include 'config/db.php';
    skn_ensure_slider_mobile_column($con);

    $uploadedImage = skn_upload_home_file('image', $location);
    $uploadedMobileImage = skn_upload_home_file('image_mobile', $location);

    if ($uploadedImage === false || $uploadedMobileImage === false) {
        echo "<script>alert('Error moving uploaded file'); window.location.href='index'; </script>";
        exit;
    }

    $e1 = $uploadedImage !== '' ? $uploadedImage : $existingImage;
    $mobileImage = $uploadedMobileImage !== '' ? $uploadedMobileImage : $existingMobileImage;

    // Use prepared statement to prevent SQL injection
    $upd = mysqli_prepare($con, "UPDATE slider SET image = ?, image_mobile = ?, date = ? WHERE id = ?");

    // Bind parameters to the statement
    mysqli_stmt_bind_param($upd, "sssi", $e1, $mobileImage, $date, $slider_id);

    if (mysqli_stmt_execute($upd)) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                var smsPopup = document.createElement('div');
                smsPopup.innerText = 'Data Updated successfully';
                smsPopup.style.position = 'fixed';
                smsPopup.style.bottom = '10px';
                smsPopup.style.right = '10px';
                smsPopup.style.backgroundColor = '#4caf50';
                smsPopup.style.color = '#fff';
                smsPopup.style.padding = '10px';
                smsPopup.style.borderRadius = '5px';
                smsPopup.style.boxShadow = '0 0 10px rgba(0, 0, 0, 0.1)';
                document.body.appendChild(smsPopup);
                setTimeout(function() {
                    smsPopup.remove();
                    window.location.href = 'index';
                }, 1000);
            });
            </script>";
    } else {
        echo "<script>alert('Error executing SQL query'); window.location.href='index'; </script>";
        exit;
    }

    // Close the statement and connection
    mysqli_stmt_close($upd);
    mysqli_close($con);
}
if (isset($_POST['slider1_insert'])) {
    $timestamp = time(); // Get current Unix timestamp
    $date = date('d-M-Y', $timestamp);
    $location = "home/";

    include 'config/db.php';
    $e1 = skn_upload_home_file('image', $location);

    if ($e1 === false || $e1 === '') {
        echo "<script>alert('Error moving uploaded file'); window.location.href='index'; </script>";
        exit;
    }

    // Use prepared statement to prevent SQL injection
    $ins = mysqli_prepare($con, "INSERT INTO slider1 (image, date) VALUES (?, ?)");

    // Bind parameters to the statement
    mysqli_stmt_bind_param($ins, "ss", $e1, $date);

    if (mysqli_stmt_execute($ins)) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                var smsPopup = document.createElement('div');
                smsPopup.innerText = 'Data inserted successfully';
                smsPopup.style.position = 'fixed';
                smsPopup.style.bottom = '10px';
                smsPopup.style.right = '10px';
                smsPopup.style.backgroundColor = '#4caf50';
                smsPopup.style.color = '#fff';
                smsPopup.style.padding = '10px';
                smsPopup.style.borderRadius = '5px';
                smsPopup.style.boxShadow = '0 0 10px rgba(0, 0, 0, 0.1)';
                document.body.appendChild(smsPopup);
                setTimeout(function() {
                    smsPopup.remove();
                    window.location.href = 'index';
                }, 1000);
            });
            </script>";
    } else {
        echo "<script>alert('Error executing SQL query'); window.location.href='index'; </script>";
        exit;
    }

    // Close the statement and connection
    mysqli_stmt_close($ins);
    mysqli_close($con);
}
if (isset($_POST['partner_insert'])) {
    $timestamp = time(); // Get current Unix timestamp
    $date = date('d-M-Y', $timestamp);
    $location = "home/";

    include 'config/db.php';
    $e1 = skn_upload_home_file('image', $location);

    if ($e1 === false || $e1 === '') {
        echo "<script>alert('Error moving uploaded file'); window.location.href='index'; </script>";
        exit;
    }

    // Use prepared statement to prevent SQL injection
    $ins = mysqli_prepare($con, "INSERT INTO partner (image, date) VALUES (?, ?)");

    // Bind parameters to the statement
    mysqli_stmt_bind_param($ins, "ss", $e1, $date);

    if (mysqli_stmt_execute($ins)) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                var smsPopup = document.createElement('div');
                smsPopup.innerText = 'Data inserted successfully';
                smsPopup.style.position = 'fixed';
                smsPopup.style.bottom = '10px';
                smsPopup.style.right = '10px';
                smsPopup.style.backgroundColor = '#4caf50';
                smsPopup.style.color = '#fff';
                smsPopup.style.padding = '10px';
                smsPopup.style.borderRadius = '5px';
                smsPopup.style.boxShadow = '0 0 10px rgba(0, 0, 0, 0.1)';
                document.body.appendChild(smsPopup);
                setTimeout(function() {
                    smsPopup.remove();
                    window.location.href = 'index';
                }, 1000);
            });
            </script>";
    } else {
        echo "<script>alert('Error executing SQL query'); window.location.href='index'; </script>";
        exit;
    }

    // Close the statement and connection
    mysqli_stmt_close($ins);
    mysqli_close($con);
}
if (isset($_POST['partner_update'])) {
    $slider_id = $_POST['id'];
    $timestamp = time(); // Get current Unix timestamp
    $date = date('d-M-Y', $timestamp);
    $location = "home/";

    include 'config/db.php';
    $e1 = skn_upload_home_file('image', $location);

    if ($e1 === false || $e1 === '') {
        echo "<script>alert('Error moving uploaded file'); window.location.href='index'; </script>";
        exit;
    }

    // Use prepared statement to prevent SQL injection
    $upd = mysqli_prepare($con, "UPDATE partner SET image = ?, date = ? WHERE id = ?");

    // Bind parameters to the statement
    mysqli_stmt_bind_param($upd, "ssi", $e1, $date, $slider_id);

    if (mysqli_stmt_execute($upd)) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                var smsPopup = document.createElement('div');
                smsPopup.innerText = 'Data Updated successfully';
                smsPopup.style.position = 'fixed';
                smsPopup.style.bottom = '10px';
                smsPopup.style.right = '10px';
                smsPopup.style.backgroundColor = '#4caf50';
                smsPopup.style.color = '#fff';
                smsPopup.style.padding = '10px';
                smsPopup.style.borderRadius = '5px';
                smsPopup.style.boxShadow = '0 0 10px rgba(0, 0, 0, 0.1)';
                document.body.appendChild(smsPopup);
                setTimeout(function() {
                    smsPopup.remove();
                    window.location.href = 'index';
                }, 1000);
            });
            </script>";
    } else {
        echo "<script>alert('Error executing SQL query'); window.location.href='index'; </script>";
        exit;
    }

    // Close the statement and connection
    mysqli_stmt_close($upd);
    mysqli_close($con);
}
if (isset($_POST['slider1_update'])) {
    $slider_id = $_POST['id'];
    $timestamp = time(); // Get current Unix timestamp
    $date = date('d-M-Y', $timestamp);
    $location = "home/";

    include 'config/db.php';
    $e1 = skn_upload_home_file('image', $location);

    if ($e1 === false || $e1 === '') {
        echo "<script>alert('Error moving uploaded file'); window.location.href='index'; </script>";
        exit;
    }

    // Use prepared statement to prevent SQL injection
    $upd = mysqli_prepare($con, "UPDATE slider1 SET image = ?, date = ? WHERE id = ?");

    // Bind parameters to the statement
    mysqli_stmt_bind_param($upd, "ssi", $e1, $date, $slider_id);

    if (mysqli_stmt_execute($upd)) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                var smsPopup = document.createElement('div');
                smsPopup.innerText = 'Data Updated successfully';
                smsPopup.style.position = 'fixed';
                smsPopup.style.bottom = '10px';
                smsPopup.style.right = '10px';
                smsPopup.style.backgroundColor = '#4caf50';
                smsPopup.style.color = '#fff';
                smsPopup.style.padding = '10px';
                smsPopup.style.borderRadius = '5px';
                smsPopup.style.boxShadow = '0 0 10px rgba(0, 0, 0, 0.1)';
                document.body.appendChild(smsPopup);
                setTimeout(function() {
                    smsPopup.remove();
                    window.location.href = 'index';
                }, 1000);
            });
            </script>";
    } else {
        echo "<script>alert('Error executing SQL query'); window.location.href='index'; </script>";
        exit;
    }

    // Close the statement and connection
    mysqli_stmt_close($upd);
    mysqli_close($con);
}
if (isset($_POST['customer_insert'])) {
    $timestamp = time(); // Get current Unix timestamp
    $date = date('d-M-Y', $timestamp);
    $location = "home/";

    include 'config/db.php';
    $e1 = skn_upload_home_file('image', $location);

    if ($e1 === false || $e1 === '') {
        echo "<script>alert('Error moving uploaded file'); window.location.href='index'; </script>";
        exit;
    }

    // Use prepared statement to prevent SQL injection
    $ins = mysqli_prepare($con, "INSERT INTO customer (image, date) VALUES (?, ?)");

    // Bind parameters to the statement
    mysqli_stmt_bind_param($ins, "ss", $e1, $date);

    if (mysqli_stmt_execute($ins)) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                var smsPopup = document.createElement('div');
                smsPopup.innerText = 'Data inserted successfully';
                smsPopup.style.position = 'fixed';
                smsPopup.style.bottom = '10px';
                smsPopup.style.right = '10px';
                smsPopup.style.backgroundColor = '#4caf50';
                smsPopup.style.color = '#fff';
                smsPopup.style.padding = '10px';
                smsPopup.style.borderRadius = '5px';
                smsPopup.style.boxShadow = '0 0 10px rgba(0, 0, 0, 0.1)';
                document.body.appendChild(smsPopup);
                setTimeout(function() {
                    smsPopup.remove();
                    window.location.href = 'index';
                }, 1000);
            });
            </script>";
    } else {
        echo "<script>alert('Error executing SQL query'); window.location.href='index'; </script>";
        exit;
    }

    // Close the statement and connection
    mysqli_stmt_close($ins);
    mysqli_close($con);
}
if (isset($_POST['customer_update'])) {
    $slider_id = $_POST['id'];
    $timestamp = time(); // Get current Unix timestamp
    $date = date('d-M-Y', $timestamp);
    $location = "home/";

    include 'config/db.php';
    $e1 = skn_upload_home_file('image', $location);

    if ($e1 === false || $e1 === '') {
        echo "<script>alert('Error moving uploaded file'); window.location.href='index'; </script>";
        exit;
    }

    // Use prepared statement to prevent SQL injection
    $upd = mysqli_prepare($con, "UPDATE customer SET image = ?, date = ? WHERE id = ?");

    // Bind parameters to the statement
    mysqli_stmt_bind_param($upd, "ssi", $e1, $date, $slider_id);

    if (mysqli_stmt_execute($upd)) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                var smsPopup = document.createElement('div');
                smsPopup.innerText = 'Data Updated successfully';
                smsPopup.style.position = 'fixed';
                smsPopup.style.bottom = '10px';
                smsPopup.style.right = '10px';
                smsPopup.style.backgroundColor = '#4caf50';
                smsPopup.style.color = '#fff';
                smsPopup.style.padding = '10px';
                smsPopup.style.borderRadius = '5px';
                smsPopup.style.boxShadow = '0 0 10px rgba(0, 0, 0, 0.1)';
                document.body.appendChild(smsPopup);
                setTimeout(function() {
                    smsPopup.remove();
                    window.location.href = 'index';
                }, 1000);
            });
            </script>";
    } else {
        echo "<script>alert('Error executing SQL query'); window.location.href='index'; </script>";
        exit;
    }

    // Close the statement and connection
    mysqli_stmt_close($upd);
    mysqli_close($con);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Home Details</title>
    <meta content="" name="description">
    <meta content="" name="keywords">
    <!-- Favicons -->
    <link href="assets/img/favicon.webp" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i"
        rel="stylesheet">
    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
    <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
    <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- =======================================================
  * Template Name: NiceAdmin
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Apr 20 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

    <!-- Header -->
    <?php include 'includes/header.php'; ?>
    <?php skn_ensure_slider_mobile_column($con); ?>
    <!-- /Header -->
    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>
    <!-- /Sidebar -->

    <main id="main" class="main">

        <div class="pagetitle">
            <h1>Home Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item">Details</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->
        <section class="section">
            <div class="row">
                <!-- slider start -->
                <div class="col-lg-12">

                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><button class="btn  table-button" data-bs-toggle="modal"
                                    data-bs-target="#add_slider" style="background-color: #2a3695; color:white;">
                                    <img src="assets/img/add-user.png" alt="Profile" class="add-image"> Add Slider
                                </button>
                                <button type="submit" form="sliderOrderForm" name="slider_order_update" class="btn ms-2"
                                    style="background-color: #198754; color:white;">
                                    <i class="bi bi-sort-numeric-down"></i> Save Order
                                </button>
                            </h5>
                            <!-- ---modal start--- -->
                            <div class="modal fade" id="add_slider" tabindex="-1" aria-labelledby="exampleModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog modal-md">
                                    <div class="modal-content">
                                        <!-- Modal Header -->
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Slider Form </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <!-- Modal Body - Your form goes here -->
                                        <div class="modal-body">
                                            <form action="" method="post" enctype="multipart/form-data">
                                                <!-- Your form fields go here -->
                                                <div class="container-fluid">
                                                    <div class="row">
                                                        <div class="mb-3 col-md-12">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label">Upload Desktop Banner</label>
                                                            <input type="file" name="image" class="form-control" id=""
                                                                required>
                                                        </div>
                                                        <div class="mb-3 col-md-12">
                                                            <label class="form-label">Upload Mobile Banner</label>
                                                            <input type="file" name="image_mobile" class="form-control">
                                                            <small class="text-muted">Optional. If blank, desktop banner will show on mobile.</small>
                                                        </div>

                                                    </div>
                                                </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" name="slider_insert" class="btn"
                                                style="background-color: #2a3695; color:white;">SUBMIT
                                                NOW</button>
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>

                                        </div>
                                        <!-- ... More form fields ... -->
                                        </form>
                                    </div>
                                    <!-- Modal Footer -->
                                </div>
                            </div>
                            <!-- Modal end -->

                            <div class="table-responsive">
                                <form id="sliderOrderForm" method="post"></form>
                                <table class="table table-striped table-hover datatable">
                                    <thead>
                                        <tr>

                                            <th>Order</th>
                                            <th>Desktop Image</th>
                                            <th>Mobile Image</th>
                                            <th>Start Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 1;
                                        $sel = "SELECT * FROM slider ORDER BY CASE WHEN sort_order > 0 THEN 0 ELSE 1 END, sort_order ASC, id DESC";
                                        $r = mysqli_query($con, $sel);
                                        $id_sr = 1;
                                        while ($k = mysqli_fetch_array($r, MYSQLI_BOTH)) {
                                            $cat_id = $k['1'];
                                            $displayOrder = !empty($k['sort_order']) ? (int) $k['sort_order'] : $id_sr;

                                            ?>
                                            <tr>
                                                <td style="width: 100px;">
                                                    <input type="number" form="sliderOrderForm"
                                                        name="slider_order[<?php echo (int) $k['id']; ?>]"
                                                        value="<?php echo $displayOrder; ?>" min="1"
                                                        class="form-control form-control-sm" style="max-width: 82px;">
                                                </td>
                                                <td>

                                                    <img src="home/<?php echo $k['image']; ?>" alt="1">

                                                </td>
                                                <td>
                                                    <?php if (!empty($k['image_mobile'])) { ?>
                                                        <img src="home/<?php echo $k['image_mobile']; ?>" alt="Mobile banner">
                                                    <?php } else { ?>
                                                        <span class="badge bg-secondary">Desktop fallback</span>
                                                    <?php } ?>
                                                </td>
                                                <td><?php echo $k['date']; ?></td>
                                                <td class="action-icons">
                                                    <i class="bi bi-trash3" title="Delete slider"
                                                        data-id='<?php echo $k['id']; ?>' id="click_sliderdelete"></i>
                                                    <i class="bi bi-pencil-square" title="Edit Slider"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#slidermodal_update<?php echo $k['id'] ?>"></i>
                                                </td>
                                                <!-- ---modal start--- -->
                                                <div class="modal fade" id="slidermodal_update<?php echo $k['id'] ?>"
                                                    tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-md">
                                                        <div class="modal-content">
                                                            <!-- Modal Header -->
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">Slider Update
                                                                    Form </h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <!-- Modal Body - Your form goes here -->
                                                            <div class="modal-body">
                                                                <form action="" method="post" enctype="multipart/form-data">
                                                                    <!-- Your form fields go here -->
                                                                    <div class="container-fluid">
                                                                        <div class="row">

                                                                            <input type="hidden" name="id"
                                                                                class="form-control" id=""
                                                                                value="<?php echo $k['0'] ?>">
                                                                            <input type="hidden" name="existing_image"
                                                                                value="<?php echo htmlspecialchars($k['image']) ?>">
                                                                            <input type="hidden" name="existing_image_mobile"
                                                                                value="<?php echo htmlspecialchars($k['image_mobile'] ?? '') ?>">
                                                                            <div class="mb-3 col-md-12">
                                                                                <label for="exampleFormControlInput1"
                                                                                    class="form-label">Upload
                                                                                    Desktop Banner</label><img
                                                                                    src="home/<?php echo $k['image'] ?>"
                                                                                    style="height: 30px; width: auto; padding: 5px;"
                                                                                    alt="Current Image">
                                                                                <input type="file" name="image"
                                                                                    class="form-control" id=""
                                                                                    value="<?php echo $k['image'] ?>">
                                                                            </div>
                                                                            <div class="mb-3 col-md-12">
                                                                                <label class="form-label">Upload Mobile Banner</label>
                                                                                <?php if (!empty($k['image_mobile'])) { ?>
                                                                                    <img src="home/<?php echo $k['image_mobile'] ?>"
                                                                                        style="height: 30px; width: auto; padding: 5px;"
                                                                                        alt="Current Mobile Image">
                                                                                <?php } ?>
                                                                                <input type="file" name="image_mobile"
                                                                                    class="form-control">
                                                                                <small class="text-muted">Leave blank to keep existing mobile banner.</small>
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="submit" name="slider_update" class="btn"
                                                                    style="background-color: #2a3695; color:white;">SUBMIT
                                                                    NOW</button>
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Close</button>
                                                            </div>
                                                            <!-- ... More form fields ... -->
                                                            </form>
                                                        </div>
                                                        <!-- Modal Footer -->
                                                    </div>
                                                </div>
                                                <!-- Modal end -->
                                            </tr>
                                        <?php $id_sr++;
                                        } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- slider end -->
                <div class="col-lg-6">
<div class="card">
    <div class="card-body">
        <h5 class="card-title"><button class="btn  table-button" data-bs-toggle="modal"
                data-bs-target="#add_partner" style="background-color: #2a3695; color:#fff;">
                <img src="assets/img/add-user.png" alt="Profile" class="add-image">Add Partners Logo
            </button></h5>
        <!-- ---modal start--- -->
        <div class="modal fade" id="add_partner" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel"> Partners Logo Form
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <!-- Modal Body - Your form goes here -->
                    <div class="modal-body">
                        <form action="" method="post" enctype="multipart/form-data">
                            <!-- Your form fields go here -->
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="mb-3 col-md-12">
                                        <label for="exampleFormControlInput1"
                                            class="form-label">Upload Image</label>
                                        <input type="file" name="image" class="form-control" id=""
                                            multiple>
                                    </div>

                                </div>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="partner_insert" class="btn"
                            style="background-color: #2a3695; color:#fff;">SUBMIT
                            NOW</button>
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Close</button>
                    </div>
                    <!-- ... More form fields ... -->
                    </form>
                </div>
                <!-- Modal Footer -->
            </div>
        </div>
        <!-- Modal end -->

        <p class="text-muted" id="partner-logos">Set an order number and click Save. Lower numbers appear first on the website.</p>
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable" data-logo-order>
                <thead>
                    <tr>

                        <th data-sortable="false">Order</th>
                        <th>Image</th>
                        <th>Start Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $sel = "SELECT * FROM partner ORDER BY CASE WHEN sort_order > 0 THEN 0 ELSE 1 END, sort_order ASC, id ASC";
                    $r = mysqli_query($con, $sel);
                    $id_sr = 1;
                    while ($k = mysqli_fetch_array($r, MYSQLI_BOTH)) {
                        $cat_id = $k['1'];
                        $displayOrder = $id_sr++;

                        ?>
                        <tr>
                            <td>
                                <form method="post" class="d-flex gap-1">
                                    <input type="hidden" name="logo_order_update" value="partner">
                                    <input type="hidden" name="logo_id" value="<?= (int) $k['id'] ?>">
                                    <input type="hidden" name="logo_order_token" value="<?= htmlspecialchars($_SESSION['logo_order_token']) ?>">
                                    <input type="number" name="logo_order" value="<?= $displayOrder ?>" min="1" max="2147483647" required placeholder="Order" aria-label="Logo order" class="form-control form-control-sm" style="width: 80px;">
                                    <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                </form>
                            </td>
                            <td>

                                <img src="home/<?php echo $k['image']; ?>" alt="1">

                            </td>
                            <td><?php echo $k['date']; ?></td>
                            <td class="action-icons">
                                <i class="bi bi-trash3" title="Delete partners"
                                    data-id='<?php echo $k['id']; ?>' id="click_partnerdelete"></i>
                                <i class="bi bi-pencil-square" title="Edit Partner"
                                    data-bs-toggle="modal"
                                    data-bs-target="#partnermodal_update<?php echo $k['id'] ?>"></i>
                            </td>
                            <!-- ---modal start--- -->
                            <div class="modal fade" id="partnermodal_update<?php echo $k['id'] ?>"
                                tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-md">
                                    <div class="modal-content">
                                        <!-- Modal Header -->
                                        <div class="modal-header">
    <h5 class="modal-title" id="exampleModalLabel">Partners Logo Update Form </h5>
                                            <button type="button" class="btn-close"
                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <!-- Modal Body - Your form goes here -->
                                        <div class="modal-body">
                                            <form action="" method="post" enctype="multipart/form-data">
                                                <!-- Your form fields go here -->
                                                <div class="container-fluid">
                                                    <div class="row">
                                                        <input type="hidden" name="id"
                                                            class="form-control" id=""
                                                            value="<?php echo $k['0'] ?>">
                                                        <div class="mb-3 col-md-12">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label">Upload
                                                                Image</label><img
                                                                src="home/<?php echo $k['image'] ?>"
                                                                style="height: 30px; width: auto; padding: 5px;"
                                                                alt="Current Image">
                                                            <input type="file" name="image"
                                                                class="form-control" id=""
                                                                alue="<?php echo $k['image'] ?>">
                                                        </div>

                                                    </div>
                                                </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" name="partner_update" class="btn"
                                                style="background-color: #2a3695; color:#fff;">SUBMIT
                                                NOW</button>
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                        </div>
                                        <!-- ... More form fields ... -->
                                        </form>
                                    </div>
                                    <!-- Modal Footer -->
                                </div>
                            </div>
                            <!-- Modal end -->
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
<!--partner section end -->
<div class="col-lg-6">
<div class="card">
    <div class="card-body">
        <h5 class="card-title"><button class="btn  table-button" data-bs-toggle="modal"
                data-bs-target="#add_customer" style="background-color: #2a3695; color:#fff;">
        <img src="assets/img/add-user.png" alt="Profile" class="add-image">Add Customers
            </button>
            </h5>
        <!-- ---modal start--- -->
        <div class="modal fade" id="add_customer" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Customers Form
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <!-- Modal Body - Your form goes here -->
                    <div class="modal-body">
                        <form action="" method="post" enctype="multipart/form-data">
                            <!-- Your form fields go here -->
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="mb-3 col-md-12">
                                        <label for="exampleFormControlInput1"
                                            class="form-label">Upload Image</label>
                                        <input type="file" name="image" class="form-control" id=""
                                            multiple>
                                    </div>

                                </div>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="customer_insert" class="btn"
                            style="background-color: #2a3695; color:#fff;">SUBMIT
                            NOW</button>
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Close</button>

                    </div>
                    <!-- ... More form fields ... -->
                    </form>
                </div>
                <!-- Modal Footer -->
            </div>
        </div>
        <!-- Modal end -->

        <p class="text-muted" id="customer-logos">Set an order number and click Save. Lower numbers appear first on the website.</p>
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable" data-logo-order>
                <thead>
                    <tr>

                        <th data-sortable="false">Order</th>
                        <th>Image</th>
                        <th>Start Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $sel = "SELECT * FROM customer ORDER BY CASE WHEN sort_order > 0 THEN 0 ELSE 1 END, sort_order ASC, id ASC";
                    $r = mysqli_query($con, $sel);
                    $id_sr = 1;
                    while ($k = mysqli_fetch_array($r, MYSQLI_BOTH)) {
                        $cat_id = $k['1'];
                        $displayOrder = $id_sr++;

                        ?>
                        <tr>
                            <td>
                                <form method="post" class="d-flex gap-1">
                                    <input type="hidden" name="logo_order_update" value="customer">
                                    <input type="hidden" name="logo_id" value="<?= (int) $k['id'] ?>">
                                    <input type="hidden" name="logo_order_token" value="<?= htmlspecialchars($_SESSION['logo_order_token']) ?>">
                                    <input type="number" name="logo_order" value="<?= $displayOrder ?>" min="1" max="2147483647" required placeholder="Order" aria-label="Logo order" class="form-control form-control-sm" style="width: 80px;">
                                    <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                </form>
                            </td>
                            <td>

                                <img src="home/<?php echo $k['image']; ?>" alt="1">

                            </td>
                            <td><?php echo $k['date']; ?></td>
                            <td class="action-icons">
                                <i class="bi bi-trash3" title="Delete Customer"
                                    data-id='<?php echo $k['id']; ?>' id="click_customerdelete"></i>
                                <i class="bi bi-pencil-square" title="Edit Customer"
                                    data-bs-toggle="modal"
                                    data-bs-target="#customermodal_update<?php echo $k['id'] ?>"></i>
                            </td>
                            <!-- ---modal start--- -->
                            <div class="modal fade" id="customermodal_update<?php echo $k['id'] ?>"
                                tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-md">
                                    <div class="modal-content">
                                        <!-- Modal Header -->
                                        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Customers Update Form</h5>
                                            <button type="button" class="btn-close"
                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <!-- Modal Body - Your form goes here -->
                                        <div class="modal-body">
                                            <form action="" method="post" enctype="multipart/form-data">
                                                <!-- Your form fields go here -->
                                                <div class="container-fluid">
                                                    <div class="row">

                                                        <input type="hidden" name="id"
                                                            class="form-control" id=""
                                                            value="<?php echo $k['0'] ?>">
                                                        <div class="mb-3 col-md-12">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label">Upload
                                                                Image</label><img
                                                                src="home/<?php echo $k['image'] ?>"
                                                                style="height: 30px; width: auto; padding: 5px;"
                                                                alt="Current Image">
                                                            <input type="file" name="image"
                                                                class="form-control" id=""
                                                                alue="<?php echo $k['image'] ?>">
                                                        </div>

                                                    </div>
                                                </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" name="customer_update" class="btn"
                                                style="background-color: #2a3695; color:#fff;">SUBMIT
                                                NOW</button>
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                        </div>
                                        <!-- ... More form fields ... -->
                                        </form>
                                    </div>
                                    <!-- Modal Footer -->
                                </div>
                            </div>
                            <!-- Modal end -->
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
<!--customer section end -->
            </div>
        </section>
    </main>
    <!-- ======= Footer ======= -->
    <?php include 'includes/footer.php'; ?>
    <!-- End Footer -->
    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>
    <!-- Vendor JS Files -->
    <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/chart.js/chart.umd.js"></script>
    <script src="assets/vendor/echarts/echarts.min.js"></script>
    <script src="assets/vendor/quill/quill.js"></script>
    <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
    <script src="assets/vendor/tinymce/tinymce.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>
    <!-- Template Main JS File -->
    <script src="assets/js/main.js?v=<?= filemtime(__DIR__ . '/assets/js/main.js') ?>"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.js"
        integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="sweetalert2.min.js"></script>
    <link rel="stylesheet" href="sweetalert2.min.css">
    <script>
        $(document).on("click", "#click_sliderdelete", function () {
            var id = $(this).data("id");
            Swal.fire({
                title: "Are you sure item will be deleted ?",
                showCancelButton: true,
                confirmButtonColor: "#16263d !important",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!",
                customClass: {
                    popup: 'small-popup',
                    title: 'small-title',
                    content: 'small-content',
                    confirmButton: 'small-confirm-button',
                    cancelButton: 'small-cancel-button'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "slider_delete?id=" + id; // Redirect to blog_edit.php with the 'id' query string
                }
            });
        });
        $(document).on("click", "#click_partnerdelete", function () {
            var id = $(this).data("id");
            Swal.fire({
                title: "Are you sure item will be deleted ?",
                showCancelButton: true,
                confirmButtonColor: "#16263d !important",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!",
                customClass: {
                    popup: 'small-popup',
                    title: 'small-title',
                    content: 'small-content',
                    confirmButton: 'small-confirm-button',
                    cancelButton: 'small-cancel-button'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "partner_delete?id=" + id; // Redirect to blog_edit.php with the 'id' query string
                }
            });
        });
        $(document).on("click", "#click_customerdelete", function () {
            var id = $(this).data("id");
            Swal.fire({
                title: "Are you sure item will be deleted ?",
                showCancelButton: true,
                confirmButtonColor: "#16263d !important",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!",
                customClass: {
                    popup: 'small-popup',
                    title: 'small-title',
                    content: 'small-content',
                    confirmButton: 'small-confirm-button',
                    cancelButton: 'small-cancel-button'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "customer_delete?id=" + id; // Redirect to blog_edit.php with the 'id' query string
                }
            });
        });
    </script>
</body>

</html>
