<?php require_once __DIR__ . '/includes/form-security.php'; skn_form_session(); ?>
<?php 
include "./admin/config/db.php";
require_once __DIR__ . '/includes/seo-404.php';
require_once __DIR__ . '/includes/content-links.php';
// Check if the slug is present
$incomingSlug = $_GET['slug'] ?? ($_SERVER['PATH_INFO'] ?? '');

if ($incomingSlug !== '') {
    $slug_url = '/' . trim(rawurldecode($incomingSlug), '/');

    // Sanitize the slug URL to prevent SQL injection
    $slug_url = mysqli_real_escape_string($con, $slug_url);

    // Get category details based on the slug URL
    $sql = "SELECT * FROM pro_categories WHERE slug_url = '$slug_url'";
    $query = mysqli_query($con, $sql);
    $row = mysqli_fetch_array($query);
    if (!$row) {
        renderSeoNotFound();
    }

    // Extract category data
    $cat_name = $row['cat_name'];
    $new_category = str_replace('-', ' ', $cat_name);
    $cat_url = str_replace(' ', '-', $cat_name);
    $cat_id = $row['catid'];  // The correct variable name is $cat_id
    $image = $row['image'];
    $cat_url1 = $row['cat_url'];
    $description = skn_content_links($row['description']);
    $metakeyword = $row['metakeyword'];
    $metadescription = $row['metadescription'];
    $metatitle = $row['metatitle'];
    $canonical_url = $row['canonical_url'];
    $slug_url = $row['slug_url'];
    $proid = $row['proid'];   
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="robots" content="index, follow" />
    <?php require_once __DIR__ . '/includes/recaptcha-config.php'; ?>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
 
    <!-- Title -->
    <?php if (!empty($metatitle)) { ?>
        <title><?php echo htmlspecialchars($metatitle); ?></title>
    <?php } ?>

    <!-- Meta keywords -->
    <?php if (!empty($metakeyword)) { ?>
        <meta name="keywords" content="<?php echo htmlspecialchars($metakeyword); ?>" />
    <?php } else { ?>
        <meta name="keywords" content="default, keywords" />  <!-- Default value if empty -->
    <?php } ?>

    <!-- Meta description -->
    <?php if (!empty($metadescription)) { ?>
        <meta name="description" content="<?php echo htmlspecialchars($metadescription); ?>" />
    <?php } else { ?>
        <meta name="description" content="Default description if no meta description is provided." />  <!-- Default description -->
    <?php } ?>

    <link rel="stylesheet" href="assets/css/responsive.css" />
    <link rel="stylesheet" href="assets/css/styles.css" />
    <link rel="icon" type="image/png" href="assets/imgs/logos/favicon.png">
    <link rel="shortcut icon" href="assets/imgs/logos/favicon.png">
    <link rel="apple-touch-icon" href="assets/imgs/logos/favicon.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <?php if (!empty($canonical_url)) { ?>
    <link rel="canonical" href="https://www.sknindustries.com/<?php echo htmlspecialchars($canonical_url); ?>" />
    <?php } else { ?>
    <link rel="canonical" href="default, canonical" />
    <?php } ?>
