<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="robots" content="index, follow" />
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SKN Industries Blog: Insights on Packaging Solutions</title>
     <meta name="description" content="Stay updated with the latest trends, tips, and innovations in the packaging industry through the SKN Industries blog." />
     <meta name="keywords" content="Blogs" />

    <link rel="stylesheet" href="assets/css/responsive.css" />
    <link rel="stylesheet" href="assets/css/styles.css" />
      <link rel="icon" type="image/png" href="assets/imgs/logos/favicon.png">
<link rel="shortcut icon" href="assets/imgs/logos/favicon.png">
<link rel="apple-touch-icon" href="assets/imgs/logos/favicon.png">

    <!-- bootsratp css -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous" />

    <!-- fontawsome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

     <link rel="canonical" href="https://www.sknindustries.com/blogs" />
</head>

<body>
    <?php include 'includes/header.php' ?>

    <div class="py-0">
        <div class="row g-0">
            <img src="assets/imgs/banners/blogs.jpeg" alt="Skn industries" width="100%">
        </div>
    </div>

    <div>
        <div>
            <h1 class="h3 title mb-2">OUR BLOGS</h1>
            <div class="t-border"></div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-lg-9">

                    <div>
                    <?php
include "./admin/config/db.php";

    $sql = "SELECT * FROM blog ORDER BY id DESC";
    $query = mysqli_query($con, $sql);
    while ($row = mysqli_fetch_array($query)) {
        $id = $row['id'];
        $title = $row['title'];
        $slug_url = $row['slug_url'];
        $slug_for_url = ltrim((string)$slug_url, '/');
        $slug_for_url = preg_replace('/\s+/', '-', trim($slug_for_url));
        if ($slug_for_url === '') {
            $slug_for_url = str_replace(' ', '-', $title);
        }
        $image = $row['image'];
        $admin_name = $row['admin_name'];
        $date = $row['date'];
        $description = $row['description'];
        echo '
         <div class="container border py-2 my-2">
                            <div class="row">
                                <div class="col-lg-4">
                                    <img loading="lazy" decoding="async" src="./blog/images/' . $image . '" alt="skn industries" width="100%" class="hover">
                                </div>
                                <div class="col-lg-8">
                                    <h3>' . $title . '</h3>
                                    <p>By ' . htmlspecialchars($admin_name) . ' | ' . htmlspecialchars($date) . '</p>
                         <p>' . substr($description, 0, 100) . '...</p>
                                    <a href="blog-detail-' . htmlspecialchars($slug_for_url, ENT_QUOTES, 'UTF-8') . '" style="text-decoration:none">
                                        <button class="frm-btn">Read More</button>
                                    </a>
                                </div>
                            </div>
                        </div>';
    }
?>
                    </div>

                </div>
                <div class="col-lg-3 b-sticky">
                    <h3 class="text-center">Popular Posts</h3>

                    <ul class="b-links">
                    <?php
include "./admin/config/db.php";

    $sql = "SELECT * FROM blog ORDER BY id ASC LIMIT 8";
    $query = mysqli_query($con, $sql);
    while ($row = mysqli_fetch_array($query)) {
        $id = $row['id'];
        $title = $row['title'];
        $slug_url = $row['slug_url'];
        $slug_for_url = ltrim((string)$slug_url, '/');
        $slug_for_url = preg_replace('/\s+/', '-', trim($slug_for_url));
        if ($slug_for_url === '') {
            $slug_for_url = str_replace(' ', '-', $title);
        }
        $image = $row['image'];
        $date = $row['date'];
        $description = $row['description'];
        echo '<li>
         <a href="blog-detail-' . htmlspecialchars($slug_for_url, ENT_QUOTES, 'UTF-8') . '" class="a">
                              ' . $title . '</a></li>
<hr 
 ';
    }
?>
                    </ul>

                </div>
            </div>
        </div>

    </div>
    <?php include 'includes/footer.php' ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p"
        crossorigin="anonymous"></script>

</body>

</html>

