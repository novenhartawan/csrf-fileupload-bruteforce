<?php
function csrf_token(): string {
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf_token'];
}

function csrf_verify(): void {
  $sent = $_POST['_csrf'] ?? '';
  $ok = is_string($sent) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $sent);
  if (!$ok) {
    http_response_code(403);
    echo "403 Forbidden - CSRF validation failed";
    exit;
  }
}

// Optional extra defense (not a replacement for tokens)
function enforce_same_origin(): void {
  $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
  $referer = $_SERVER['HTTP_REFERER'] ?? '';
  $host = $_SERVER['HTTP_HOST'] ?? '';
  $expected = 'http://' . $host;

  if ($origin) {
    if ($origin !== $expected) {
      http_response_code(403);
      echo "403 Forbidden - Bad Origin";
      exit;
    }
  } elseif ($referer) {
    if (strpos($referer, $expected . '/') !== 0) {
      http_response_code(403);
      echo "403 Forbidden - Bad Referer";
      exit;
    }
  }
}
