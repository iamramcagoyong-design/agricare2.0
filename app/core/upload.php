<?php
// Safe image upload: JPG/PNG/WEBP only, max 5 MB each, random file names.
const UPLOAD_DIR = __DIR__ . '/../../public/uploads/';

// Stores one uploaded file array. Returns [publicPath|null, error|null].
function store_image(array $f): array {
    if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) return [null, 'Upload failed. Photos must be under 2 MB each.'];
    if ($f['size'] > 5 * 1024 * 1024) return [null, 'Each image must be 5 MB or less'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext) return [null, 'Only JPG, PNG or WEBP images are allowed'];
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
    $name = bin2hex(random_bytes(8)) . '.' . $ext;
    move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $name);
    return ['public/uploads/' . $name, null];
}
// One optional file input.
function handle_upload(string $field): array {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return [null, null];
    return store_image($_FILES[$field]);
}
// Several files from <input name="field[]">. Returns [paths[], error|null].
function handle_uploads(string $field, int $max = 3): array {
    $paths = [];
    foreach ((array)($_FILES[$field]['name'] ?? []) as $i => $_) {
        if ($_FILES[$field]['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
        if (count($paths) >= $max) break;
        [$p, $err] = store_image(['tmp_name' => $_FILES[$field]['tmp_name'][$i], 'error' => $_FILES[$field]['error'][$i], 'size' => $_FILES[$field]['size'][$i]]);
        if ($err) { foreach ($paths as $x) delete_upload($x); return [[], $err]; }
        $paths[] = $p;
    }
    return [$paths, null];
}
function delete_upload(?string $path): void {
    if ($path && str_contains($path, 'uploads/')) @unlink(UPLOAD_DIR . basename($path));
}
