<?php
require_once __DIR__ . '/../lib/bootstrap.php';
require_once __DIR__ . '/../lib/db.php';
if (current_user_id()) { header('Location: /profile.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = trim($_POST['username'] ?? '');
  $p = $_POST['password'] ?? '';
  $st = db()->prepare("SELECT id, password_hash FROM users WHERE username=?");
  $st->execute([$u]);
  $row = $st->fetch(PDO::FETCH_ASSOC);
  if ($row && password_verify($p, $row['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$row['id'];
    header('Location: /profile.php');
    exit;
  }
  $error = 'Login gagal.';
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>ProfileApp Login</title></head>
<body>
<h1>ProfileApp Login</h1>
<p>Mode: <b><?=h(MODE)?></b> (ubah di upload/config.php)</p>
<?php if ($error): ?><p style="color:red"><?=h($error)?></p><?php endif; ?>
<form method="post">
  <label>Username <input name="username" required></label><br>
  <label>Password <input type="password" name="password" required></label><br>
  <button type="submit">Login</button>
</form>
<p>Demo: alice/alice123</p>
</body></html>
