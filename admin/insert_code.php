<?php
require_once __DIR__ . '/config/session-security.php';
require_once __DIR__ . '/../includes/content-links.php';
skn_admin_require_session();
require_once __DIR__ . '/includes/image-upload.php';

function blogInsertAlert($message)
{
    echo '<script>alert("' . addslashes($message) . '"); window.location.href="blog-detail";</script>';
    exit;
}

if (isset($_POST['blog_insert'])) {
    $title = $_POST['title'] ?? '';
    $admin_name = $_POST['admin_name'] ?? '';
    $submittedDate = trim($_POST['date'] ?? '');
    $date = $submittedDate !== '' ? date('M. d, Y', strtotime($submittedDate)) : date('M. d, Y');
    $image_name = isset($_FILES['image']['name']) ? $_FILES['image']['name'] : '';
    $image_tmp_name = isset($_FILES['image']['tmp_name']) ? $_FILES['image']['tmp_name'] : '';
    $meta_title = $_POST['meta_title'] ?? '';
    $meta_description = $_POST['meta_description'] ?? '';
    $meta_keyword = $_POST['meta_keyword'] ?? '';
    $canonical_url = strtolower(trim($_POST['canonical_url'] ?? ''));
    $slug_url = strtolower(trim($_POST['slug_url'] ?? ''));
    $description = skn_content_links($_POST['description'] ?? '');
    $location = __DIR__ . "/../blog/images/";
    $safeImageName = '';

    include 'config/db.php';
    function createSlug($string)
    {
        
        $slug = strtolower($string);
     
        $slug = '/'.str_replace(' ', '-', $slug);
        $slug = str_replace('?',' ',$slug);
      
       
        return $slug;
    }

    $slug = $slug_url !== '' ? $slug_url : createSlug($title);
    $slug = preg_replace('/\s+/', '-', trim($slug));
    
    if (!empty($image_name) || (isset($_FILES['image']['error']) && !in_array($_FILES['image']['error'], [UPLOAD_ERR_OK, UPLOAD_ERR_NO_FILE], true))) {
        if (($_FILES['image']['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            blogInsertAlert('Upload error code: ' . (int) $_FILES['image']['error']);
        }

        if (!is_dir($location) && !mkdir($location, 0755, true)) {
            blogInsertAlert('Blog image folder does not exist or cannot be created');
        }

        if (!is_writable($location)) {
            blogInsertAlert('Blog image folder is not writable');
        }

        $safeImageName = skn_upload_optimized_image($_FILES['image'], $location, 'blog', 1400, 82);
        if ($safeImageName === false || $safeImageName === '') {
            blogInsertAlert('Image upload failed. Use a valid JPG, PNG, WebP or GIF up to 10 MB and 16 megapixels (maximum 8192 pixels per side).');
        }
    }

    $ins = mysqli_prepare($con, "INSERT INTO blog (title, admin_name, date, image, meta_title, meta_description, meta_keyword, canonical_url, description, slug_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if ($ins) {
        mysqli_stmt_bind_param($ins, "ssssssssss", $title, $admin_name, $date, $safeImageName, $meta_title, $meta_description, $meta_keyword, $canonical_url, $description, $slug);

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
                            window.location.href = 'blog-detail';
                        }, 1000);
                    });
                  </script>";
        } else {
            if (!empty($safeImageName) && file_exists($location . $safeImageName)) {
                unlink($location . $safeImageName);
            }
            blogInsertAlert('Error executing the insert: ' . mysqli_stmt_error($ins));
        }
    } else {
        if (!empty($safeImageName) && file_exists($location . $safeImageName)) {
            unlink($location . $safeImageName);
        }
        blogInsertAlert('Error preparing the insert statement: ' . mysqli_error($con));
    }

    mysqli_stmt_close($ins);
    mysqli_close($con);
}
?>
