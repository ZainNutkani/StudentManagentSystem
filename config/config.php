<?php
// config/config.php

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}


$env_path = __DIR__ . '/../.env';
if (file_exists($env_path)) {
    foreach (file($env_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if ($line[0] === '#'){
          continue;
        } 
        [$key, $value] = explode('=', $line, 2);
        $_ENV[trim($key)] = trim($value);
    }
}
?>