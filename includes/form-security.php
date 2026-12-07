<?php
// Shared by the public contact, product enquiry and question forms.
function skn_form_session()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        if (headers_sent() || !session_start()) {
            throw new RuntimeException('Form session unavailable.');
        }
    }
    if (empty($_SESSION['public_form_token'])) {
        $_SESSION['public_form_token'] = bin2hex(random_bytes(32));
    }
}

function skn_form_token_field()
{
    skn_form_session();
    echo '<input type="hidden" name="form_token" value="'
        . htmlspecialchars($_SESSION['public_form_token'], ENT_QUOTES, 'UTF-8') . '">';
}

function skn_form_error($message, $status = 422)
{
    http_response_code($status);
    header('Content-Type: text/html; charset=UTF-8');
    header('Cache-Control: no-store');
    $encoded = json_encode($message, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script><script>
    document.addEventListener("DOMContentLoaded", function () {
        Swal.fire({position:"top-center",icon:"error",title:' . $encoded . ',showConfirmButton:true});
    });</script><noscript>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</noscript>';
    exit;
}

function skn_form_rate_limit($ip)
{
    // Outside the website. All three endpoints share one locked, bounded store.
    $path = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR
        . 'skn-public-forms-' . hash('sha256', __DIR__) . '.json';
    $handle = @fopen($path, 'c+');
    if ($handle === false) {
        throw new RuntimeException('Rate limit store unavailable.');
    }
    $locked = false;
    try {
        $locked = flock($handle, LOCK_EX);
        if (!$locked) {
            throw new RuntimeException('Rate limit lock unavailable.');
        }
        if (fstat($handle)['size'] > 2097152) {
            throw new RuntimeException('Rate limit store invalid.');
        }
        $raw = stream_get_contents($handle);
        $entries = $raw === '' ? [] : json_decode($raw, true, 32, JSON_THROW_ON_ERROR);
        if (!is_array($entries)) {
            throw new RuntimeException('Rate limit store invalid.');
        }
        $now = time();
        foreach ($entries as $key => $entry) {
            if (!is_array($entry) || ($entry['until'] ?? 0) <= $now) {
                unset($entries[$key]);
            }
        }
        $key = hash('sha256', __DIR__ . '|' . $ip);
        if (!isset($entries[$key]) && count($entries) >= 10000) {
            throw new RuntimeException('Rate limit store full.');
        }
        $entry = $entries[$key] ?? ['until' => $now + 900, 'count' => 0];
        if ($entry['count'] >= 10) {
            return max(1, $entry['until'] - $now);
        }
        $entry['count']++;
        $entries[$key] = $entry;
        $json = json_encode($entries, JSON_THROW_ON_ERROR);
        rewind($handle);
        if (!ftruncate($handle, 0) || fwrite($handle, $json) !== strlen($json) || !fflush($handle)) {
            throw new RuntimeException('Rate limit write failed.');
        }
        return 0;
    } finally {
        if ($locked) {
            flock($handle, LOCK_UN);
        }
        fclose($handle);
    }
}

function skn_form_validate($input, $kind)
{
    $rules = ['name' => [100, true], 'phone' => [40, true], 'email' => [254, true],
        'company' => [200, false], 'state' => [100, false]];
    if ($kind === 'question') {
        $rules['question'] = [5000, true];
    } else {
        $rules['msg'] = [5000, true];
    }
    if ($kind === 'product') {
        $rules['product'] = [255, true];
    }
    $values = [];
    $errors = [];
    foreach ($rules as $field => [$limit, $required]) {
        $raw = $input[$field] ?? '';
        if (!is_string($raw) || strlen($raw) > $limit * 4 || preg_match('//u', $raw) !== 1) {
            $errors[] = 'Invalid ' . $field . '.';
            continue;
        }
        $value = trim($raw);
        $length = function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
        $multiline = in_array($field, ['msg', 'question'], true);
        if (($required && $value === '') || $length > $limit
            || preg_match($multiline ? '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/' : '/[\x00-\x1F\x7F]/', $value)) {
            $errors[] = 'Please enter a valid ' . $field . ' (maximum ' . $limit . ' characters).';
            continue;
        }
        $values[$field] = $value;
    }
    if (isset($values['email']) && !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email address.';
    }
    if (isset($values['name']) && !preg_match("/^[\p{L}\p{M} .’'\-]+$/u", $values['name'])) {
        $errors[] = 'Invalid name. Please use letters, spaces, apostrophes or hyphens.';
    }
    if (isset($values['phone'])) {
        $digits = preg_replace('/\D/', '', $values['phone']);
        if (!preg_match('/^\+?[0-9 ()\-]+$/D', $values['phone']) || strlen($digits) < 7 || strlen($digits) > 15) {
            $errors[] = 'Please enter a valid phone number with 7 to 15 digits.';
        }
    }
    return [$values, $errors];
}

function skn_form_prepare($kind)
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        skn_form_error('Please submit the form from the website.', 405);
    }
    if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 65536 || !empty($_FILES)) {
        skn_form_error('Form submission is too large or contains an attachment.', 413);
    }
    try {
        // REMOTE_ADDR is server-provided; never trust a client-supplied forwarded IP.
        $retry = skn_form_rate_limit($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        if ($retry > 0) {
            header('Retry-After: ' . $retry);
            skn_form_error('Too many submissions. Please try again in a few minutes.', 429);
        }
        skn_form_session();
    } catch (Throwable $e) {
        error_log('Public form protection storage unavailable.');
        skn_form_error('The form is temporarily unavailable. Please try again later.', 503);
    }
    $token = $_POST['form_token'] ?? null;
    if (!is_string($token) || !hash_equals($_SESSION['public_form_token'], $token)) {
        skn_form_error('Please reload the page and submit the form again.', 403);
    }
    // No session lock is held while Google or the mail server responds.
    session_write_close();
    if (($_POST['hidden_input'] ?? '') !== '') {
        skn_form_error('Unable to accept this submission.', 400);
    }
    $captcha = $_POST['g-recaptcha-response'] ?? '';
    if (!is_string($captcha) || strlen($captcha) > 8192) {
        skn_form_error('Invalid CAPTCHA response. Please try again.');
    }
    [$values, $errors] = skn_form_validate($_POST, $kind);
    if ($errors !== []) {
        skn_form_error(implode(' ', $errors));
    }
    // Email HTML receives text, never executable markup supplied by the sender.
    foreach ($values as $field => $value) {
        $values[$field] = htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
    return $values;
}
