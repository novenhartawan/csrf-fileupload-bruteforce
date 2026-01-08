<?php
require_once __DIR__ . '/../lib/bootstrap.php';
require_once __DIR__ . '/../lib/db.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method Not Allowed'); }
if (!isset($_FILES['avatar'])) { http_response_code(400); exit('No file'); }

$f = $_FILES['avatar'];
if ($f['error'] !== UPLOAD_ERR_OK) { http_response_code(400); exit('Upload error: '.$f['error']); }

$pdo = db();
$uid = current_user_id();

if (MODE === 'vuln') {
  $name = basename($f['name']);
  $destDir = __DIR__ . '/uploads';
  @mkdir($destDir, 0777, true);
  $destPath = $destDir . '/' . $name;

  if (!move_uploaded_file($f['tmp_name'], $destPath)) {
    http_response_code(500);
    exit('Failed to move upload');
  }

  $pdo->prepare("REPLACE INTO avatars(user_id, storage_path, mime, updated_at) VALUES(?,?,?,?)")
      ->execute([$uid, 'public/uploads/'.$name, 'application/octet-stream', gmdate('c')]);

  header('Location: /profile.php');
  exit;
}

// FIXED
$maxBytes = 2 * 1024 * 1024;
if ($f['size'] > $maxBytes) { http_response_code(400); exit('File too large (max 2MB)'); }

$fi = new finfo(FILEINFO_MIME_TYPE);
$mime = $fi->file($f['tmp_name']);

$allowed = ['image/jpeg','image/png'];
if (!in_array($mime, $allowed, true)) { http_response_code(400); exit('Invalid type. Only JPEG/PNG.'); }

$imgInfo = @getimagesize($f['tmp_name']);
if ($imgInfo === false) { http_response_code(400); exit('Invalid image content.'); }

$random = bin2hex(random_bytes(16));
$outName = $random . '.png';
$outMime = 'image/png';

$storageDir = __DIR__ . '/../storage/uploads';
@mkdir($storageDir, 0777, true);
$outPath = $storageDir . '/' . $outName;

// re-encode to PNG
$src = null;
if ($mime === 'image/jpeg') $src = @imagecreatefromjpeg($f['tmp_name']);
if ($mime === 'image/png') $src = @imagecreatefrompng($f['tmp_name']);
if (!$src) { http_response_code(400); exit('Failed to decode image'); }

$w = imagesx($src); $h = imagesy($src);
$maxSide = 512;
$scale = min($maxSide/$w, $maxSide/$h, 1.0);
$newW = (int)floor($w*$scale);
$newH = (int)floor($h*$scale);

$dst = imagecreatetruecolor($newW, $newH);
imagealphablending($dst, false);
imagesavealpha($dst, true);
imagecopyresampled($dst, $src, 0,0,0,0, $newW,$newH, $w,$h);

if (!imagepng($dst, $outPath, 6)) { http_response_code(500); exit('Failed to save image'); }
imagedestroy($src); imagedestroy($dst);

$pdo->prepare("REPLACE INTO avatars(user_id, storage_path, mime, updated_at) VALUES(?,?,?,?)")
    ->execute([$uid, 'storage/uploads/'.$outName, $outMime, gmdate('c')]);

header('Location: /profile.php');
