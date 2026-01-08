<?php
require_once __DIR__ . '/../config.php';

$cookieParams = [
  'lifetime' => 0,
  'path' => '/',
  'domain' => '',
  'secure' => false,    // set true jika pakai https
  'httponly' => true,
  'samesite' => (MODE === 'fixed') ? 'Lax' : 'Lax', // coba Strict untuk eksperimen
];

if (PHP_VERSION_ID >= 70300) {
  session_set_cookie_params($cookieParams);
} else {
  session_set_cookie_params($cookieParams['lifetime'], $cookieParams['path'].'; samesite='.$cookieParams['samesite'], $cookieParams['domain'], $cookieParams['secure'], $cookieParams['httponly']);
}

session_start();

function current_user_id(): ?int {
  return $_SESSION['user_id'] ?? null;
}

function require_login(): void {
  if (!current_user_id()) {
    header('Location: /index.php');
    exit;
  }
}

function h(string $s): string {
  return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
