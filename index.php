<?php require_once __DIR__ . '/includes/form-security.php'; skn_form_session(); ?>
<?php
if (isset($_GET['b'])) {
  http_response_code(410);
  header("Content-Type: text/plain; charset=UTF-8");
  exit("410 Gone");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta name="robots" content="index, follow" />
  <?php require_once __DIR__ . '/includes/recaptcha-config.php'; ?>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SKN Industries: Premier Industrial Packaging Solutions</title>
  <meta name="description"
    content="Discover SKN Industries, a leading manufacturer of corrugated boxes, wooden pallets, and comprehensive packaging solutions for diverse industries." />
  <meta name="keywords"
    content="Corrugated Boxes,Corrugated Boxes Manufacturers,Wooden Pallets Manufacturers,Wooden Pallets" />
  <meta property="og:title" content="SKN Industries: Premier Industrial Packaging Solutions" />
  <meta property="og:description"
    content="Discover SKN Industries, a leading manufacturer of corrugated boxes, wooden pallets, and comprehensive packaging solutions." />
  <meta property="og:url" content="https://www.sknindustries.com/" />
  <meta property="og:type" content="website" />
  <meta property="og:image" content="https://www.sknindustries.com/assets/imgs/logos/logo.png" />
  <link rel="icon" type="image/png" href="assets/imgs/logos/favicon.png">
  <link rel="shortcut icon" href="assets/imgs/logos/favicon.png">
  <link rel="apple-touch-icon" href="assets/imgs/logos/favicon.png">
  <link rel="stylesheet" href="assets/css/responsive.css" />
  <link rel="stylesheet" href="assets/css/styles.css?v=<?= filemtime(__DIR__ . '/assets/css/styles.css') ?>" />
  <!-- Link Swiper's CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

  <!-- bootsratp css -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous" />

  <!-- fontawsome cdn -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- jquery cdn -->
  <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
    crossorigin="anonymous"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <link rel="canonical" href="https://www.sknindustries.com/" />
  <meta name="google-site-verification" content="vBhIk_Pvf-bebGgL1iMNZFUzkxBbna9DPIqlStK1USY" />
  <script>(function (w, d, s, l, i) {
      w[l] = w[l] || []; w[l].push({
        'gtm.start':
          new Date().getTime(), event: 'gtm.js'
      }); var f = d.getElementsByTagName(s)[0],
        j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
          'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-WR9673ZM');</script>
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WR9673ZM" height="0" width="0"
      style="display:none;visibility:hidden"></iframe></noscript>

  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "SKN Industries",
  "url": "https://www.sknindustries.com/",
  "logo": "https://www.sknindustries.com/assets/imgs/logos/images.jpg",
  "description": "Discover SKN Industries, a leading manufacturer of corrugated boxes, wooden pallets, and comprehensive packaging solutions for diverse industries.
",
  "foundingDate": "2013",
  "email": "mailto:sknsales2@gmail.com",
  "telephone": "+91-9990623421",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Plot No. 133A, Village Sakipur", 
    "addressLocality": "Greater Noida",
    "addressRegion": "Uttar Pradesh",
    "postalCode": "201306",
    "addressCountry": "IN"
  },
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+91-9990623421",
    "contactType": "sales",
    "areaServed": "IN",
    "availableLanguage": [
      "English",
      "Hindi"
    ]
  },
  "sameAs": [],
  "areaServed": {
    "@type": "Country",
    "name": "India"
  },
  "knowsAbout": [
    "Plywood Pallets",
"Plywood Pallets Manufacturers",
"Wooden Pallets Manufacturers",
"Corrugated Box Manufacturer",
"Eucalyptus Pallet Manufacturer",
"Bulk Corrugated Boxes",
"Best Corrugated Box Manufacturer",
"Manufacturer of Wooden Pallets",
"Manufacturer of Plywood Pallets",
"Corrugated Box Manufacturer Near Me",
"Manufacturer of Corrugated Box",
"Wooden Pallet for Shipping"
  ]
}
</script>
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "@id": "https://www.sknindustries.com/#localbusiness",
  "name": "SKN Industries",
  "image": "https://www.sknindustries.com/assets/imgs/logos/images.jpg",
  "url": "https://www.sknindustries.com/",
  "telephone": "+91-9990623421",
  "email": "sknsales2@gmail.com",
  "description": "Discover SKN Industries, a leading manufacturer of corrugated boxes, wooden pallets, and comprehensive packaging solutions for diverse industries.",
  "priceRange": "â‚¹â‚¹",
  "foundingDate": "2013",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Plot No. 133A, Village Sakipur",
    "addressLocality": "Greater Noida",
    "addressRegion": "Uttar Pradesh",
    "postalCode": "201308",
    "addressCountry": "IN"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": "28.4744",
    "longitude": "77.5030"
  },
  "areaServed": {
    "@type": "Country",
    "name": "India"
  },
  "openingHoursSpecification": [
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": [
        "Monday",
        "Tuesday",
        "Wednesday",
        "Thursday",
        "Friday",
        "Saturday"
      ],
      "opens": "09:00",
      "closes": "19:00"
    }
  ],
  "sameAs": [],
  "hasMap": "https://share.google/ITQ3D5hDxF7B2lyNz",
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+91-9990623421",
    "contactType": "customer support",
    "areaServed": "IN",
    "availableLanguage": [
      "English",
      "Hindi"
    ]
  },
  "knowsAbout": [
        "Plywood Pallets",
"Plywood Pallets Manufacturers",
"Wooden Pallets Manufacturers",
"Corrugated Box Manufacturer",
"Eucalyptus Pallet Manufacturer",
"Bulk Corrugated Boxes",
"Best Corrugated Box Manufacturer",
"Manufacturer of Wooden Pallets",
"Manufacturer of Plywood Pallets",
"Corrugated Box Manufacturer Near Me",
"Manufacturer of Corrugated Box",
"Wooden Pallet for Shipping"
  ]
}
</script>
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What types of corrugated boxes do you manufacture?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "SKN Industries manufactures a wide range of corrugated boxes, including plain corrugated boxes, printed corrugated boxes, heavy-duty packaging boxes, export packaging boxes, and customized corrugated boxes for different industries."
      }
    },
    {
      "@type": "Question",
      "name": "Do you offer customized corrugated box solutions?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, we provide customized corrugated boxes in various sizes, designs, thicknesses, and printing options to meet the specific packaging requirements of our customers."
      }
    },
    {
      "@type": "Question",
      "name": "What is your standard delivery time for corrugated box orders?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Our delivery time depends on the order quantity and delivery location. We focus on timely production and dispatch to ensure that orders are delivered as scheduled."
      }
    },
    {
      "@type": "Question",
      "name": "How do you ensure the quality of your corrugated boxes?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We use high-quality raw materials and follow strict quality control processes throughout manufacturing to ensure that every corrugated box offers strength, durability, and reliable performance."
      }
    },
    {
      "@type": "Question",
      "name": "Do you provide printed corrugated boxes with custom branding?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, we offer high-quality custom printing and branding services for corrugated boxes. We can print company logos, product details, and other branding elements based on your requirements."
      }
    },
    {
      "@type": "Question",
      "name": "Which industries do you serve with your corrugated box packaging solutions?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We supply corrugated boxes for industries such as FMCG, pharmaceuticals, food and beverages, electronics, automotive, e-commerce, textiles, and many other industrial sectors."
      }
    }
  ]
}
</script>

</head>

