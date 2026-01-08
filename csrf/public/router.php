<?php
$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$file = __DIR__ . $path;

if ($path !== "/" && is_file($file)) {
  return false;
}

$target = __DIR__ . $path;
if (is_file($target)) {
  require $target;
  return true;
}

http_response_code(404);
echo "404 Not Found";
