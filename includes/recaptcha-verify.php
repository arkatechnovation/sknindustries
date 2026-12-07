<?php
require_once __DIR__ . '/recaptcha-config.php';

function verifyRecaptchaToken($token, $remoteIp = null)
{
    if (empty(RECAPTCHA_SECRET_KEY) || RECAPTCHA_SECRET_KEY === 'YOUR_RECAPTCHA_SECRET_KEY') {
        return [false, 'reCAPTCHA secret key is not configured.'];
    }

    if (empty($token)) {
        return [false, 'Please complete the CAPTCHA challenge.'];
    }

    $payload = [
        'secret' => RECAPTCHA_SECRET_KEY,
        'response' => $token,
    ];

    if (!empty($remoteIp)) {
        $payload['remoteip'] = $remoteIp;
    }

    $request = curl_init('https://www.google.com/recaptcha/api/siteverify');
    curl_setopt_array($request, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($payload),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_FAILONERROR => true,
    ]);
    $response = curl_exec($request);
    curl_close($request);
    if ($response === false) {
        return [false, 'Could not verify CAPTCHA. Please try again.'];
    }

    $result = json_decode($response, true);
    if (!is_array($result) || empty($result['success'])) {
        return [false, 'CAPTCHA verification failed.'];
    }

    return [true, null];
}

