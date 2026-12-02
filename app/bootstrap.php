<?php
// Loads everything. Every page starts here.
require __DIR__ . '/core/config.php';
require __DIR__ . '/core/helpers.php';
require __DIR__ . '/core/auth.php';
require __DIR__ . '/core/storage.php';
require __DIR__ . '/core/upload.php';
foreach (glob(__DIR__ . '/models/*.php') as $f) require $f;
foreach (glob(__DIR__ . '/controllers/*.php') as $f) require $f;

// Shows a view from app/views with $data as variables.
function view(string $name, array $data = []): void {
    extract($data);
    require __DIR__ . "/views/$name.php";
}