</head>
<body>
    <?php include 'includes/header.php' ?>
    <?php
    $fullText = preg_replace('/(<\/?)h1\b/i', '$1h2', trim((string) $description));
    $plainText = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $description, ENT_QUOTES, 'UTF-8'))));
    $words = preg_split('/\s+/', $plainText, -1, PREG_SPLIT_NO_EMPTY);
    $limit = 100;

    if (count($words) > $limit) {
        $shortText = implode(" ", array_slice($words, 0, $limit));
        $isLong = true;
    } else {
        $shortText = $plainText;
        $isLong = false;
    }
    $categoryBannerDesktop = 'assets/imgs/banners/2 (2).png';
    $categoryBannerMobile = 'assets/imgs/banners/category-products-mobile.png';
    ?>

    <main class="category-detail-page">
        <section class="category-detail-hero">
            <picture class="category-detail-hero__media">
                <source srcset="<?php echo htmlspecialchars($categoryBannerMobile); ?>" media="(max-width: 640px)">
                <img src="<?php echo htmlspecialchars($categoryBannerDesktop); ?>" alt="SKN Industries packaging product range">
            </picture>
            <div class="category-detail-hero__content">
                <nav class="category-detail-breadcrumb" aria-label="Breadcrumb">
                    <a href="<?= htmlspecialchars(function_exists('skn_site_url') ? skn_site_url('products') : 'products') ?>">Products</a>
                    <i class="fa-solid fa-chevron-right"></i>
                    <span><?php echo htmlspecialchars($cat_url1); ?></span>
                </nav>
                <span class="category-detail-eyebrow">Product Category</span>
                <h1><?php echo htmlspecialchars($cat_url1); ?></h1>
                <?php if (!empty($plainText)) { ?>
                    <p><?php echo htmlspecialchars(strlen($plainText) > 190 ? substr($plainText, 0, 190) . '...' : $plainText); ?></p>
                <?php } ?>
            </div>
        </section>

        <section class="category-detail-content">
            <div class="category-detail-description">
                <div class="category-detail-description__heading">
                    <span class="category-detail-eyebrow">Overview</span>
                    <h2>About <?php echo htmlspecialchars($cat_url1); ?></h2>
                </div>

                <div class="category-description-text">
                    <div id="short-description">
                        <p><?php echo htmlspecialchars($shortText); ?><?php echo ($isLong ? "..." : ""); ?></p>
                    </div>

                    <div id="full-description" style="display:none;">
                        <?php echo $fullText; ?>
                    </div>

                    <?php if ($isLong) { ?>
                        <button id="toggleDescBtn" class="category-detail-read-btn" type="button">
                            Read More
                        </button>
                    <?php } ?>
                </div>
            </div>

            <div class="category-detail-products" aria-labelledby="category-products-title">
                <div class="category-detail-products__heading">
                    <span class="category-detail-eyebrow">Available Products</span>
                    <h2 id="category-products-title">Explore Products</h2>
                </div>

                <div class="category-detail-products__grid">
                    <?php
                    $sql = "SELECT * FROM product WHERE catid = '$cat_id'";
                    $query = mysqli_query($con, $sql);

                    if (mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_assoc($query)) {
                            $proid = $row['proid'];
                            $product_name = $row['product_name'];
                            $new_product = str_replace('-', ' ', $product_name);
                            $productImageAlt = trim((string) ($row['image_alt'] ?? ''));
                            if ($productImageAlt === '') {
                                $productImageAlt = $new_product;
                            }
                            $product_slug = ltrim((string) ($row['slug_url'] ?? $product_name), '/');
                            $images = array_values(array_filter(array_map('trim', explode(",", (string) $row['image1']))));
                            $productImage = !empty($images[0]) ? './product/images/' . $images[0] : 'assets/imgs/logos/images.jpg';
                            $productUrl = function_exists('skn_site_url') ? skn_site_url('product-details-' . $product_slug) : 'product-details-' . $product_slug;
                            ?>

                            <article class="category-product-card">
                                <a class="category-product-card__image" href="<?php echo htmlspecialchars($productUrl); ?>">
                                    <img src="<?php echo htmlspecialchars($productImage); ?>" alt="<?php echo htmlspecialchars($productImageAlt); ?>">
                                </a>

                                <div class="category-product-card__body">
                                    <span>SKN Industries</span>
                                    <h3><?php echo htmlspecialchars($new_product); ?></h3>
                                    <div class="category-product-card__actions">
                                        <a href="<?php echo htmlspecialchars($productUrl); ?>">
                                            Read More
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </a>
                                        <button type="button" data-toggle="modal" data-target="#modal<?php echo $proid; ?>">
                                            Send Inquiry
                                        </button>
                                    </div>
                                </div>
                            </article>

        <!-- ===================== MODAL ===================== -->
        <div class="modal fade" id="modal<?php echo $proid; ?>" tabindex="-1" role="dialog"
     aria-labelledby="modalTitle<?php echo $proid; ?>" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" 
             style="border-radius:10px; overflow:hidden; box-shadow:0 0 10px rgba(0,0,0,0.2);">

            <!-- Header -->
            <div class="modal-header" style="background:#2A3695; color:#fff;">
                <h5 class="modal-title" id="modalTitle<?php echo $proid; ?>">Enquiry Form</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        style="background:white; color:#2A3695; border-radius:50%; width:32px; height:32px; border:1px solid white; font-size:22px;">
                    &times;
                </button>
            </div>

            <!-- Body -->
            <div class="modal-body" style="background:#f5f6f7;">

                <form action="sendEnquiry-mail.php" method="post"
                      style="border:1px dashed #2A3695; padding:18px; border-radius:8px; background:white;">
<?php skn_form_token_field(); ?>
<input type="text" name="hidden_input" hidden tabindex="-1" autocomplete="off">

                    <!-- Product Image -->
                    <?php if (!empty($images[0])) { ?>
                        <div style="margin-bottom:12px; text-align:center;">
                            <img src="./product/images/<?php echo htmlspecialchars($images[0]); ?>" 
                                 alt="<?php echo htmlspecialchars($productImageAlt); ?>" width="100%" 
                                 style="max-height:200px; object-fit:contain; border-radius:6px;">
                        </div>
                    <?php } ?>

                    <!-- Product Name -->
                    <div style="margin-bottom:12px;">
                        <label style="font-weight:600;">Product Name</label>
                        <input type="text" class="form-control" name="product"
                               readonly value="<?php echo htmlspecialchars($new_product); ?>" readonly>
                    </div>

                    <!-- Row 1 -->
                    <div style="display:flex; gap:20px;">
                        <div style="flex:1;">
                            <label style="font-weight:600;">Full Name</label>
                            <input type="text" class="form-control" name="name"
                                   placeholder="Enter Your Full Name" required>
                        </div>

                        <div style="flex:1;">
                            <label style="font-weight:600;">Email</label>
                            <input type="email" class="form-control" name="email"
                                   placeholder="Enter Your Email" required>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div style="margin-top:12px;">
                        <label style="font-weight:600;">Phone</label>
                        <input type="text" class="form-control" name="phone"
                               placeholder="Enter Your Phone" required>
                    </div>

                    <!-- Row 2 -->
                    <div style="display:flex; gap:20px; margin-top:12px;">
                        <div style="flex:1;">
                            <label style="font-weight:600;">Company</label>
                            <input type="text" class="form-control" name="company"
                                   placeholder="Company" required>
                        </div>

                        <div style="flex:1;">
                            <label style="font-weight:600;">State</label>
                            <input type="text" class="form-control" name="state"
                                   placeholder="State" required>
                        </div>
                    </div>

                    <!-- Message -->
                    <div style="margin-top:12px;">
                        <label style="font-weight:600;">Message</label>
                        <textarea class="form-control" rows="3" name="msg"
                                  placeholder="Type Here..."></textarea>
                    </div>
                    <div style="margin-top:12px;">
                        <div class="product-recaptcha" id="recaptcha-modal-<?php echo $proid; ?>" data-sitekey="<?php echo htmlspecialchars(RECAPTCHA_SITE_KEY, ENT_QUOTES); ?>"></div>
                    </div>

                    <!-- Buttons -->
                    <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:18px;">
                        <button type="button" data-dismiss="modal"
                                style="padding:7px 18px; border-radius:5px; border:1px solid #2A3695;
                                       background:white; color:#2A3695;">
                            Close
                        </button>

                        <button type="submit" name="submit"
                                style="padding:7px 18px; border-radius:5px; background:#2A3695; color:#fff;">
                            Send
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

        <!-- ===================== END MODAL ===================== -->

<?php 
                        }
                    } else {
                        echo "<p class='category-detail-empty'>No products available in this category.</p>";
                    }
