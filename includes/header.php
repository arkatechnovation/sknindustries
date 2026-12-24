<?php
include "./admin/config/db.php";

$contact = [
  'email1' => 'sknsales2@gmail.com',
  'email2' => '',
  'phone1' => '9990623421',
  'phone2' => '',
];

$select4 = "SELECT * FROM contact_details LIMIT 1";
$row4 = mysqli_query($con, $select4);

if ($row4 && $print = mysqli_fetch_assoc($row4)) {
  $contact = array_merge($contact, array_filter($print, function ($value) {
    return $value !== null && $value !== '';
  }));
}

function skn_normalize_india_phone($phone)
{
  $digits = preg_replace('/\D+/', '', (string) $phone);

  if (strlen($digits) === 10) {
    return '91' . $digits;
  }

  if (strlen($digits) === 11 && strpos($digits, '0') === 0) {
    return '91' . substr($digits, 1);
  }

  return $digits;
}

if (!function_exists('skn_site_url')) {
  function skn_site_url($path = '')
  {
    $basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

    if ($basePath === '.' || $basePath === '/') {
      $basePath = '';
    }

    return $basePath . '/' . ltrim((string) $path, '/');
  }
}

$phonePrimary = preg_replace('/\D+/', '', $contact['phone1']);
$phoneSecondary = preg_replace('/\D+/', '', $contact['phone2']);
$whatsappPhone = skn_normalize_india_phone($contact['phone1']);

$searchItems = [];
$productSearch = mysqli_query($con, "SELECT product_name, slug_url FROM product ORDER BY product_name ASC");
if ($productSearch) {
  while ($item = mysqli_fetch_assoc($productSearch)) {
    $name = trim((string) $item['product_name']);
    $slug = trim((string) $item['slug_url']);
    if ($name !== '' && $slug !== '') {
      $searchItems[] = [
        'label' => str_replace('-', ' ', $name),
        'url' => skn_site_url('product-details-' . ltrim($slug, '/')),
      ];
    }
  }
}

$categorySearch = mysqli_query($con, "SELECT cat_name, slug_url FROM pro_categories ORDER BY cat_name ASC");
if ($categorySearch) {
  while ($item = mysqli_fetch_assoc($categorySearch)) {
    $name = trim((string) $item['cat_name']);
    $slug = trim((string) $item['slug_url']);
    if ($name !== '' && $slug !== '') {
      $searchItems[] = [
        'label' => str_replace('-', ' ', $name),
        'url' => skn_site_url('categories-details-' . ltrim($slug, '/')),
      ];
    }
  }
}

