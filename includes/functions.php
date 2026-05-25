<?php
require_once __DIR__ . '/db.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function redirect($path) {
    header('Location: ' . $path);
    exit;
}

function flash_set($type, $msg) {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg];
}

function flash_render() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['flash'])) return;
    foreach ($_SESSION['flash'] as $f) {
        $cls = $f['type'] === 'error' ? 'danger' : $f['type'];
        echo '<div class="alert alert-' . e($cls) . ' alert-dismissible fade show" role="alert">'
            . e($f['msg'])
            . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
            . '</div>';
    }
    unset($_SESSION['flash']);
}

function fetch_categories(): array {
    return db()->query('SELECT * FROM categories ORDER BY sort_order, id')->fetchAll();
}

function fetch_slides_by_category(int $catId): array {
    $st = db()->prepare('SELECT * FROM slides WHERE category_id = ? ORDER BY sort_order, id');
    $st->execute([$catId]);
    return $st->fetchAll();
}

function fetch_all_slides_grouped(): array {
    $rows = db()->query(
        'SELECT s.*, c.name AS category_name FROM slides s
         JOIN categories c ON c.id = s.category_id
         ORDER BY c.sort_order, s.sort_order, s.id'
    )->fetchAll();
    $grouped = [];
    foreach ($rows as $r) {
        $grouped[$r['category_id']][] = $r;
    }
    return $grouped;
}

/**
 * Save an uploaded image. Returns the public URL to store in DB,
 * or null on no upload. Throws on error.
 */
function handle_image_upload(string $field, ?string $existing = null): ?string {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return $existing;
    }
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed (code ' . $f['error'] . ')');
    }
    if ($f['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('Image is too large (max 5MB)');
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($f['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Only JPG, PNG, WEBP, or GIF allowed');
    }
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0777, true);
    $name = bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    $dest = UPLOAD_DIR . $name;
    if (!move_uploaded_file($f['tmp_name'], $dest)) {
        throw new RuntimeException('Could not move uploaded file');
    }
    return UPLOAD_URL . $name;
}

function csrf_token(): string {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_check(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'])) {
        http_response_code(400);
        die('Invalid CSRF token.');
    }
}
