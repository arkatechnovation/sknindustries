<?php require_once __DIR__ . '/form-security.php'; ?>
<?php
include "./admin/config/db.php";
require_once __DIR__ . '/recaptcha-config.php';

$footerContact = [
    'email1' => 'sknsales2@gmail.com',
    'phone1' => '9990623421',
    'phone2' => '9711616470',
    'phone3' => '',
    'address1' => 'Greater Noida Plant: H-121, Site-5, Kasna Industrial Area, Greater Noida',
];

$contactQuery = mysqli_query($con, "SELECT * FROM contact_details LIMIT 1");
if ($contactQuery && $contactRow = mysqli_fetch_assoc($contactQuery)) {
    $footerContact = array_merge($footerContact, array_filter($contactRow, function ($value) {
        return $value !== null && $value !== '';
    }));
}

$footerProducts = [];
$productQuery = mysqli_query($con, "
    SELECT cat_name, slug_url
    FROM pro_categories
    WHERE slug_url <> 'shrink-wrapping'
    ORDER BY
        CASE
            WHEN LOWER(cat_name) LIKE '%corrugated%' AND LOWER(cat_name) LIKE '%box%' THEN 0
            WHEN LOWER(cat_name) LIKE '%corugated%' AND LOWER(cat_name) LIKE '%box%' THEN 0
            WHEN LOWER(cat_name) LIKE '%pallet%' OR LOWER(cat_name) LIKE '%pellet%' THEN 1
            ELSE 2
        END,
        cat_name ASC
    LIMIT 10
");
if ($productQuery) {
    while ($category = mysqli_fetch_assoc($productQuery)) {
        $footerProducts[] = $category;
    }
}

$footerPhone = preg_replace('/\D+/', '', (string) $footerContact['phone1']);
$footerWhatsapp = strlen($footerPhone) === 10 ? '91' . $footerPhone : ltrim($footerPhone, '0');
?>

<footer class="site-footer">
    <div class="site-footer__cta">
        <div>
            <h4>Need Custom Packaging?</h4>
            <p>SKN Industries provides customized packaging solutions for your product size, handling needs and delivery
                requirements.</p>
        </div>
        <a href="/contact" >
            <i class="fa-solid fa-paper-plane"></i>
            <span>Send Inquiry</span>
        </a>
    </div>

    <div class="site-footer__main">
        <div class="site-footer__brand">
            <img src="assets/imgs/logos/images.jpg" alt="SKN Industries">
            <p>SKN Industries is one of the leading manufacturers of corrugated boxes, shippers, and heavy-duty
                corrugation. We specialize in customized boxes with innovative solutions, wooden boxes, pallets, crates,
                and all types of packing films. Our products include LD bags, high-quality HDPE bags, films, PP straps,
                PET straps, angle and edge protectors, and all types of lashing straps.</p>
            <nav class="site-footer__socials" aria-label="Follow SKN Industries on social media">
                <a class="site-footer__social site-footer__social--instagram" href="https://www.instagram.com/skn__industries/" target="_blank" rel="noopener noreferrer" aria-label="Instagram (opens in a new tab)" title="Instagram">
                    <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                </a>
                <a class="site-footer__social site-footer__social--facebook" href="https://www.facebook.com/sknindustries/" target="_blank" rel="noopener noreferrer" aria-label="Facebook (opens in a new tab)" title="Facebook">
                    <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                </a>
                <a class="site-footer__social site-footer__social--linkedin" href="https://www.linkedin.com/company/sknindustries/?viewAsMember=true" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn (opens in a new tab)" title="LinkedIn">
                    <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
                </a>
            </nav>

        </div>

        <div class="site-footer__panel">
            <h5>Quick Links</h5>
            <ul>
                <li><a href="./">Home</a></li>
                <li><a href="about">About Us</a></li>
                <li><a href="products">Products</a></li>
                <li><a href="blogs">Blogs</a></li>
                <li><a href="contact">Contact Us</a></li>
                <!-- <li><a href="admin/login.php" target="_blank">Admin Login</a></li> -->
                <li><a href="assets/imgs/catalogue/SKN Brochure new 2024 new (1).pdf">Catalogue</a></li>
            </ul>
        </div>

        <div class="site-footer__panel">
            <h5>Our Products</h5>
            <ul>
                <?php foreach ($footerProducts as $category) {
                    $catName = str_replace('-', ' ', $category['cat_name']);
                    $catSlug = ltrim((string) $category['slug_url'], '/');
                    if ($catSlug === 'corrugated-boxes-&-corrugator') {
                        $catName = 'Corrugated Boxes';
                    } elseif ($catSlug === 'wooden-pallets-manufacturers') {
                        $catName = 'Wooden Pallets';
                    }
                    ?>
                    <li><a
                            href="<?= htmlspecialchars(function_exists('skn_site_url') ? skn_site_url('categories-details-' . $catSlug) : 'categories-details-' . $catSlug) ?>"><?= htmlspecialchars($catName) ?></a>
                    </li>
                <?php } ?>
            </ul>
        </div>

        <div class="site-footer__panel site-footer__contact">
            <h5>Contact</h5>
            <ul>
                <li>
                    <i class="fa-solid fa-location-dot"></i>
                    <a href="https://share.google/qcc0dyB22TU9GbyZq"
                        target="_blank"><?= htmlspecialchars($footerContact['address1']) ?></a>
                </li>
                <li>
                    <i class="fa-solid fa-phone"></i>
                    <a
                        href="tel:<?= htmlspecialchars($footerPhone) ?>"><?= htmlspecialchars($footerContact['phone1']) ?></a>
                </li>
                <?php if (!empty($footerContact['phone2'])) { ?>
                    <li>
                        <i class="fa-solid fa-phone"></i>
                        <a
                            href="tel:<?= htmlspecialchars(preg_replace('/\D+/', '', (string) $footerContact['phone2'])) ?>"><?= htmlspecialchars($footerContact['phone2']) ?></a>
                    </li>
                <?php } ?>
                <?php if (!empty($footerContact['phone3'])) { ?>
                    <li>
                        <i class="fa-solid fa-phone"></i>
                        <a
                            href="tel:<?= htmlspecialchars(preg_replace('/\D+/', '', (string) $footerContact['phone3'])) ?>"><?= htmlspecialchars($footerContact['phone3']) ?></a>
                    </li>
                <?php } ?>
                <li>
                    <i class="fa-solid fa-envelope"></i>
                    <a href="mailto:<?= htmlspecialchars($footerContact['email1']) ?>"
                        onclick="sknFooterEmail(event)"><?= htmlspecialchars($footerContact['email1']) ?></a>
                </li>
            </ul>
        </div>
    </div>

</footer>

<section class="footer-location-strip" aria-label="SKN Industries service locations">
    <div class="footer-location-strip__panel">
        <div class="footer-location-strip__inner">
            <div class="footer-location-strip__tagline">
                <span>Elegance</span>
                <strong>Excellence</strong>
                <span>Endurance</span>
            </div>

            <p>&copy;<?php echo Date('Y') ?>. SKN Industries. All Rights Reserved.</p>

            <p class="footer-location-strip__credit">Designed & Developed By <a
                    href="https://arkatechnovation.com/" target="_victor">Arka Technovation Pvt Ltd</a></p>
        </div>
    </div>
</section>

<div class="contact-wrapper">
    <div class="contact-icons">
        <a href="https://wa.me/<?= htmlspecialchars($footerWhatsapp) ?>" target="_blank" class="whatsapp"
            aria-label="WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
        <a href="tel:<?= htmlspecialchars($footerPhone) ?>" class="call" aria-label="Call">
            <i class="fas fa-phone-alt"></i>
        </a>
        <a href="mailto:<?= htmlspecialchars($footerContact['email1']) ?>" onclick="sknFooterEmail(event)" class="mail"
            aria-label="Email">
            <i class="fas fa-envelope"></i>
        </a>
    </div>
</div>

<div class="modal fade" id="footerEnquiryModal" tabindex="-1" role="dialog" aria-labelledby="footerEnquiryModalTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content"
            style="border-radius:10px; overflow:hidden; box-shadow:0px 0px 10px rgba(0,0,0,0.2);">
            <div class="modal-header" style="background:#2A3695; color:#fff; padding:10px 15px;">
                <h5 class="modal-title" id="footerEnquiryModalTitle" style="font-weight:600;">Enquiry Form</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background:white; color:#2A3695; border-radius:50%; width:32px; height:32px;
                    text-align:center; border:1px solid white; font-size:22px; line-height:18px;
                    display:flex; justify-content:center; align-items:center; cursor:pointer;"
                    onmouseover="this.style.background='#fff'; this.style.color='#2A3695';"
                    onmouseout="this.style.background='white'; this.style.color='#2A3695';">
                    &times;
                </button>
            </div>
            <div class="modal-body" style="background:#f5f6f7; padding:18px 20px;">
                <form style="border:1px dashed #2A3695; padding:18px 20px; border-radius:8px; background:white;"
                    action="<?= htmlspecialchars(function_exists('skn_site_url') ? skn_site_url('mail-enquery.php') : 'mail-enquery.php') ?>"
                    method="post">
<?php skn_form_token_field(); ?>
                    <div style="display:none;">
                        <input type="text" name="hidden_input" tabindex="-1" autocomplete="off">
                    </div>
                    <div style="display:flex; gap:20px;">
                        <div style="flex:1;">
                            <label style="font-weight:600;">Full Name</label>
                            <input type="text" class="form-control" placeholder="Enter Your Full Name" name="name"
                                required>
                        </div>
                        <div style="flex:1;">
                            <label style="font-weight:600;">Email</label>
                            <input type="email" class="form-control" placeholder="Enter Your Email" name="email"
                                required>
                        </div>
                    </div>
                    <div style="margin-top:12px;">
                        <label style="font-weight:600;">Phone</label>
                        <input type="text" class="form-control" placeholder="Enter Your Phone" name="phone" required>
                    </div>
                    <div style="display:flex; gap:20px; margin-top:12px;">
                        <div style="flex:1;">
                            <label style="font-weight:600;">Company</label>
                            <input type="text" class="form-control" placeholder="Company" name="company">
                        </div>
                        <div style="flex:1;">
                            <label style="font-weight:600;">State</label>
                            <input type="text" class="form-control" placeholder="State" name="state">
                        </div>
                    </div>
                    <div style="margin-top:12px;">
                        <label style="font-weight:600;">Message</label>
                        <textarea class="form-control" rows="3" placeholder="Type Here..." name="msg"
                            required></textarea>
                    </div>
                    <div style="margin-top:12px;">
                        <div id="footer-enquiry-recaptcha"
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
    window.sknFooterRecaptchaWidgetId = null;

    function sknEnsureFooterRecaptchaScript() {
        if (typeof grecaptcha !== "undefined") {
            return;
        }

        var existingScript = Array.prototype.some.call(document.scripts, function (script) {
            return script.src && script.src.indexOf("google.com/recaptcha/api.js") !== -1;
        });

        if (!existingScript) {
            var script = document.createElement("script");
            script.src = "https://www.google.com/recaptcha/api.js?render=explicit";
            script.async = true;
            script.defer = true;
            document.head.appendChild(script);
        }
    }

    function sknRenderFooterRecaptcha() {
        var el = document.getElementById("footer-enquiry-recaptcha");
        if (!el) return;

        if (typeof grecaptcha === "undefined") {
            sknEnsureFooterRecaptchaScript();
            setTimeout(sknRenderFooterRecaptcha, 300);
            return;
        }

        if (window.sknFooterRecaptchaWidgetId === null) {
            window.sknFooterRecaptchaWidgetId = grecaptcha.render(el.id, { sitekey: el.dataset.sitekey });
        } else {
            grecaptcha.reset(window.sknFooterRecaptchaWidgetId);
        }
    }

    if (window.jQuery) {
        jQuery(function ($) {
            $("#footerEnquiryModal").on("shown.bs.modal", sknRenderFooterRecaptcha);
        });
    }

    function sknFooterEmail(e) {
        var email = "<?= htmlspecialchars($footerContact['email1']) ?>";
        var isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);

        if (!isMobile) {
            e.preventDefault();
            window.open("https://mail.google.com/mail/?view=cm&fs=1&to=" + email, "_blank");
        }
    }
</script>