$productMenuItems = [];
$corrugatedMenuExtras = [
  [
    'label' => '3 Ply Brown Corrugated Boxes',
    'url' => skn_site_url('product-details-3-ply-brown-corrugated-boxes'),
    'image' => 'product/images/1790758312-product-6abccda8aed68-Cardboard-Shipping-Box-with-Handling-Symbols.webp',
  ],
  [
    'label' => '5 Ply Designer Corrugated Boxes',
    'url' => skn_site_url('product-details-5-ply-designer-corrugated-boxes'),
    'image' => 'product/images/1790765513-product-6abce9c940fa4-ChatGPT-Image-Sep-30-2026-04_21_28-PM.webp',
  ],
  [
    'label' => '7 Ply Heavy Corrugated Boxes',
    'url' => skn_site_url('product-details-7-ply-heavy-corrugated-boxes'),
    'image' => 'product/images/1790764099-product-6abce443ab79e-ChatGPT-Image-Sep-30-2026-03_56_15-PM.webp',
  ],
];
$productMenuQuery = mysqli_query($con, "
  SELECT cat_name, slug_url, image
  FROM pro_categories
  ORDER BY
    CASE
      WHEN LOWER(cat_name) LIKE '%corrugated%' AND LOWER(cat_name) LIKE '%box%' THEN 0
      WHEN LOWER(cat_name) LIKE '%corugated%' AND LOWER(cat_name) LIKE '%box%' THEN 0
      WHEN LOWER(cat_name) LIKE '%pallet%' OR LOWER(cat_name) LIKE '%pellet%' THEN 1
      ELSE 2
    END,
    cat_name ASC
  LIMIT 8
");
if ($productMenuQuery) {
  while ($item = mysqli_fetch_assoc($productMenuQuery)) {
    $name = trim((string) $item['cat_name']);
    $slug = trim((string) $item['slug_url']);
    $image = trim((string) $item['image']);

    if ($name !== '' && $slug !== '') {
      $isCorrugatedCategory = preg_match('/cor+ugated/i', $name) && stripos($name, 'box') !== false;
      $productMenuItems[] = [
        'label' => str_replace('-', ' ', $name),
        'url' => skn_site_url('categories-details-' . ltrim($slug, '/')),
        'image' => $image !== '' ? 'product/images/' . ltrim($image, '/') : 'assets/imgs/logos/images.jpg',
      ];

      if ($isCorrugatedCategory) {
        array_push($productMenuItems, ...$corrugatedMenuExtras);
      }
    }
  }
}
?>
<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-XXXX"></script>

<header class="site-header">
  <div class="site-header__top">
    <div class="site-header__inner">
      <div class="site-header__contact">
        <a href="mailto:<?= htmlspecialchars($contact['email1']) ?>">
          <i class="fa-solid fa-envelope"></i>
          <span><?= htmlspecialchars($contact['email1']) ?></span>
        </a>
        <?php if (!empty($contact['email2'])) { ?>
          <a href="mailto:<?= htmlspecialchars($contact['email2']) ?>" class="site-header__optional">
            <i class="fa-solid fa-paper-plane"></i>
            <span><?= htmlspecialchars($contact['email2']) ?></span>
          </a>
        <?php } ?>
        <a href="tel:<?= htmlspecialchars($phonePrimary) ?>">
          <i class="fa-solid fa-phone"></i>
          <span><?= htmlspecialchars($contact['phone1']) ?></span>
        </a>
        <?php if (!empty($contact['phone2'])) { ?>
          <a href="tel:<?= htmlspecialchars($phoneSecondary) ?>" class="site-header__optional">
            <i class="fa-solid fa-headset"></i>
            <span><?= htmlspecialchars($contact['phone2']) ?></span>
          </a>
        <?php } ?>
      </div>
      <a class="site-header__whatsapp" href="https://wa.me/<?= htmlspecialchars($whatsappPhone) ?>" target="_blank">
        <i class="fa-brands fa-whatsapp"></i>
        <span>WhatsApp</span>
      </a>
    </div>
  </div>

  <div class="site-header__main">
    <div class="site-header__inner site-header__bar">
      <a class="site-header__brand" href="./" aria-label="SKN Industries home">
        <img src="assets/imgs/logos/images.jpg" alt="SKN Industries">
      </a>

      <nav class="site-header__nav laptop" aria-label="Primary navigation">
        <a href="./">Home</a>
        <a href="about">About Us</a>
        <div class="site-header__dropdown">
          <a href="products" class="site-header__dropdown-toggle">
            <span>Products</span>
            <i class="fa-solid fa-chevron-down"></i>
          </a>
          <div class="site-header__dropdown-menu">
            <div class="site-header__dropdown-grid">
              <?php foreach ($productMenuItems as $item) { ?>
                <a href="<?= htmlspecialchars($item['url']) ?>" class="site-header__product-card">
                  <img loading="lazy" decoding="async" src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['label']) ?>">
                  <span><?= htmlspecialchars($item['label']) ?></span>
                </a>
              <?php } ?>
            </div>
            <a href="products" class="site-header__dropdown-all">
              <span>View All Products</span>
              <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>
        <a href="blogs">Blogs</a>
        <a href="contact">Contact Us</a>
      </nav>

      <div class="site-header__actions">
        <form class="site-header__search laptop" id="siteSearchForm" action="products" method="get" role="search">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="search" id="siteSearchInput" name="q" placeholder="Search products" list="siteSearchOptions"
            autocomplete="off">
          <button type="submit" aria-label="Search">
            <i class="fa-solid fa-arrow-right"></i>
          </button>
          <datalist id="siteSearchOptions">
            <?php foreach ($searchItems as $item) { ?>
              <option value="<?= htmlspecialchars($item['label']) ?>"></option>
            <?php } ?>
          </datalist>
        </form>
        <a class="site-header__catalogue laptop" href="assets/imgs/catalogue/skn-brochure.pdf">
          <i class="fa-solid fa-file-arrow-down"></i>
          <span>Catalogue</span>
        </a>
        <a class="site-header__catalogue site-header__enquiry laptop" href="contact">
          <i class="fa-solid fa-paper-plane"></i>
          <span>Enquiry</span>
        </a>
        <button class="site-header__menu menuToggle" id="toggle" type="button" aria-label="Open menu">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </div>
  </div>
