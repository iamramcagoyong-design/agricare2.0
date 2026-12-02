<?php
// Tiny JSON "database" inside /data, with file locking.
const DATA_DIR = __DIR__ . '/../../data/';
function read_json(string $file): array {
    $p = DATA_DIR . $file;
    if (!file_exists($p)) return [];
    $d = json_decode(file_get_contents($p), true);
    return is_array($d) ? $d : [];
}
function write_json(string $file, array $data): bool {
    $fp = fopen(DATA_DIR . $file, 'c');
    if (!$fp) return false;
    flock($fp, LOCK_EX); ftruncate($fp, 0);
    fwrite($fp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    fflush($fp); flock($fp, LOCK_UN); fclose($fp);
    return true;
}
