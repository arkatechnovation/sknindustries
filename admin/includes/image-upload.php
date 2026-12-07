<?php
if (!function_exists('skn_safe_file_base')) {
    function skn_safe_file_base($name)
    {
        $base = pathinfo((string) $name, PATHINFO_FILENAME);
        $base = preg_replace('/[^A-Za-z0-9_-]+/', '-', $base);
        $base = trim((string) $base, '-');

        return $base !== '' ? $base : 'image';
    }
}

if (!function_exists('skn_image_source_from_upload')) {
    function skn_image_source_from_upload($tmpPath, $mimeType)
    {
        switch ($mimeType) {
            case 'image/jpeg':
                return function_exists('imagecreatefromjpeg') ? @imagecreatefromjpeg($tmpPath) : false;
            case 'image/png':
                return function_exists('imagecreatefrompng') ? @imagecreatefrompng($tmpPath) : false;
            case 'image/webp':
                return function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($tmpPath) : false;
            case 'image/gif':
                return function_exists('imagecreatefromgif') ? @imagecreatefromgif($tmpPath) : false;
            default:
                return false;
        }
    }
}

if (!function_exists('skn_upload_optimized_image')) {
    function skn_upload_optimized_image($file, $destinationDir, $prefix = 'image', $maxWidth = 1920, $quality = 82)
    {
        if (!is_array($file)) {
            return false;
        }
        // An omitted optional image is different from a failed upload.
        if ($file === [] || ($file['error'] ?? null) === UPLOAD_ERR_NO_FILE) {
            return '';
        }
        if (($file['error'] ?? null) !== UPLOAD_ERR_OK
            || !is_string($file['name'] ?? null) || $file['name'] === ''
            || !is_string($file['tmp_name'] ?? null)
            || !is_uploaded_file($file['tmp_name'])) {
            return false;
        }
        // Never retain the original upload, even when GD/WebP is unavailable.
        if (!extension_loaded('gd') || !function_exists('imagewebp')) {
            return false;
        }
        $tmpPath = $file['tmp_name'];
        $size = @filesize($tmpPath);
        if ($size === false || $size < 1 || $size > 10 * 1024 * 1024) {
            return false;
        }
        // Read the image header even on hosts without the optional Fileinfo extension.
        // GD decoding and WebP re-encoding below remain mandatory.
        $info = @getimagesize($tmpPath);
        if ($info === false) {
            return false;
        }
        $mimeType = $info['mime'] ?? '';
        if (function_exists('mime_content_type') && @mime_content_type($tmpPath) !== $mimeType) {
            return false;
        }
        $extensions = [
            'image/jpeg' => ['jpg', 'jpeg'],
            'image/png' => ['png'],
            'image/webp' => ['webp'],
            'image/gif' => ['gif'],
        ];
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!isset($extensions[$mimeType]) || !in_array($extension, $extensions[$mimeType], true)) {
            return false;
        }
        [$width, $height] = $info;
        if ($width < 1 || $height < 1 || $width > 8192 || $height > 8192 || $width * $height > 16000000) {
            return false;
        }
        $maxWidth = max(320, min(1920, (int) $maxWidth));
        $quality = max(50, min(90, (int) $quality));
        $targetWidth = min($width, $maxWidth);
        $targetHeight = max(1, (int) round(($height * $targetWidth) / $width));
        // Budget for both decoded bitmaps and encoder overhead before allocating.
        $memoryLimit = trim(ini_get('memory_limit'));
        if ($memoryLimit !== '' && $memoryLimit !== '-1') {
            $unit = strtolower(substr($memoryLimit, -1));
            $factor = ['k' => 1024, 'm' => 1048576, 'g' => 1073741824][$unit] ?? 1;
            $available = (float) $memoryLimit * $factor - memory_get_usage(true);
            if (8 * ($width * $height + $targetWidth * $targetHeight) + 16777216 > $available) {
                return false;
            }
        }
        if (!is_dir($destinationDir) || !is_writable($destinationDir)) {
            return false;
        }

        $source = false;
        $target = false;
        $outputPath = null;
        $saved = false;
        try {
            $source = skn_image_source_from_upload($tmpPath, $mimeType);
            if ($source === false) {
                return false;
            }
            $target = imagecreatetruecolor($targetWidth, $targetHeight);
            if ($target === false) {
                return false;
            }
            imagealphablending($target, false);
            imagesavealpha($target, true);
            $transparent = imagecolorallocatealpha($target, 255, 255, 255, 127);
            imagefilledrectangle($target, 0, 0, $targetWidth, $targetHeight, $transparent);

            if (!imagecopyresampled($target, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height)) {
                return false;
            }
            $fileName = skn_safe_file_base($prefix) . '-' . bin2hex(random_bytes(16)) . '.webp';
            $outputPath = rtrim($destinationDir, '/\\') . DIRECTORY_SEPARATOR . $fileName;
            $saved = @imagewebp($target, $outputPath, $quality);
            clearstatcache(true, $outputPath);
            $saved = $saved && is_file($outputPath) && filesize($outputPath) > 0;
            return $saved ? $fileName : false;
        } catch (Throwable $e) {
            return false;
        } finally {
            if ($source !== false) {
                imagedestroy($source);
            }
            if ($target !== false) {
                imagedestroy($target);
            }
            if (!$saved && $outputPath !== null && is_file($outputPath)) {
                @unlink($outputPath);
            }
        }
    }
}

if (!function_exists('skn_upload_optimized_image_from_multi')) {
    function skn_upload_optimized_image_from_multi($files, $key, $destinationDir, $prefix = 'image', $maxWidth = 1920, $quality = 82)
    {
        if (!is_array($files) || !is_array($files['name'] ?? null)
            || !is_array($files['tmp_name'] ?? null) || !is_array($files['error'] ?? null)) {
            return false;
        }
        $file = [
            'name' => $files['name'][$key] ?? '',
            'tmp_name' => $files['tmp_name'][$key] ?? '',
            'error' => $files['error'][$key] ?? UPLOAD_ERR_NO_FILE,
        ];

        return skn_upload_optimized_image($file, $destinationDir, $prefix, $maxWidth, $quality);
    }
}
?>