</header>

<div class="nav site-mobile-nav">
  <div class="nav-link main side-open">
    <ul class="nav main">
      <div class="closebtn"><i class="fa-solid fa-xmark h2"></i></div>
      <li><a href="./">HOME</a></li>
      <li><a href="about">ABOUT US</a></li>
      <li><a href="products">ALL PRODUCTS</a></li>
      <?php foreach ($productMenuItems as $item) { ?>
        <li class="site-mobile-nav__product">
          <a href="<?= htmlspecialchars($item['url']) ?>">
            <img loading="lazy" decoding="async" src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['label']) ?>">
            <span><?= htmlspecialchars($item['label']) ?></span>
          </a>
        </li>
      <?php } ?>
      <li><a href="blogs">BLOGS</a></li>
      <li><a href="contact">CONTACT US</a></li>
      <li><a href="assets/imgs/catalogue/skn-brochure.pdf">CATALOGUE</a></li>
      <li><a href="contact">ENQUIRY</a></li>
    </ul>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.getElementById('toggle');
    var menu = document.querySelector('.site-mobile-nav .side-open');
    var close = document.querySelector('.site-mobile-nav .closebtn');
    var searchForm = document.getElementById('siteSearchForm');
    var searchInput = document.getElementById('siteSearchInput');
    var searchItems = <?= json_encode($searchItems, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;

    if (toggle && menu) {
      var setMenuOpen = function (isOpen) {
        menu.classList.toggle('open', isOpen);
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        document.body.classList.toggle('site-mobile-menu-open', isOpen);
      };

      toggle.setAttribute('aria-expanded', 'false');
      var toggleMenu = function (event) {
        event.stopPropagation();
        setMenuOpen(!menu.classList.contains('open'));
      };

      toggle.addEventListener('click', toggleMenu);
      toggle.addEventListener('touchend', function (event) {
        event.preventDefault();
        toggleMenu(event);
      }, { passive: false });

      if (close) {
        close.addEventListener('click', function () {
          setMenuOpen(false);
        });
      }

      menu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
          setMenuOpen(false);
        });
      });

      document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
          setMenuOpen(false);
        }
      });

      document.addEventListener('click', function (event) {
        if (!menu.classList.contains('open')) {
          return;
        }

        if (!menu.contains(event.target) && !toggle.contains(event.target)) {
          setMenuOpen(false);
        }
      });
    }

    if (searchForm && searchInput) {
      searchForm.addEventListener('submit', function (event) {
        var query = searchInput.value.trim().toLowerCase();

        if (!query) {
          event.preventDefault();
          searchInput.focus();
          return;
        }

        var match = searchItems.find(function (item) {
          return item.label.toLowerCase() === query;
        }) || searchItems.find(function (item) {
          return item.label.toLowerCase().indexOf(query) !== -1;
        });

        if (match) {
          event.preventDefault();
          window.location.href = match.url;
        }
      });
    }
  });
</script>
