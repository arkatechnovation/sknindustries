<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require_once __DIR__ . '/includes/recaptcha-verify.php';
require_once __DIR__ . '/includes/env.php';
require_once __DIR__ . '/includes/form-security.php';
ini_set('display_errors', '0');

// Validate and rate-limit before CAPTCHA and SMTP work.
$validated = skn_form_prepare('product');
$product = $validated['product'];
$name = $validated['name'];
$phone = $validated['phone'];
$email = $validated['email'];
$company = $validated['company'];
$state = $validated['state'];
$msg = $validated['msg'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];
    $recaptchaToken = isset($_POST['g-recaptcha-response']) ? trim($_POST['g-recaptcha-response']) : '';
    list($captchaOk, $captchaError) = verifyRecaptchaToken($recaptchaToken, $_SERVER['REMOTE_ADDR'] ?? null);
    if (!$captchaOk) {
        $errors[] = $captchaError;
    }
    if ($errors !== []) {
        skn_form_error(implode(" ", $errors));
    }

    // Proceed with sending email if no validation errors
    $to = envValue('MAIL_TO', 'sknsales2@gmail.com');
    
    $mail = new PHPMailer(true); // Use PHPMailer in exception mode

    try {
        // SMTP configuration
       $mail->isSMTP();
        $mail->Host = envValue('MAIL_HOST', 'mail.sknindustries.com');
        $mail->SMTPAuth = true;  // Enable SMTP authentication
        $mail->Username = envValue('MAIL_USERNAME', 'sale@sknindustries.com');
        $mail->Password = envValue('MAIL_PASSWORD', '');
        $mail->SMTPSecure = envValue('MAIL_SMTP_SECURE', 'ssl'); 
        $mail->Port = (int) envValue('MAIL_PORT', '465');

        // Sender
        $mail->setFrom(envValue('MAIL_FROM_ADDRESS', 'sale@sknindustries.com'), envValue('MAIL_FROM_NAME', 'Enquiry Form'));
        
        // Recipient
        $mail->addAddress($to);  // Add the recipient email

        // Email content
        $mail->isHTML(true);
        $mail->Subject = 'Enquery Form Received';
        $mail->Body    = "<table width='680' cellspacing='5' cellpadding='5' style='border:2px solid #000;'>
            <tr><td colspan='2' align='center' width='680' style='font-size:20px;border:1px solid #000;'>Enquery Form </td></tr>
            <tr bgcolor='#f2f2f2'><td width='400' align='left'>Product Name</td><td width='280' align='center'>$product</td></tr>
            <tr bgcolor='#f2f2f2'><td width='400' align='left'>Full Name</td><td width='280' align='center'>$name</td></tr>
            <tr bgcolor='#f2f2f2'><td width='400' align='left'>Email</td><td width='280' align='center'>$email</td></tr>
            <tr bgcolor='#f2f2f2'><td width='400' align='left'>Phone</td><td width='280' align='center'>$phone</td></tr>
            <tr bgcolor='#f2f2f2'><td width='400' align='left'>Company</td><td width='280' align='center'>$company</td></tr>
            <tr bgcolor='#f2f2f2'><td width='400' align='left'>State</td><td width='280' align='center'>$state</td></tr>
            <tr bgcolor='#f2f2f2'><td width='400' align='left'>Message</td><td width='280' align='center'>$msg</td></tr>
        </table>";

        // Send email
        if ($mail->send()) {
            echo '
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    Swal.fire({
                        position: "top-center",
                        icon: "success",
                        title: "Form successfully submitted!",
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        setTimeout(function () {
                            window.location.href = "contact.php"; // Redirect after 2 seconds
                        }, 500);
                    });
                });
            </script>';
        } else {
            error_log('Public form mail delivery failed.');
            skn_form_error('Your message could not be sent. Please try again later.', 502);
        }
    } catch (Throwable $e) {
        error_log('Public form mail delivery failed.');
        skn_form_error('Your message could not be sent. Please try again later.', 502);
    }
}
?>