<body>
  <?php include 'includes/header.php' ?>


  <div class="py-0 home-hero-banner">
    <div class="row g-0">
      <div class="col-12">

        <div class="swiper mySwiper74">
          <div class="swiper-wrapper">
            <?php
            include "./admin/config/db.php";
            $select = "SELECT * FROM slider ORDER BY CASE WHEN sort_order > 0 THEN 0 ELSE 1 END, sort_order ASC, id DESC";
            $row = mysqli_query($con, $select);
            $hasSlides = false;
            $defaultDesktopBanner = 'assets/imgs/banners/home-page-1 (1).png';
            $defaultMobileBanner = 'assets/imgs/banners/home-page-1 (1).png';
            $resolveHomeBanner = function ($image, $fallback) {
              $image = trim((string) $image);

              if ($image === '') {
                return $fallback;
              }

              $image = ltrim(str_replace('\\', '/', $image), '/');

              if (preg_match('/^https?:\/\//i', $image)) {
                return $image;
              }

              if (strpos($image, 'admin/home/') === 0 && file_exists(__DIR__ . '/' . $image)) {
                return $image;
              }

              if (strpos($image, 'assets/') === 0 && file_exists(__DIR__ . '/' . $image)) {
                return $image;
              }

              $homeImage = 'admin/home/' . basename($image);
              if (file_exists(__DIR__ . '/' . $homeImage)) {
                return $homeImage;
              }

              $bannerImage = 'assets/imgs/banners/' . basename($image);
              if (file_exists(__DIR__ . '/' . $bannerImage)) {
                return $bannerImage;
              }

              return $fallback;
            };

            while ($row && $print = mysqli_fetch_assoc($row)) {
              $hasSlides = true;
              $desktopBanner = $resolveHomeBanner($print['image'] ?? '', $defaultDesktopBanner);
              $mobileBanner = $resolveHomeBanner($print['image_mobile'] ?? '', $desktopBanner);
              if ($mobileBanner === '') {
                $mobileBanner = $desktopBanner;
              }
              ?>
              <div class="swiper-slide">
                <picture>
                  <source media="(max-width: 767px)" srcset="<?= htmlspecialchars($mobileBanner, ENT_QUOTES, 'UTF-8') ?>">
                  <img src="<?= htmlspecialchars($desktopBanner, ENT_QUOTES, 'UTF-8') ?>" alt="skn industries"
                    width="1920" height="620" fetchpriority="high" />
                </picture>
              </div>
              <?php
            }

            if (!$hasSlides) { ?>
              <div class="swiper-slide">
                <picture>
                  <source media="(max-width: 767px)"
                    srcset="<?= htmlspecialchars($defaultMobileBanner, ENT_QUOTES, 'UTF-8') ?>">
                  <img src="<?= htmlspecialchars($defaultDesktopBanner, ENT_QUOTES, 'UTF-8') ?>" alt="skn industries"
                    width="1920" height="620" fetchpriority="high" />
                </picture>
              </div>
            <?php } ?>

          </div>
          <div class="swiper-button-next slider-btns" style="color: #000;"></div>
          <div class="swiper-button-prev slider-btns" style="color: #000;"></div>

        </div>
      </div>
    </div>
  </div>

  <div class="home-marquee" aria-label="SKN Industries highlights">
    <div class="home-marquee__track">
      <span>Corrugated Boxes</span>
      <span>Corrugated Box Manufacturer</span>
      <span>3 Ply Brown Corrugated Boxes</span>
      <span>3 Ply White Corrugated Boxes</span>
      <span>5 Ply Designer Corrugated Boxes</span>
      <span>5 Ply Heavy Duty Corrugated Boxes</span>
      <span>7 Ply Heavy Corrugated Boxes</span>
      <span>5 Ply Jumbo Boxes</span>
      <span>Corrugated Boxes</span>
      <span>Corrugated Box Manufacturer</span>
      <span>3 Ply Brown Corrugated Boxes</span>
      <span>3 Ply White Corrugated Boxes</span>
      <span>5 Ply Designer Corrugated Boxes</span>
      <span>5 Ply Heavy Duty Corrugated Boxes</span>
      <span>7 Ply Heavy Corrugated Boxes</span>
      <span>5 Ply Jumbo Boxes</span>
    </div>
  </div>

  <!--SOLUTIONS-->

  <section class="industry-serve">
    <div class="industry-bg py-1">
      <h1 class="h3 title text-uppercase">INDUSTRIES WE SERVE</h1>
      <div class="t-border"></div>
    </div>

    <div class="sol">

      <div class=" container-fluid">
        <div class="row gy-2 justify-content-center">
          <div class="col-lg-1 col-4 mb-1 sol-card">
            <a  style="text-decoration: none">
              <img src="assets/imgs/creative2/electronics.webp" alt="skn industries" width="100%" />
              <h6 class="">Electronics</h6>
            </a>
          </div>

          <div class="col-lg-1 col-4 mb-1 sol-card">
            <a  style="text-decoration: none">
              <img src="assets/imgs/New folder/image (7).png" alt="skn industries" width="100%" />
              <h6 class="">Automobile</h6>
            </a>
          </div>

          <div class="col-lg-1 col-4 mb-1 sol-card">
            <a  style="text-decoration: none">
              <img src="assets/imgs/creative2/food-&-beverage.webp" alt="skn industries" width="100%" />
              <h6 class="">Food & Beverage</h6>
            </a>
          </div>

          <div class="col-lg-1 col-4 mb-1 sol-card">
            <a  style="text-decoration: none">
              <img src="assets/imgs/creative2/cosmetics-&-pharmacy.webp" alt="skn industries" width="100%" />
              <h6 class="">Cosmetics & Pharmacy </h6>
            </a>
          </div>

          <div class="col-lg-1 col-4 mb-1 sol-card">
            <a  style="text-decoration: none">
              <img src="assets/imgs/New folder/logistics.png" alt="skn industries" width="100%" />
              <h6 class="">logistics & Warehouse</h6>
            </a>
          </div>

          <div class="col-lg-1 col-4 mb-1 sol-card">
            <a  style="text-decoration: none">
              <img src="assets/imgs/New folder/image (6).png" alt="skn industries" width="100%" />
              <h6 class="">Retail & Ecommerce</h6>
            </a>
          </div>
        </div>

      </div>
    </div>


  </section>

  <section class="home-full-width-video" aria-labelledby="manufacturing-excellence-title">
    <div class="home-full-width-video__copy">
      <h2 id="manufacturing-excellence-title">Manufacturing<br>Excellence</h2>
      <p>Quality Products. Reliable Performance.</p>
    </div>
    <div class="home-full-width-video__media">
      <video autoplay muted controls loop playsinline preload="metadata" aria-label="SKN Industries presentation">
        <source src="assets/vedio/21.mp4" type="video/mp4">
        Your browser does not support this video. <a href="assets/vedio/21.mp4">Watch the video</a>.
      </video>
    </div>
  </section>

  <!--PRODUCTS GALLERY-->

  <section class="home-product-gallery">
    <div class="home-product-gallery__inner">
      <div class="home-product-gallery__heading">
        <span>Product Gallery</span>
        <h3>Industrial Packaging Range</h3>
        <a href="products">
          <span>View All</span>
          <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>

      <div class="home-product-gallery__grid">
        <?php
        include "./admin/config/db.php";
        $sql = "
          SELECT product_name, image1, image_alt, slug_url
          FROM product
          ORDER BY
            CASE
              WHEN LOWER(product_name) LIKE '%corrugated%' AND LOWER(product_name) LIKE '%box%' THEN 0
              WHEN LOWER(product_name) LIKE '%corugated%' AND LOWER(product_name) LIKE '%box%' THEN 0
              WHEN LOWER(product_name) LIKE '%pallet%' OR LOWER(product_name) LIKE '%pellet%' THEN 1
              ELSE 2
            END,
            product_name ASC
        ";
        $result3 = mysqli_query($con, $sql);
        $galleryIndex = 0;

        while ($row = mysqli_fetch_array($result3)) {
          $product_name = $row['product_name'];
          $new_name = str_replace('-', ' ', $product_name);
          $image_alt = trim((string) ($row['image_alt'] ?? ''));
          if ($image_alt === '') {
            $image_alt = $new_name;
          }
          $images222 = array_filter(array_map('trim', explode(",", (string) $row['image1'])));
          $image1 = !empty($images222) ? reset($images222) : '';
          $slug_path = ltrim((string) $row['slug_url'], '/');
          $image_src = $image1 !== '' ? './product/images/' . $image1 : 'assets/imgs/logos/images.jpg';
          $delay = ($galleryIndex % 6) * 70;
          $galleryIndex++;
          ?>
          <a class="home-product-card" href="<?= htmlspecialchars(skn_site_url('product-details-' . $slug_path)) ?>"
            style="--gallery-delay: <?= (int) $delay ?>ms;">
            <figure>
              <img src="<?= htmlspecialchars($image_src) ?>" alt="<?= htmlspecialchars($image_alt) ?>">
            </figure>
            <div class="home-product-card__body">
              <h4><?= htmlspecialchars($new_name) ?></h4>
              <div>
                <small>Explore Product</small>
                <i class="fa-solid fa-arrow-right"></i>
              </div>
            </div>
          </a>
        <?php } ?>
        <a class="home-product-poster" href="<?= htmlspecialchars(skn_site_url('products')) ?>" aria-label="Show all products">
          <img src="assets/imgs/homepage/all-products-poster-v2.png" width="1536" height="1024"
            alt="Packaging for every possibility. Boxes, pallets, films and tapes. Show all products.">
        </a>
      </div>
    </div>
  </section>
  <!--VEDIO-->

  <section class="ved company-profile-section">

    <div class="container-fluid company-profile-section__inner">
      <div class="company-profile-section__grid">
        <div class="company-profile-section__media reveal-slide reveal-slide--left">
          <div class="company-profile-section__image-card">
            <img src="assets/imgs/homepage/about-skn.png" alt="Industrial packaging pallets at SKN Industries">
            <div class="company-profile-section__image-copy">
              <strong>From Packaging Today to a Better Tomorrow</strong>
              <span>Sustainable Packaging Solutions</span>
            </div>
          </div>
        </div>
        <div class="vedio-div company-profile-section__content reveal-slide reveal-slide--right">
          <div class="company-profile-section__copy">
            <span>About SKN</span>
            <h3 class="text-uppercase">Company <span>Profile</span></h3>
            <p>Skn industries is one of the leading manufacturers of corrugated boxes, shippers, heavy duty corrugation.
              Customize boxes with solutions, Wooden Boxes, Pallets, Carates, All type of packing films, LD bags and
              Supplier of good quality of HDPE bags and films PP Straps, PET Straps, etc.</p>
            <a class="company-profile-section__btn" href="about">Read More <i
                class="fa-solid fa-arrow-right"></i></a>
          </div>
          <div class="company-profile-section__features">
            <div>
              <i class="fa-solid fa-award"></i>
              <span><strong>Quality Manufacturing</strong><small>Consistent & Reliable</small></span>
            </div>
            <div>
              <i class="fa-solid fa-box-open"></i>
              <span><strong>Wide Product Range</strong><small>Customised Solutions</small></span>
            </div>
            <div>
              <i class="fa-solid fa-users"></i>
              <span><strong>Trusted by Industries</strong><small>Building Long-Term Relationships</small></span>
            </div>
          </div>
          <div class="company-profile-section__stats">
            <div>
              <i class="fa-solid fa-industry"></i>
              <span><strong>4000 MT</strong><small>Production Capacity / Month</small></span>
            </div>
            <div>
              <i class="fa-solid fa-building"></i>
              <span><strong>1,50,000</strong><small>sq. ft. Plant Area</small></span>
            </div>
            <div>
              <i class="fa-solid fa-warehouse"></i>
              <span><strong>450k</strong><small>sq. ft. Production & Storage</small></span>
            </div>
            <div>
              <i class="fa-solid fa-calendar-check"></i>
              <span><strong>2013</strong><small>Year of Establishment</small></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--CERTIFICATIONS-->

  <section class="home-certifications" aria-labelledby="home-certifications-title">
    <div class="home-certifications__inner">
      <div class="home-certifications__heading">
        <span>OUR</span>
        <h2 id="home-certifications-title">CERTIFI<span>CATIONS</span></h2>
        <p>Our commitment to quality, safety and sustainability is backed by globally recognized certifications.</p>
      </div>

      <div class="home-certifications__grid">
        <article class="home-certifications__card">
          <div class="home-certifications__seal home-certifications__seal--iso">ISO</div>
          <div>
            <h3>ISO 9001 : 2015</h3>
            <p>Quality Management Systems</p>
          </div>
          <i class="fa-solid fa-chevron-right"></i>
        </article>

        <article class="home-certifications__card">
          <div class="home-certifications__seal home-certifications__seal--iso">ISO</div>
          <div>
            <h3>ISO 14001 : 2015</h3>
            <p>Environmental Management Systems</p>
          </div>
          <i class="fa-solid fa-chevron-right"></i>
        </article>

        <article class="home-certifications__card">
          <div class="home-certifications__seal home-certifications__seal--iso">ISO</div>
          <div>
            <h3>ISO 45001 : 2018</h3>
            <p>Occupational Health & Safety Management</p>
          </div>
          <i class="fa-solid fa-chevron-right"></i>
        </article>

        <article class="home-certifications__card">
          <div class="home-certifications__seal home-certifications__seal--leaf">
            <i class="fa-solid fa-leaf"></i>
          </div>
          <div>
            <h3>RoHS Compliance</h3>
            <p>Restriction of Hazardous Substances</p>
          </div>
          <i class="fa-solid fa-chevron-right"></i>
        </article>

        <article class="home-certifications__card">
          <div class="home-certifications__seal home-certifications__seal--fsc">
            <i class="fa-solid fa-tree"></i>
          </div>
          <div>
            <h3>MIX FSC C00000</h3>
            <p>Responsible Forestry Certification</p>
          </div>
          <i class="fa-solid fa-chevron-right"></i>
        </article>

        <article class="home-certifications__card">
          <div class="home-certifications__seal home-certifications__seal--iso">ISO</div>
          <div>
            <h3>ISO 22000 : 2018</h3>
            <p>Food Safety Management Systems</p>
          </div>
          <i class="fa-solid fa-chevron-right"></i>
        </article>
      </div>

      <article class="home-certifications__un">
        <div class="home-certifications__un-icon">
          <i class="fa-solid fa-globe"></i>
        </div>
        <div>
          <h3>UN CERTIFICATION</h3>
          <strong>SEA AND AIR</strong>
          <p>Our packaging solutions meet UN standards for safe and reliable global transportation.</p>
        </div>
        <div class="home-certifications__map" aria-hidden="true"></div>
        <i class="fa-solid fa-chevron-right"></i>
      </article>
    </div>
  </section>

  <!--HAPPY-->

  <section class="home-testimonials" aria-labelledby="home-testimonials-title">
    <div class="home-testimonials__inner">
      <div class="home-testimonials__intro">
        <span class="home-testimonials__eyebrow">WHAT PEOPLE SAY</span>
        <h2 id="home-testimonials-title">HAPPY <span>CUSTOMERS</span></h2>
        <p>
          SKN Packaging has been guiding thousands of businesses all over the world for the achievement of their goal
          towards being a brand through innovative packaging options. Here's what our valued customers say about their
          experience with us.
        </p>

        <div class="home-testimonials__stats" aria-label="Customer satisfaction highlights">
          <div>
            <span class="home-testimonials__stat-icon"><i class="fa-solid fa-users"></i></span>
            <strong>1000+</strong>
            <small>Satisfied Clients</small>
          </div>
          <div>
            <span class="home-testimonials__stat-icon"><i class="fa-solid fa-star"></i></span>
            <strong>4.8/5</strong>
            <small>Average Rating</small>
          </div>
          <div>
            <span class="home-testimonials__stat-icon"><i class="fa-solid fa-message"></i></span>
            <strong>15+</strong>
            <small>Countries Served</small>
          </div>
        </div>

      </div>

      <div class="home-testimonials__featured" aria-live="polite">
        <div class="home-testimonials__quote-card">
          <div class="home-testimonials__person">
            <strong id="testimonial-featured-name">Radhika Mishra</strong>
          </div>
          <div class="home-testimonials__stars" id="testimonial-featured-stars" aria-label="5 star rating"></div>
          <p id="testimonial-featured-quote">
            "Working with SKN Packaging has been a fantastic experience. Their corrugated boxes are designed with
            precision, and their shipping solutions are second to none. I'm excited to continue working with them for
            all
            of my packaging needs."
          </p>
          <span class="home-testimonials__quote-mark" aria-hidden="true">&rdquo;</span>
        </div>
      </div>

      <div class="home-testimonials__side-list" id="testimonial-side-list" aria-label="More testimonials"></div>

      <div class="home-testimonials__mobile-controls">
        <div class="home-testimonials__controls" aria-label="Testimonial controls">
          <button class="home-testimonials__nav home-testimonials__nav--prev" type="button"
            aria-label="Previous testimonial">
            <i class="fa-solid fa-arrow-left"></i>
          </button>
          <button class="home-testimonials__nav home-testimonials__nav--next" type="button"
            aria-label="Next testimonial">
            <i class="fa-solid fa-arrow-right"></i>
          </button>
        </div>
        <div class="home-testimonials__dots" id="testimonial-dots" aria-label="Testimonial pagination"></div>
      </div>
    </div>
  </section>

  <!--WHY SKN-->

  <section class="home-difference" aria-labelledby="home-difference-title">
    <div class="home-difference__inner">
      <div class="home-difference__left">
        <span class="home-difference__eyebrow">WHY CHOOSE US</span>
        <h2 id="home-difference-title">What makes <span>SKN different?</span></h2>
        <p>
          Offering highest level of precision for boxes used in Automatic packing machines, whereby our box quality
          ensures smooth and optimum speed of automatic packing lines. Lowest employee turnaround, technically qualified
          manpower in production, quality assurance and maintenance team ensuring right quality in time every time.
        </p>

        <div class="home-difference__cards">
          <article>
            <i class="fa-solid fa-industry"></i>
            <span>01</span>
            <h3>Advanced European Machine Technology</h3>
            <p>Made in Europe machine technology, put to use for manufacturing corrugated boxes.</p>
          </article>
          <article>
            <i class="fa-solid fa-coins"></i>
            <span>02</span>
            <h3>Significant Cost Savings</h3>
            <p>Saved Rs. 17 million for 5 customers last year by just value re-engineering.</p>
          </article>
          <article>
            <i class="fa-solid fa-dolly"></i>
            <span>03</span>
            <h3>24x6 Production Operations</h3>
            <p>24x6 days production operation to meet all urgencies and timely delivery.</p>
          </article>
          <article>
            <i class="fa-solid fa-stopwatch"></i>
            <span>04</span>
            <h3>Wide Supply Coverage</h3>
            <p>Covering distance of 1700 Kms to supply boxes ensuring right quality every time.</p>
          </article>
        </div>
      </div>

      <div class="home-difference__right">
        <span class="home-difference__eyebrow">OUR PERFORMANCE</span>
        <h2>Key <span>Highlights</span></h2>
        <p>Delivering value with speed, scale and reliability.</p>

        <div class="home-difference__metrics">
          <article>
            <i class="fa-solid fa-bolt"></i>
            <div>
              <h3>RESPONSE TIME</h3>
              <p>Reply to customer Inquiry</p>
            </div>
            <strong>Instant</strong>
            <span><i class="fa-solid fa-arrow-right"></i></span>
          </article>
          <article>
            <i class="fa-solid fa-truck"></i>
            <div>
              <h3>SERVICES</h3>
              <p>GPS enabled Trucks</p>
            </div>
            <strong>150+ Trucks</strong>
            <span><i class="fa-solid fa-arrow-right"></i></span>
          </article>
          <article>
            <i class="fa-solid fa-clock"></i>
            <div>
              <h3>DELIVERY TIME</h3>
              <p>Turnaround Time Comparison</p>
            </div>
            <strong>Delivery in 14 days</strong>
            <span><i class="fa-solid fa-arrow-right"></i></span>
          </article>
          <article>
            <i class="fa-solid fa-coins"></i>
            <div>
              <h3>PRICE</h3>
              <p>Comparison with General Market</p>
            </div>
            <strong>60% Lower From Market</strong>
            <span><i class="fa-solid fa-arrow-right"></i></span>
          </article>
          <article>
            <i class="fa-solid fa-users"></i>
            <div>
              <h3>CUSTOMER RETENTION</h3>
              <p>Customer Retention Rate</p>
            </div>
            <strong>90% Retention Rate</strong>
            <span><i class="fa-solid fa-arrow-right"></i></span>
          </article>
        </div>
      </div>
    </div>
  </section>

  <!--INDUSTRY-->
  <div class="in-bg">
    <div class="container-fluid py-0 i-bg my-0">
      <div class="row">
        <div class="col-lg-5 mr-2">
          <img src="assets/imgs/creative2/2-image (3).png" alt="skn industries" width="95%" class="ind-img">
        </div>
        <div class="col-lg-7 justify-content-center py-5">
          <h3> SOURCE OF INDUSTRIAL SUPPLIES</h3>
          <p>


            SKN Industries is proud to be a leading manufacturer and supplier of comprehensive packaging solutions
            tailored for industrial needs. With over a decade of experience, we specialize in producing high-quality
            corrugated boxes, shippers, and heavy-duty corrugation products. Our expertise extends to offering a full
            range of customized packaging solutions, including wooden boxes, pallets, crates, packing films, and LD
            bags.

            In addition to these core offerings, we provide durable HDPE bags and films, PP straps, PET straps, angle
            and edge protectors, as well as all types of lashing straps, container stuffing products, and rust
            preventive solutions (VCI).



            Our state-of-the-art production facility, with a capacity of 4000 MT per month, is equipped with the latest
            European corrugation lines and box-making machines. We are committed to staying ahead of industry standards
            by continuously investing in advanced tools, technology, and skilled personnel to deliver the highest
            quality packaging solutions.



            SKN Industries is your trusted partner in industrial packaging, offering innovative, reliable, and
            customized solutions that meet the most demanding packaging challenges. Let us help you safeguard your
            products with packaging that reflects our commitment to excellence.
          </p>
        </div>
      </div>
    </div>
  </div>


  <!--PARTNERS-->

  <section class="partners">
    <div class="partners__inner">
      <div class="partners__heading">
        <span>Network</span>
        <h3>Our Trusted Partners</h3>
        <p>Businesses that rely on SKN Industries for dependable packaging support.</p>
      </div>

      <div class="partners__grid">
        <?php
        include "./admin/config/db.php";
        $select = "SELECT * FROM partner ORDER BY CASE WHEN sort_order > 0 THEN 0 ELSE 1 END, sort_order ASC, id ASC";
        $row = mysqli_query($con, $select);
        while ($print = mysqli_fetch_assoc($row)) {
          ?>
          <div class="partner-card">
            <img src="./admin/home/<?= $print['image'] ?>" alt="SKN Industries partner" />
          </div>
          <?php
        } ?>
      </div>
    </div>
  </section>


  <!--CUSTOMER-->
  <!-- <div class="c-bg">
    <div class="container py-2">
      <div class="row">
        <div class="col-lg-3">
          <div>
            <h4 class="py-2">New Customer?<br> Submit your enquiry now. It's quick and simple. Get in touch for a
              personalized experience tailored to your packaging needs.</h4>

            <div class="py-3" style="color: #000 !important;">
             
              <button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#exampleModalCenter">
                Send Inquiry
              </button>
            </div>

           
          </div>
        </div>
        <div class="col-lg-5">

          <h4 class="align-items-center pb-2" style="margin-left:20px">Enquiry Benefits:</h4>
          <ul>


            <li>Receive personalized packaging solutions tailored to your needs</li>
            <li>Benefit from customized, innovative designs that enhance product safety, sustainability, and aesthetics.
            </li>
            <li> Save time with quick and efficient responses from our team</li>
            <li>Enjoy dedicated customer service, ensuring smooth communication and timely assistance at every stage.
            </li>
            <li> Enjoy a seamless process from enquiry to delivery</li>
            <li>Get guidance from our experienced team to help you choose the best packaging solutions for your
              business.</li>

          </ul>


        </div>
        <div class="col-lg-4">
          <img src="assets/imgs/creative2/WhatsApp-Image-2024-09-30-at-11.png" alt="skn industries" width="80%">
        </div>
      </div>
    </div>
  </div> -->

  <!--=========== why choose us ================-->
  <section class="whychoose-ussection overflow-hidden">
    <div class="container overflow-hidden">

      <div class="row d-flex">
        <div class="col-lg-5 col-md-5">
          <div style="height: 100%;">
            <div class="why-chooseeee45">

              <div class="common-headings1">
                <h2 class="fw-bold" style="color: #fff;">Why Choose Us</h3>
              </div>

              <div class="py-1">
                <p class="textwhite font-size4" style="color: white !important;">Skn industries is one of the leading
                  manufacturers of corrugated boxes, shippers, heavy duty corrugation. Customize boxes with solutions,
                  Wooden Boxes, Pallets, Carates, All type of packing films, LD bags and Supplier of good quality
                  Packaging Tools
                </p>
              </div>
              <div class="py-1">
                <div class="contact-in">
                  <p> <i class="fa-solid fa-envelope"></i></p>
                  <a href="sknsales2@gmail.com">
                    sknsales2@gmail.com</a>
                </div>

                <div class="contact-in">
                  <p> <i class="fa-solid fa-phone"></i></p>

                  <a href="tel:919990623421">+91 9990623421 </a>
                  <a href="tel:919540509711">+91 9540509711</a>
                  <!--<a href="tel:09711616473">09711616473</a>-->
                </div>
                <div class="contact-in ">
                  <p> <i class="fa-solid fa-street-view"></i></p>
                  <a href="#" style="text-decoration: none;">
                    Greater Noida Plant: Plot No. 133A, Village Sakipur, Greater Noida, Gautam Buddha Nagar, Uttar Pradesh 201306 .

                  </a>
                </div>

                <div class="contact-in ">
                  <p> <i class="fa-solid fa-street-view"></i></p>
                  <a href="#" style="text-decoration: none;">
                    Rudrapur Plant: Jafarpur, PO-Khanpur-1, Distt.-Udham Singh Nagar, Uttrakhand-263153
                  </a>
                </div>

              </div>
            </div>

          </div>
        </div>

        <div class="col-lg-7 col-md-7">
          <div class="why-choose-content row">
            <div class="col-lg-12 col-md-12">
              <div class="content-points">
                <div>
                  <p><i class="fa-solid fa-check"></i></p>
                  <h5 class="mb-0">Committed to Quality</h5>
                </div>
              </div>
            </div>
            <div class="col-lg-12 col-md-12">
              <div class="content-points">
                <div>
                  <p><i class="fa-solid fa-check"></i></p>
                  <h5 class="mb-0">Customer satisfaction is our prime objective.</h5>
                </div>
              </div>
            </div>
            <div class="col-lg-12 col-md-12">
              <div class="content-points">
                <div>
                  <p><i class="fa-solid fa-check"></i></p>
                  <h5 class="mb-0">In house R&D Lab helps us in bringing innovation & reliability to our products.</h5>
                </div>
              </div>
            </div>
            <div class="col-lg-12 col-md-12">
              <div class="content-points">
                <div>
                  <p><i class="fa-solid fa-check"></i></p>
                  <h5 class="mb-0"> Wide product range available under one roof.</h5>
                </div>
              </div>
            </div>


            <div class="col-lg-12 col-md-12">
              <div class="content-points">
                <div>
                  <p><i class="fa-solid fa-check"></i></p>
                  <h5 class="mb-0">"30 years of hard core knowledge."</h5>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!--PRIORITY-->

  <!-- <div class="container-fluid">
    <div>

      <h3 class="title">OUR PRIORITY : PRODUCT QUALITY</h3>
      <div class="t-border"></div>
      <p class="q-head grey"><i>"SKN Industries brings you the best product quality in the market"</i></p>
    </div>

    <div class="container-fluid">
      <div class="row g-3">
        <div class="col-lg-4 o-text">
          <img src="assets/imgs/creatives/durable-stock-1.jpg" alt="skn industries" class="img-blur" width="100%">
          <div class="overlay-text1">
            <h4>Durable Stock</h5>
              <h6>Customized Stock adjustments to handle your productâ€™s weight.</h6>
          </div>
        </div>
        <div class="col-lg-4 o-text">
          <img src="assets/imgs/creatives/pricise-sizing.jpg" alt="skn industries" class="img-blur" width="100%">
          <div class="overlay-text1">
            <h4>Precise Sizing</h>
              <h6>Latest Tools and Machinery giving us the ability to achieve perfection.</h6>
          </div>
        </div>
        <div class="col-lg-4 o-text">
          <img src="assets/imgs/creatives/Accurate-Color.jpg" alt="skn industries" class="img-blur" width="100%">
          <div class="overlay-text1">
            <h4>Accurate Color</h>
              <h6>Digital Color Assessment System to ensure color accuracy.</h6>
          </div>
        </div>
      </div>
      <div class="row g-3">
        <div class="col-lg-4 o-text">
          <img src="assets/imgs/creatives/Lively-Printing-1.jpg" alt="skn industries" class="img-blur" width="100%">
          <div class="overlay-text1">
            <h4>Lively Printing</h>
              <h6>High-end digital printing making your products stand out.</h6>
          </div>
        </div>
        <div class="col-lg-4 o-text">
          <img src="assets/imgs/creatives/Attention-to-detail.jpg" alt="skn industries" class="img-blur" width="100%">
          <div class="overlay-text1">
            <h4>Attention to detail</h>
              <h6>Totally customized solutions tailored for your brandâ€™s uniqueness.</h6>
          </div>
        </div>
        <div class="col-lg-4 o-text">
          <img src="assets/imgs/creatives/premium-outlook-1.jpg" alt="skn industries" class="img-blur" width="100%">
          <div class="overlay-text1">
            <h4>Premium Outlook</h4>
            <h6>Top-notch material & Finishing, giving premium feel to your product.</h6>
          </div>
        </div>
      </div>

    </div>
  </div> -->



  <!--FAQ-->

  <section class="home-faq" aria-labelledby="home-faq-title">
    <div class="home-faq__inner">
      <div class="home-faq__content">
        <span class="home-faq__eyebrow">FAQ</span>
        <h2 id="home-faq-title">Frequently Asked <span>Questions</span></h2>
        <p>Find quick answers to the most common questions about our products, services and processes.</p>

        <div class="accordion home-faq__accordion" id="accordionFlushExample">
          <div class="accordion-item">
            <h3 class="accordion-header" id="flush-headingOne">
              <button class="accordion-button" type="button" data-bs-toggle="collapse"
                data-bs-target="#flush-collapseOne" aria-expanded="true" aria-controls="flush-collapseOne">
                <span>01</span>
                <strong>How does corrugated packaging help my business?</strong>
              </button>
            </h3>
            <div id="flush-collapseOne" class="accordion-collapse collapse show" aria-labelledby="flush-headingOne"
              data-bs-parent="#accordionFlushExample">
              <div class="accordion-body">
                Corrugated packaging provides excellent strength, durability and cost-effectiveness. It protects your
                products during storage and transportation, reduces damage, and can be customized as per your branding
                needs.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header" id="flush-headingTwo">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                <span>02</span>
                <strong>What types of packaging do you offer?</strong>
              </button>
            </h3>
            <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo"
              data-bs-parent="#accordionFlushExample">
              <div class="accordion-body">
                We offer corrugated boxes, wooden pallets, plywood boxes, packaging films, straps, edge protectors and
                customized industrial packaging solutions.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header" id="flush-headingThree">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                <span>03</span>
                <strong>Can I get customized boxes with my logo?</strong>
              </button>
            </h3>
            <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree"
              data-bs-parent="#accordionFlushExample">
              <div class="accordion-body">
                Yes, we provide customized box sizes, printing, logo placement and branding support based on your
                product
                and shipping requirements.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header" id="flush-headingFour">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
                <span>04</span>
                <strong>What is the minimum order quantity (MOQ)?</strong>
              </button>
            </h3>
            <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="flush-headingFour"
              data-bs-parent="#accordionFlushExample">
              <div class="accordion-body">
                MOQ depends on the packaging type, size, print requirement and material specification. Our team can
                guide
                you after reviewing your product details.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header" id="flush-headingFive">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#flush-collapseFive" aria-expanded="false" aria-controls="flush-collapseFive">
                <span>05</span>
                <strong>Do you provide pan India or international shipping?</strong>
              </button>
            </h3>
            <div id="flush-collapseFive" class="accordion-collapse collapse" aria-labelledby="flush-headingFive"
              data-bs-parent="#accordionFlushExample">
              <div class="accordion-body">
                Yes, we serve pan India requirements and can support export-oriented packaging needs depending on
                volume,
                destination and product handling requirements.
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="home-faq__form-panel">
        <span class="home-faq__eyebrow">GET IN TOUCH</span>
        <h2>Didn't find answer of your <span>question?</span></h2>
        <p>Fill out the form and our team will get back to you shortly.</p>

        <form class="home-faq__form" action="sendRasieenquery.php" method="post">