?>


                </div>
            </div>
        </section>
    </main>

<script>
document.addEventListener("DOMContentLoaded", function(){
    const btn = document.getElementById("toggleDescBtn");
    const fullDiv = document.getElementById("full-description");
    const shortDiv = document.getElementById("short-description");

    if (btn && fullDiv && shortDiv) {
        btn.addEventListener("click", function(){
            if (fullDiv.style.display === "none") {
                fullDiv.style.display = "block";
                shortDiv.style.display = "none";
                btn.innerText = "Read Less";
            } else {
                fullDiv.style.display = "none";
                shortDiv.style.display = "block";
                btn.innerText = "Read More";
            }
        });
    }
});
</script>
    <?php include 'includes/footer.php' ?>
    <script>
        window.onProductRecaptchaLoad = function () {};
        $(document).on('shown.bs.modal', '.modal', function () {
            if (typeof grecaptcha === 'undefined') return;
            var target = this.querySelector('.product-recaptcha');
            if (!target) return;
            if (!target.dataset.widgetId) {
                target.dataset.widgetId = grecaptcha.render(target.id, { sitekey: target.dataset.sitekey });
            } else {
                grecaptcha.reset(parseInt(target.dataset.widgetId, 10));
            }
        });
    </script>
    <script src="https://www.google.com/recaptcha/api.js?onload=onProductRecaptchaLoad&render=explicit" async defer></script>
    <script>
        $(document).ready(function () {
            $("#toggle").click(function () {
                $(".main").toggleClass("open");
            });

            $(".closebtn").click(function () {
                $(".main").removeClass("open");
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script>
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        const progressCircle = document.querySelector(".autoplay-progress svg");
        const progressContent = document.querySelector(".autoplay-progress span");
        var swiper = new Swiper(".mySwiper", {
            spaceBetween: 30,
            centeredSlides: true,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            on: {
                autoplayTimeLeft(s, time, progress) {
                    progressCircle.style.setProperty("--progress", 1 - progress);
                    progressContent.textContent = `${Math.ceil(time / 1000)}s`;
                },
            },
        });
    </script>
</body>
</html>
