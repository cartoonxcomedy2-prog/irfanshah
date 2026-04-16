<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function set_flash(string $key, string $message, string $type = 'info'): void
{
    $_SESSION['flash'][$key] = [
        'message' => $message,
        'type' => $type,
    ];
}

function get_flash(string $key): ?array
{
    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }

    $flash = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);

    return $flash;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function store_uploaded_image(string $inputName, string $targetDirectory, array &$errors, bool $required = false): ?string
{
    if (!isset($_FILES[$inputName]) || !is_array($_FILES[$inputName])) {
        if ($required) {
            $errors[] = 'Image upload is required.';
        }

        return null;
    }

    $file = $_FILES[$inputName];
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        if ($required) {
            $errors[] = 'Image upload is required.';
        }

        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Image upload failed. Please try again.';
        return null;
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        $errors[] = 'Invalid uploaded file.';
        return null;
    }

    $maxSizeBytes = 4 * 1024 * 1024;
    if ((int) $file['size'] > $maxSizeBytes) {
        $errors[] = 'Image size must be 4MB or less.';
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    if (!isset($allowedMime[$mimeType])) {
        $errors[] = 'Only JPG, PNG, WEBP, or GIF images are allowed.';
        return null;
    }

    $cleanDirectory = trim(str_replace('\\', '/', $targetDirectory), '/');
    $projectRoot = realpath(__DIR__ . '/..');
    if ($projectRoot === false) {
        $errors[] = 'Server path resolution failed.';
        return null;
    }

    $absoluteDirectory = $projectRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanDirectory);
    if (!is_dir($absoluteDirectory) && !mkdir($absoluteDirectory, 0775, true) && !is_dir($absoluteDirectory)) {
        $errors[] = 'Failed to create upload directory.';
        return null;
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowedMime[$mimeType];
    $absolutePath = $absoluteDirectory . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $absolutePath)) {
        $errors[] = 'Failed to save uploaded image.';
        return null;
    }

    return $cleanDirectory . '/' . $filename;
}

function store_uploaded_images(string $inputName, string $targetDirectory, array &$errors, bool $required = false): array
{
    if (!isset($_FILES[$inputName]) || !is_array($_FILES[$inputName])) {
        if ($required) {
            $errors[] = 'At least one image is required.';
        }

        return [];
    }

    $file = $_FILES[$inputName];
    if (
        !isset($file['name'], $file['tmp_name'], $file['error'], $file['size'])
        || !is_array($file['name'])
        || !is_array($file['tmp_name'])
        || !is_array($file['error'])
        || !is_array($file['size'])
    ) {
        $errors[] = 'Invalid multi-image upload.';
        return [];
    }

    $paths = [];
    $totalFiles = count($file['name']);
    $hasUploadedFile = false;

    for ($index = 0; $index < $totalFiles; $index++) {
        $currentError = (int) ($file['error'][$index] ?? UPLOAD_ERR_NO_FILE);
        if ($currentError === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        $hasUploadedFile = true;
        $_FILES['__single_temp_upload'] = [
            'name' => $file['name'][$index] ?? '',
            'type' => $file['type'][$index] ?? '',
            'tmp_name' => $file['tmp_name'][$index] ?? '',
            'error' => $currentError,
            'size' => $file['size'][$index] ?? 0,
        ];

        $path = store_uploaded_image('__single_temp_upload', $targetDirectory, $errors, true);
        if ($path !== null) {
            $paths[] = $path;
        }
    }

    unset($_FILES['__single_temp_upload']);

    if (!$hasUploadedFile && $required) {
        $errors[] = 'At least one image is required.';
    }

    return $paths;
}

function delete_uploaded_file(?string $relativePath): void
{
    if (!$relativePath) {
        return;
    }

    $cleanPath = ltrim(str_replace('\\', '/', $relativePath), '/');
    $projectRoot = realpath(__DIR__ . '/..');
    if ($projectRoot === false) {
        return;
    }

    $absolutePath = $projectRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanPath);
    if (is_file($absolutePath)) {
        unlink($absolutePath);
    }
}

function render_stars(int $rating): string
{
    $rating = max(1, min(5, $rating));
    return str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
}

function format_date(?string $date): string
{
    if (!$date) {
        return 'N/A';
    }

    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return $date;
    }

    return date('M d, Y', $timestamp);
}
