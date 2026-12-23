<?php
require_once __DIR__ . '/config/session-security.php';
require_once __DIR__ . '/../includes/content-links.php';
skn_admin_require_session();
require_once __DIR__ . '/includes/image-upload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a0 = $_POST['proid'];
    $a1 = $_POST['catid'];
    $a3 = trim(preg_replace('/\s+/', ' ', (string) $_POST['product_name']));
    $file_names = [];
    $deleteImages = isset($_POST['delete_images']) && is_array($_POST['delete_images'])
        ? array_map('basename', $_POST['delete_images'])
        : [];
    $imageOrder = isset($_POST['image_order']) && is_array($_POST['image_order'])
        ? array_map('basename', $_POST['image_order'])
        : [];

    if (!empty($_FILES["image1"]["name"][0])) {
        $uploadDir = "../product/images/";
        foreach ($_FILES["image1"]["name"] as $key => $file_name) {
            $uploadedName = skn_upload_optimized_image_from_multi($_FILES["image1"], $key, $uploadDir, 'product', 1600, 82);
            if ($uploadedName === false || $uploadedName === '') {
                echo "<script>alert('Error moving uploaded product image'); window.location.href='product-detail';</script>";
                exit;
            }
            $file_names[] = $uploadedName;
        }
    }

    $metakeyword = $_POST['metakeyword'];
    $metadescription = $_POST['metadescription'];
    $metatitle = $_POST['metatitle'];
    $canonical_url = strtolower(trim($_POST['canonical_url']));
    $image_alt = trim(preg_replace('/\s+/', ' ', (string) ($_POST['image_alt'] ?? '')));
    if ($image_alt === '') {
        $image_alt = $a3;
    }
    $timestamp = time();
    $a5 = date('Y-M-d', $timestamp);
    $description = skn_content_links($_POST['description']);

    function createSlug($estring)
    {
        $slug = strtolower($estring);
        $slug = '/' . str_replace(' ', '-', $slug);
        return $slug;
    }

    include 'config/db.php';
    mysqli_query($con, "ALTER TABLE product MODIFY image1 TEXT NULL");
    @mysqli_query($con, "ALTER TABLE product ADD COLUMN image_alt VARCHAR(255) DEFAULT ''");

    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // ==============================
    // Get old product images
    // ==============================
    $oldImages = "";
    $oldSlug = "";
    $getOldImages = mysqli_query($con, "SELECT image1, slug_url FROM product WHERE proid='$a0'");

    if ($getOldImages && mysqli_num_rows($getOldImages) > 0) {
        $oldRow = mysqli_fetch_assoc($getOldImages);
        $oldImages = $oldRow['image1'];
        $oldSlug = trim((string) ($oldRow['slug_url'] ?? ''));
    }

    $slug = $oldSlug !== '' ? strtolower($oldSlug) : createSlug($a3);

    $oldImageArray = array_values(array_filter(array_map('trim', explode(',', (string) $oldImages))));
    $orderedOldImages = [];

    foreach ($imageOrder as $orderedImage) {
        if (in_array($orderedImage, $oldImageArray, true) && !in_array($orderedImage, $orderedOldImages, true)) {
            $orderedOldImages[] = $orderedImage;
        }
    }

    foreach ($oldImageArray as $oldImage) {
        if (!in_array($oldImage, $orderedOldImages, true)) {
            $orderedOldImages[] = $oldImage;
        }
    }

    $remainingImages = array_values(array_filter($orderedOldImages, function ($imageName) use ($deleteImages) {
        return !in_array(basename($imageName), $deleteImages, true);
    }));
    $allImages = array_merge($remainingImages, $file_names);
    $image1 = implode(",", $allImages);

    $update = mysqli_prepare($con, "UPDATE product SET catid=?, product_name=?, product_url=TRIM(LEADING '/' FROM ?), image1=?, image_alt=?, metakeyword=?, metadescription=?, metatitle=?, canonical_url=?, date=?, description=?, slug_url=? WHERE proid=?");
    mysqli_stmt_bind_param($update, "isssssssssssi", $a1, $a3, $slug, $image1, $image_alt, $metakeyword, $metadescription, $metatitle, $canonical_url, $a5, $description, $slug, $a0);

    if (mysqli_stmt_execute($update)) {

        $uploadErrors = [];
        if (empty($uploadErrors)) {

            foreach ($deleteImages as $deleteImage) {
                $deleteImage = basename($deleteImage);
                if ($deleteImage === '') {
                    continue;
                }

                $deleteImagePath = "../product/images/" . $deleteImage;
                if (is_file($deleteImagePath)) {
                    unlink($deleteImagePath);
                }
            }

            echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                var smsPopup = document.createElement('div');
                smsPopup.innerText = 'Data updated successfully';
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
                    window.location.href = 'product-detail';
                }, 1000);
            });
            </script>";

        } else {

            echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                var smsPopup = document.createElement('div');
                smsPopup.innerText = 'Data updated successfully, but there were some errors with file uploads: " . implode(", ", $uploadErrors) . "';
                smsPopup.style.position = 'fixed';
                smsPopup.style.bottom = '10px';
                smsPopup.style.right = '10px';
                smsPopup.style.backgroundColor = '#ff9800';
                smsPopup.style.color = '#fff';
                smsPopup.style.padding = '10px';
                smsPopup.style.borderRadius = '5px';
                smsPopup.style.boxShadow = '0 0 10px rgba(0, 0, 0, 0.1)';
                document.body.appendChild(smsPopup);
                setTimeout(function() {
                    smsPopup.remove();
                    window.location.href = 'product-detail';
                }, 1000);
            });
            </script>";
        }

    } else {

        echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            var smsPopup = document.createElement('div');
            smsPopup.innerText = 'Data not updated';
            smsPopup.style.position = 'fixed';
            smsPopup.style.bottom = '10px';
            smsPopup.style.right = '10px';
            smsPopup.style.backgroundColor = '#f44336';
            smsPopup.style.color = '#fff';
            smsPopup.style.padding = '10px';
            smsPopup.style.borderRadius = '5px';
            smsPopup.style.boxShadow = '0 0 10px rgba(0, 0, 0, 0.1)';
            document.body.appendChild(smsPopup);
            setTimeout(function() {
                smsPopup.remove();
                window.location.href = 'product-detail';
            }, 1000);
        });
        </script>";
    }

    mysqli_stmt_close($update);
    mysqli_close($con);

} else {

    echo "<script>
    document.addEventListener('DOMContentLoaded', function() {
        var smsPopup = document.createElement('div');
        smsPopup.innerText = 'Data not updated';
        smsPopup.style.position = 'fixed';
        smsPopup.style.bottom = '10px';
        smsPopup.style.right = '10px';
        smsPopup.style.backgroundColor = '#f44336';
        smsPopup.style.color = '#fff';
        smsPopup.style.padding = '10px';
        smsPopup.style.borderRadius = '5px';
        smsPopup.style.boxShadow = '0 0 10px rgba(0, 0, 0, 0.1)';
        document.body.appendChild(smsPopup);
        setTimeout(function() {
            smsPopup.remove();
            window.location.href = 'product-detail';
        }, 1000);
    });
    </script>";
}

error_log("Error: " . mysqli_error($con));
?>
