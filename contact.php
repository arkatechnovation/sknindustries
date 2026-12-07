<?php require_once __DIR__ . '/includes/form-security.php'; skn_form_session(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="robots" content="index, follow" />
    <?php require_once __DIR__ . '/includes/recaptcha-config.php'; ?>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact SKN Industries: Get in Touch</title>
    <meta name="description"
        content="Reach out to SKN Industries for inquiries about our products and services. We're here to provide you with the best packaging solutions." />
    <meta name="keywords"
        content="Contact us" />
    <link rel="stylesheet" href="assets/css/responsive.css" />
    <link rel="stylesheet" href="assets/css/styles.css" />
    <link rel="icon" type="image/png" href="assets/imgs/logos/favicon.png">
    <link rel="shortcut icon" href="assets/imgs/logos/favicon.png">
    <link rel="apple-touch-icon" href="assets/imgs/logos/favicon.png">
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
    <script src="https://code.jquery.com/jquery-3.7.1.js"
        integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <link rel="canonical" href="https://www.sknindustries.com/contact" />
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>


<body>
    <?php include 'includes/header.php' ?>
    <?php
    include "./admin/config/db.php";

    $contactQuery = mysqli_query($con, "SELECT * FROM contact_details LIMIT 1");
    $contactData = ($contactQuery && mysqli_num_rows($contactQuery) > 0) ? mysqli_fetch_assoc($contactQuery) : [];

    $address = $contactData['address1'] ?? '';
    $emailPrimary = $contactData['email1'] ?? '';
    $emailSecondary = $contactData['email2'] ?? '';
    $phonePrimary = $contactData['phone1'] ?? '';
    $phoneSecondary = $contactData['phone2'] ?? '';
    $phoneThird = $contactData['phone3'] ?? '';
    $mapUrl = $contactData['googlemap'] ?? '';
    $phoneLink = preg_replace('/\D+/', '', $phonePrimary);
    ?>

    <main class="contact-page">
        <section class="contact-hero">
            <div class="contact-hero__media">
                <img src="assets/imgs/banners/contact.jpeg" alt="SKN Industries contact desk">
            </div>
            <!-- <div class="contact-hero__content">
                <span class="contact-page__eyebrow">Contact Us</span>
                <h2>Let's build the right packaging solution.</h2>
                <p>Share your requirement and our team will get back with practical, reliable packaging support.</p>
            </div> -->
        </section>

        <section class="contact-section" aria-labelledby="contact-form-title">
            <div class="contact-section__intro">
                <span class="contact-page__eyebrow">Get In Touch</span>
                <h1 id="contact-form-title" class="h2">Listening to customized needs is our motto.</h1>
                <p>For product enquiries, pricing, delivery timelines or custom packaging, send us a message.</p>
            </div>

            <div class="contact-grid">
                <div class="contact-form-card">
                    <form class="contact-form" action="mail-enquery.php" method="post">
<?php skn_form_token_field(); ?>
                        <div style="display:none;">
                            <label for="honeypot">Leave this field blank:</label>
                            <input type="text" name="hidden_input" />
                        </div>

                        <div class="contact-form__row">
                            <label>
                                <span>Full Name</span>
                                <input type="text" id="name" placeholder="Enter your name" required name="name">
                            </label>
                            <label>
                                <span>Email Address</span>
                                <input type="email" id="email" placeholder="Enter your email" required name="email">
                            </label>
                        </div>

                        <div class="contact-form__row">
                            <label>
                                <span>Phone Number</span>
                                <input type="tel" id="inputPhone" placeholder="Enter your phone number" required
                                    name="phone">
                            </label>
                            <label>
                                <span>Company</span>
                                <input type="text" id="inputCompany" placeholder="Company name" required name="company">
                            </label>
                        </div>

                        <label>
                            <span>State</span>
                            <input type="text" id="inputState" placeholder="Your state" required name="state">
                        </label>

                        <label>
                            <span>Message</span>
                            <textarea id="Message" rows="4" placeholder="Tell us what you need..."
                                name="msg"></textarea>
                        </label>

                        <div class="contact-form__recaptcha">
                            <div class="g-recaptcha" data-sitekey="<?php echo htmlspecialchars(RECAPTCHA_SITE_KEY); ?>">
                            </div>
                        </div>

                        <button type="submit" name="submit" class="contact-form__submit">
                            Submit Enquiry
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </form>
                </div>

                <aside class="contact-info-panel">
                    <div class="contact-info-panel__top">
                        <span class="contact-info-panel__icon"><i class="fa-solid fa-headset"></i></span>
                        <div>
                            <h3>Talk to our team</h3>
                            <p>Quick support for corrugated boxes, pallets, tapes and custom packaging.</p>
                        </div>
                    </div>

                    <div class="contact-info-list">
                        <article>
                            <i class="fa-solid fa-location-dot"></i>
                            <div>
                                <h4>Office Address</h4>
                                <p><?php echo htmlspecialchars($address); ?></p>
                            </div>
                        </article>
                        <article>
                            <i class="fa-solid fa-envelope"></i>
                            <div>
                                <h4>Email</h4>
                                <?php if (!empty($emailPrimary)) { ?>
                                    <a
                                        href="mailto:<?php echo htmlspecialchars($emailPrimary); ?>"><?php echo htmlspecialchars($emailPrimary); ?></a>
                                <?php } ?>
                                <?php if (!empty($emailSecondary)) { ?>
                                    <a
                                        href="mailto:<?php echo htmlspecialchars($emailSecondary); ?>"><?php echo htmlspecialchars($emailSecondary); ?></a>
                                <?php } ?>
                            </div>
                        </article>
                        <article>
                            <i class="fa-solid fa-phone"></i>
                            <div>
                                <h4>Phone</h4>
                                <?php if (!empty($phonePrimary)) { ?>
                                    <a
                                        href="tel:<?php echo htmlspecialchars($phoneLink); ?>"><?php echo htmlspecialchars($phonePrimary); ?></a>
                                <?php } ?>
                                <?php if (!empty($phoneSecondary) || !empty($phoneThird)) { ?>
                                    <p><?php echo htmlspecialchars(trim($phoneSecondary . ' ' . $phoneThird)); ?></p>
                                <?php } ?>
                            </div>
                        </article>
                    </div>
                </aside>
            </div>
        </section>

        <section class="contact-map-section" aria-label="SKN Industries location map">
            <div class="contact-map-section__header">
                <span class="contact-page__eyebrow">Visit Us</span>
                <h2>Find SKN Industries</h2>
            </div>
            <div class="contact-map-card">
                <iframe src="<?php echo htmlspecialchars($mapUrl); ?>" width="100%" height="100%" style="border:0;"
                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>
    </main>


    <?php include 'includes/footer.php' ?>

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

    <!-- Initialize Swiper -->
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
        var swiper = new Swiper(".mySwiper3", {
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            breakpoints: {
                640: {
                    slidesPerView: 2,
                },
                768: {
                    slidesPerView: 3,
                },
                1024: {
                    slidesPerView: 4,
                },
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
                640: {
                    slidesPerView: 7,
                },
                768: {
                    slidesPerView: 8,
                },
                1024: {
                    slidesPerView: 9,
                },
            },
        });
    </script>
</body>


</html>
