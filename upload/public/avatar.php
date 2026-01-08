<?php
require_once __DIR__ . '/../lib/bootstrap.php';
require_once __DIR__ . '/../lib/db.php';
require_login();

$pdo = db();
$uid = current_user_id();
$row = $pdo->query("SELECT storage_path, mime FROM avatars WHERE user_id=".(int)$uid)->fetch(PDO::FETCH_ASSOC);

if (!$row) {
  header('Content-Type: image/svg+xml; charset=utf-8');
  echo '<svg xmlns="http://www.w3.org/2000/svg" width="160" height="160"><rect width="100%" height="100%" fill="#ddd"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" font-family="Arial" font-size="14">No Avatar</text></svg>';
  exit;
}

$storagePath = $row['storage_path'];
$mime = $row['mime'] ?: 'application/octet-stream';

if (MODE === 'vuln') {
  $publicUrl = '/' . str_replace('public/', '', $storagePath);
  header('Location: ' . $publicUrl);
  exit;
}

$abs = __DIR__ . '/../' . $storagePath;
if (!is_file($abs)) { http_response_code(404); exit('Not found'); }

header('Content-Type: '.$mime);
header('X-Content-Type-Options: nosniff');
header('Content-Disposition: inline; filename="avatar.png"');
readfile($abs);
