<?php
require_once __DIR__ . '/../lib/bootstrap.php';
require_once __DIR__ . '/../lib/db.php';
require_login();

$pdo = db();
$uid = current_user_id();
$username = $pdo->query("SELECT username FROM users WHERE id=".(int)$uid)->fetchColumn();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Profile</title></head>
<body>
<h1>Profile</h1>
<p>Mode: <b><?=h(MODE)?></b> (ubah di upload/config.php)</p>
<p>Halo, <b><?=h($username)?></b> | <a href="/logout.php">Logout</a></p>

<h2>Avatar</h2>
<img src="/avatar.php" style="width:160px;height:160px;border:1px solid #ccc;object-fit:cover" alt="avatar">

<h2>Upload avatar</h2>
<form method="post" action="/upload.php" enctype="multipart/form-data">
  <input type="file" name="avatar" required>
  <button type="submit">Upload</button>
</form>

<?php if (MODE === 'vuln'): ?>
  <h3>public/uploads listing (VULN)</h3>
  <ul>
    <?php
      $dir = __DIR__ . '/uploads';
      if (is_dir($dir)) {
        foreach (array_diff(scandir($dir), ['.','..']) as $f) {
          $url = '/uploads/' . rawurlencode($f);
          echo '<li><a href="'.$url.'">'.h($f).'</a></li>';
        }
      }
    ?>
  </ul>
<?php endif; ?>

<p><b>Catatan:</b> VULN menyimpan file ke webroot pakai nama asli. FIX menyimpan di luar webroot + validasi + rename + re-encode.</p>
</body></html>
