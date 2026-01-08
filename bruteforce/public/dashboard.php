<?php
require_once __DIR__ . '/../lib/bootstrap.php';
require_once __DIR__ . '/../lib/db.php';
require_login();

$uid = current_user_id();
$username = db()->query("SELECT username FROM users WHERE id=".(int)$uid)->fetchColumn();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Dashboard</title></head>
<body>
<h1>Dashboard</h1>
<p>Halo, <b><?=h($username)?></b></p>
<p><a href="/logout.php">Logout</a></p>
<ul>
  <li>VULN: pesan error beda → user enumeration; tanpa throttle.</li>
  <li>FIX: rate limit per IP, delay progresif, lockout sementara, pesan generik.</li>
</ul>
</body></html>