<?php skn_form_token_field(); ?>
          <div style="display:none;">
            <input type="text" name="hidden_input" tabindex="-1" autocomplete="off">
          </div>

          <label class="home-faq__field" for="inputName3">
            <i class="fa-regular fa-user"></i>
            <input type="text" id="inputName3" placeholder="Full Name *" required name="name">
          </label>

          <label class="home-faq__field" for="inputEmail3">
            <i class="fa-regular fa-envelope"></i>
            <input type="email" id="inputEmail3" placeholder="Email Address *" required name="email">
          </label>

          <label class="home-faq__field" for="inputPhone3">
            <i class="fa-solid fa-phone"></i>
            <input type="tel" id="inputPhone3" placeholder="Phone Number *" required name="phone">
          </label>

          <label class="home-faq__field" for="inputCompany3">
            <i class="fa-regular fa-building"></i>
            <input type="text" id="inputCompany3" placeholder="Company Name" name="company">
          </label>

          <label class="home-faq__field home-faq__field--textarea" for="inputQuestion3">
            <i class="fa-regular fa-message"></i>
            <textarea id="inputQuestion3" placeholder="Your Question *" required name="question"></textarea>
          </label>

          <div class="home-faq__recaptcha" id="index-query-recaptcha"></div>

          <button class="home-faq__submit" type="submit">
            <span>Submit Your Query</span>
            <i class="fa-solid fa-arrow-right"></i>
          </button>
        </form>

        <div class="home-faq__help-art" aria-hidden="true">
          <div class="home-faq__bubble home-faq__bubble--one"><span></span><span></span><span></span></div>
          <div class="home-faq__bubble home-faq__bubble--two"><span></span><span></span><span></span></div>
          <strong>We're<br>Here to Help!</strong>
        </div>
      </div>
    </div>
  </section>

  <!--BLOGPOST-->
  <section class="home-blogs" aria-labelledby="home-blogs-title">
    <div class="home-blogs__inner">
      <div class="home-blogs__heading">
        <div>
          <span class="home-blogs__eyebrow">Blog</span>
          <h2 id="home-blogs-title">Latest From <span>SKN</span></h2>
          <p>Explore the latest trends, insights and updates from the world of corrugated packaging.</p>
        </div>
        <a class="home-blogs__all" href="blogs">
          View All Blogs
          <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>

      <?php
      include "./admin/config/db.php";

      $blog_categories = ['Packaging Insights', 'Product Knowledge', 'Sustainability', 'Industry Guide'];
      $blogs = [];
      $sql = "SELECT * FROM blog ORDER BY id DESC LIMIT 4";
      $query123 = mysqli_query($con, $sql);

      if ($query123) {
        while ($row = mysqli_fetch_array($query123)) {
          $blogs[] = $row;
        }
      }

      function skn_blog_excerpt($text, $length = 145)
      {
        $clean_text = trim(strip_tags((string) $text));
        if (strlen($clean_text) <= $length) {
          return $clean_text;
        }
        return substr($clean_text, 0, $length) . '...';
      }

      function skn_blog_date($date)
      {
        $timestamp = strtotime((string) $date);
        if ($timestamp) {
          return date('M d, Y', $timestamp);
        }
        return htmlspecialchars((string) $date);
      }
      ?>

      <?php if (!empty($blogs)) { ?>
        <?php
        $featured_blog = $blogs[0];
        $featured_title = htmlspecialchars($featured_blog['title']);
        $featured_url = 'blog-detail-' . str_replace(' ', '-', $featured_blog['title']);
        $featured_img = './blog/images/' . htmlspecialchars($featured_blog['image']);
        ?>
        <div class="home-blogs__layout">
          <article class="home-blog-featured">
            <a class="home-blog-featured__media" href="<?php echo $featured_url; ?>">
              <img src="<?php echo $featured_img; ?>" alt="<?php echo $featured_title; ?>">
              <span>Featured</span>
            </a>
            <div class="home-blog-featured__body">
              <div class="home-blog-meta">
                <strong><?php echo $blog_categories[0]; ?></strong>
                <small><?php echo skn_blog_date($featured_blog['date']); ?></small>
              </div>
              <h3><?php echo $featured_title; ?></h3>
              <p><?php echo htmlspecialchars(skn_blog_excerpt($featured_blog['description'], 180)); ?></p>
              <a class="home-blog-read" href="<?php echo $featured_url; ?>">
                Read More
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </article>

          <?php $side_blogs = array_slice($blogs, 1, 3); ?>
          <?php if (!empty($side_blogs)) { ?>
            <div class="home-blogs__list" aria-label="Latest blog highlights">
              <div class="home-blogs__track">
                <?php for ($loop = 0; $loop < 2; $loop++) { ?>
                  <div class="home-blogs__stack" aria-hidden="<?php echo $loop === 1 ? 'true' : 'false'; ?>">
                    <?php foreach ($side_blogs as $index => $blog) {
                      $blog_title = htmlspecialchars($blog['title']);
                      $blog_url = 'blog-detail-' . str_replace(' ', '-', $blog['title']);
                      $blog_img = './blog/images/' . htmlspecialchars($blog['image']);
                      $category = $blog_categories[$index + 1] ?? 'SKN Updates';
                      $duplicate_tab = $loop === 1 ? ' tabindex="-1"' : '';
                      ?>
                      <article class="home-blog-list-card">
                        <a class="home-blog-list-card__media" href="<?php echo $blog_url; ?>" <?php echo $duplicate_tab; ?>>
                          <img src="<?php echo $blog_img; ?>" alt="<?php echo $blog_title; ?>">
                        </a>
                        <div class="home-blog-list-card__content">
                          <div class="home-blog-meta">
                            <strong><?php echo $category; ?></strong>
                            <small><?php echo skn_blog_date($blog['date']); ?></small>
                          </div>
                          <h3><?php echo $blog_title; ?></h3>
                          <p><?php echo htmlspecialchars(skn_blog_excerpt($blog['description'], 118)); ?></p>
                        </div>
                        <a class="home-blog-list-card__arrow" href="<?php echo $blog_url; ?>"
                          aria-label="Read <?php echo $blog_title; ?>" <?php echo $duplicate_tab; ?>>
                          <i class="fa-solid fa-arrow-right"></i>
                        </a>
                      </article>
                    <?php } ?>
                  </div>
                <?php } ?>
              </div>
            </div>
          <?php } ?>
        </div>
      <?php } else { ?>
        <div class="home-blogs__empty">Latest updates will be available soon.</div>
      <?php } ?>
    </div>
  </section>




  <?php require __DIR__ . '/includes/instagram-gallery.php'; ?>

  <!--slider 1-->



  <section class="slider-2 pb-3 container-fluid">
    <div class="row">
      <div>
        <h3 class="title">OUR CUSTOMERS</h3>
        <div class="t-border"></div>
      </div>
      <!-- Swiper -->
      <div class="swiper mySwiper10">
        <div class="swiper-wrapper">
          <?php
          include "./admin/config/db.php";
          $select = "SELECT * FROM customer ORDER BY CASE WHEN sort_order > 0 THEN 0 ELSE 1 END, sort_order ASC, id ASC";
          $row = mysqli_query($con, $select);
          while ($print = mysqli_fetch_assoc($row)) {
            ?>
            <div class="swiper-slide">
              <div>
                <img src="./admin/home/<?= $print['image'] ?>" alt="skn industries" srcset="" width="50%" class="s-img">
              </div>
            </div>

            <?php
          } ?>
        </div>
      </div>
    </div>
  </section>

  <?php include 'includes/footer.php' ?>

  <!-- Enquiry Modal -->
  <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius:10px; overflow:hidden; box-shadow:0px 0px 10px rgba(0,0,0,0.2);">
        <div class="modal-header" style="background:#2A3695; color:#fff; padding:10px 15px;">
          <h5 class="modal-title" style="font-weight:600;">Enquiry Form</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background:white; color:#2A3695; border-radius:50%; width:32px; height:32px;
              text-align:center; border:1px solid white; font-size:22px; line-height:18px;
              display:flex; justify-content:center; align-items:center; cursor:pointer;"
            onmouseover="this.style.background='#fff'; this.style.color='#2A3695';"
            onmouseout="this.style.background='white'; this.style.color='#2A3695';">
            ï¿½ï¿½
          </button>
        </div>
        <div class="modal-body" style="background:#f5f6f7; padding:18px 20px;">
          <form style="border:1px dashed #2A3695; padding:18px 20px; border-radius:8px; background:white;"
            action="mail-enquery.php" method="post">
