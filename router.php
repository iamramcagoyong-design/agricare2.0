<?php
// For PHP's built-in server: blocks the private folders.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (preg_match('#^/(data|app)/#', $path)) { http_response_code(403); exit('Forbidden'); }
return false;
