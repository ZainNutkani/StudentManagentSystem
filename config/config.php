<?php
// config/config.php

// Start session globally
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Load environment variables from .env
$env_path = __DIR__ . '/../.env';
if (file_exists($env_path)) {
  $lines = file($env_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  foreach ($lines as $line) {
    if (strpos(trim($line), '#') === 0) continue; // skip comments
    list($name, $value) = explode('=', $line, 2);
    $_ENV[trim($name)] = trim($value);
  }
}

echo '<pre>';
print_r($_ENV);
echo '</pre>';

?>