<?php skn_form_token_field(); ?>
            <div style="display:none;">
              <input type="text" name="hidden_input">
            </div>
            <div style="display:flex; gap:20px;">
              <div style="flex:1;">
                <label style="font-weight:600;">Full Name</label>
                <input type="text" class="form-control" placeholder="Enter Your Full Name" name="name" required>
              </div>
              <div style="flex:1;">
                <label style="font-weight:600;">Email</label>
                <input type="email" class="form-control" placeholder="Enter Your Email" name="email" required>
              </div>
            </div>
            <div style="margin-top:12px;">
              <label style="font-weight:600;">Phone</label>
              <input type="text" class="form-control" placeholder="Enter Your Phone" name="phone" required>
            </div>
            <div style="display:flex; gap:20px; margin-top:12px;">
              <div style="flex:1;">
                <label style="font-weight:600;">Company</label>
                <input type="text" class="form-control" placeholder="Company" name="company" required>
              </div>
              <div style="flex:1;">
                <label style="font-weight:600;">State</label>
                <input type="text" class="form-control" placeholder="State" name="state" required>
              </div>
            </div>
            <div style="margin-top:12px;">
              <label style="font-weight:600;">Message</label>
              <textarea class="form-control" rows="3" placeholder="Type Here..." name="msg"></textarea>
            </div>
            <div style="margin-top:12px;">
              <div class="product-recaptcha" id="index-modal-recaptcha"
                data-sitekey="<?php echo htmlspecialchars(RECAPTCHA_SITE_KEY, ENT_QUOTES); ?>"></div>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:18px;">
              <button type="button" data-dismiss="modal" style="padding:7px 18px; border-radius:5px; border:1px solid #2A3695; background:white; color:#2A3695;
                  font-weight:500; transition:0.3s; cursor:pointer;"
                onmouseover="this.style.background='#2A3695'; this.style.color='white';"
                onmouseout="this.style.background='white'; this.style.color='#2A3695';">
                Close
              </button>
              <button type="submit" name="submit"
                style="padding:7px 18px; border-radius:5px; background:#2A3695; color:#fff; font-weight:500; cursor:pointer;">
                Send
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    window.indexQueryRecaptchaWidgetId = null;
    window.indexModalRecaptchaWidgetId = null;
    window.onIndexRecaptchaLoad = function () {
      if (typeof grecaptcha === 'undefined') return;
      if (window.indexQueryRecaptchaWidgetId === null) {
        window.indexQueryRecaptchaWidgetId = grecaptcha.render('index-query-recaptcha', {
          sitekey: '<?php echo htmlspecialchars(RECAPTCHA_SITE_KEY, ENT_QUOTES); ?>'
        });
      }
    };
    $(document).on('shown.bs.modal', '#exampleModalCenter', function () {
      if (typeof grecaptcha === 'undefined') return;
      var el = document.getElementById('index-modal-recaptcha');
      if (!el) return;
      if (!el.dataset.widgetId) {
        el.dataset.widgetId = grecaptcha.render(el.id, { sitekey: el.dataset.sitekey });
      } else {
        grecaptcha.reset(parseInt(el.dataset.widgetId, 10));
      }
    });
  </script>
  <script src="https://www.google.com/recaptcha/api.js?onload=onIndexRecaptchaLoad&render=explicit" async
    defer></script>



  <script>
    $(document).ready(function () {
      $("#toggle").click(function () {
        $(".main").toggleClass("open");
      });
    });

    $(document).ready(function () {
      $(".closebtn").click(function () {
        $(".main").removeClass("open");
      });
    });
  </script>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var animatedItems = document.querySelectorAll([
        '.industry-bg',
        '.sol-card',
        '.home-product-gallery__heading',
        '.home-product-card',
        '.company-profile-section__media',
        '.company-profile-section__content',
        '.company-profile-section__stats',
        '.home-difference__left',
        '.home-difference__right',
        '.home-difference__cards article',
        '.home-difference__metrics article',
        '.partners__heading',
        '.partner-card',
        '.home-testimonials__intro',
        '.home-testimonials__featured',
        '.home-testimonials__mini-card',
        '.home-certifications__heading',
        '.home-certifications__card',
        '.home-certifications__un',
        '.home-faq__content',
        '.home-faq__accordion .accordion-item',
        '.home-faq__form-panel',
        '.home-blogs__heading',
        '.home-blog-featured',
        '.home-blog-list-card'
      ].join(','));

      if (!animatedItems.length) {
        return;
      }

      animatedItems.forEach(function (item, index) {
        item.classList.add('scroll-animate');
        item.style.setProperty('--scroll-delay', (index % 6) * 70 + 'ms');
      });

      if (!('IntersectionObserver' in window)) {
        animatedItems.forEach(function (item) {
          item.classList.add('is-visible');
        });
        return;
      }

      var scrollObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
          } else {
            entry.target.classList.remove('is-visible');
          }
        });
      }, {
        threshold: 0.16,
        rootMargin: '0px 0px -60px 0px'
      });

      animatedItems.forEach(function (item) {
        scrollObserver.observe(item);
      });
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p"
    crossorigin="anonymous"></script>

  <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"
    integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
    integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"
    integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6"
    crossorigin="anonymous"></script>

  <!-- Swiper JS -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="script.js"></script>
  <script>
    var swiper = new Swiper(".mySwiper74", {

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
    });
  </script>

  <!-- Initialize Swiper -->
  <script>
    const progressCircle = document.querySelector(".autoplay-progress svg");
    const progressContent = document.querySelector(".autoplay-progress span");
    var swiper = new Swiper(".mySwiper", {
      spaceBetween: 30,
      centeredSlides: true,
      autoplay: {
        delay: 4000,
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

  <script>
    // mySwiper1
    var swiper = new Swiper(".mySwiper10", {
      spaceBetween: 10,
      speed: 2000,
      loop: true,
      autoplay: {
        delay: 0,
        disableOnInteraction: false,
      },
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      breakpoints: {
        320: {
          slidesPerView: 3,
        },
        640: {
          slidesPerView: 5,
        },
        768: {
          slidesPerView: 7,
        },
        1024: {
          slidesPerView: 9,
        },
      },
    });

  </script>
  <script>
    var swiper = new Swiper(".mySwiper1", {
      spaceBetween: 20,
      centeredSlides: true,
      autoplay: {
        delay: 1000,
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
      breakpoints: {
        640: {
          slidesPerView: 3,
        },
        768: {
          slidesPerView: 4,
        },
        1024: {
          slidesPerView: 7,
        },
      },
    });
  </script>

  <script>
    var swiper = new Swiper(".mySwiper2", {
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
    });
  </script>

  <script>
    var swiper = new Swiper(".mySwiper4", {
      spaceBetween: 30,
      centeredSlides: true,
      autoplay: {
        delay: 2000,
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
      breakpoints: {
        320: {
          slidesPerView: 3,
        },
        640: {
          slidesPerView: 5,
        },
        768: {
          slidesPerView: 7,
        },
        1024: {
          slidesPerView: 9,
        },
      },
    });
  </script>

  <script>
    (function () {
      const root = document.querySelector(".home-testimonials");

      if (!root) {
        return;
      }

      const testimonials = [
        {
          name: "Radhika Mishra",
          role: "Business Owner",
          quote: "Working with SKN Packaging has been a fantastic experience. Their corrugated boxes are designed with precision, and their shipping solutions are second to none. I'm excited to continue working with them for all of my packaging needs.",
          rating: 5
        },
        {
          name: "Priya Sharma",
          role: "Supply Chain Manager",
          quote: "Excellent product quality and timely delivery. SKN understands our requirements very well. Highly recommended!",
          rating: 5
        },
        {
          name: "Amit Verma",
          role: "Operations Head",
          quote: "Great quality, professional team and reliable service. SKN Packaging is our trusted partner.",
          rating: 5
        },
        {
          name: "Dhruv Sharma",
          role: "Procurement Lead",
          quote: "Thanks, SKN, for providing us with packaging solutions that balance design, durability and shipping reliability. Their team is responsive and easy to work with.",
          rating: 5
        }
      ];

      const featuredName = root.querySelector("#testimonial-featured-name");
      const featuredQuote = root.querySelector("#testimonial-featured-quote");
      const featuredStars = root.querySelector("#testimonial-featured-stars");
      const sideList = root.querySelector("#testimonial-side-list");
      const dots = root.querySelector("#testimonial-dots");
      const prevButton = root.querySelector(".home-testimonials__nav--prev");
      const nextButton = root.querySelector(".home-testimonials__nav--next");
      let activeIndex = 0;
      let autoSlideTimer;

      const starMarkup = (rating) =>
        Array.from({ length: rating }, () => '<i class="fa-solid fa-star" aria-hidden="true"></i>').join("");

      const render = () => {
        const active = testimonials[activeIndex];
        const sideItems = testimonials.filter((_, index) => index !== activeIndex).slice(0, 2);

        root.classList.add("is-changing");

        window.setTimeout(() => {
          featuredName.textContent = active.name;
          featuredQuote.textContent = `"${active.quote}"`;
          featuredStars.innerHTML = starMarkup(active.rating);

          sideList.innerHTML = sideItems.map((item) => `
            <article class="home-testimonials__mini-card">
              <div>
                <h3>${item.name}</h3>
                <div class="home-testimonials__stars" aria-label="${item.rating} star rating">${starMarkup(item.rating)}</div>
                <p>"${item.quote}"</p>
              </div>
              <span class="home-testimonials__quote-mark" aria-hidden="true">&ldquo;</span>
            </article>
          `).join("");

          dots.innerHTML = testimonials.map((item, index) => `
            <button class="${index === activeIndex ? "is-active" : ""}" type="button" aria-label="Show testimonial from ${item.name}" data-index="${index}"></button>
          `).join("");

          root.classList.remove("is-changing");
        }, 160);
      };

      const move = (direction) => {
        activeIndex = (activeIndex + direction + testimonials.length) % testimonials.length;
        render();
      };

      const startAutoSlide = () => {
        window.clearInterval(autoSlideTimer);
        autoSlideTimer = window.setInterval(() => move(1), 4500);
      };

      prevButton.addEventListener("click", () => {
        move(-1);
        startAutoSlide();
      });

      nextButton.addEventListener("click", () => {
        move(1);
        startAutoSlide();
      });

      root.addEventListener("mouseenter", () => window.clearInterval(autoSlideTimer));
      root.addEventListener("mouseleave", startAutoSlide);

      dots.addEventListener("click", (event) => {
        const button = event.target.closest("button[data-index]");

        if (!button) {
          return;
        }

        activeIndex = Number(button.dataset.index);
        render();
        startAutoSlide();
      });

      render();
      startAutoSlide();
    })();
  </script>
</body>

</html>
