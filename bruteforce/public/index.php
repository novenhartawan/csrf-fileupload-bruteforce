<?php
require_once __DIR__ . '/../lib/bootstrap.php';
require_once __DIR__ . '/../lib/db.php';

if (current_user_id()) { header('Location: /dashboard.php'); exit; }

$pdo = db();
$error = '';

function client_ip(): string { return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'; }

function ip_rate_limit(PDO $pdo, string $ip): void {
  $now = time();
  $st = $pdo->prepare("SELECT window_start, count FROM ip_window WHERE ip=?");
  $st->execute([$ip]);
  $r = $st->fetch(PDO::FETCH_ASSOC);

  if (!$r) {
    $pdo->prepare("INSERT INTO ip_window(ip, window_start, count) VALUES(?,?,?)")->execute([$ip,$now,1]);
    return;
  }

  $start = (int)$r['window_start'];
  $count = (int)$r['count'];

  if ($now - $start >= 60) {
    $pdo->prepare("UPDATE ip_window SET window_start=?, count=? WHERE ip=?")->execute([$now,1,$ip]);
    return;
  }

  if ($count >= 20) {
    http_response_code(429);
    echo "429 Too Many Requests - rate limit exceeded (IP)";
    exit;
  }

  $pdo->prepare("UPDATE ip_window SET count=count+1 WHERE ip=?")->execute([$ip]);
}

function attempt_key(string $ip, string $username): string {
  return $ip . ':' . strtolower($username);
}

function load_attempt(PDO $pdo, string $key): ?array {
  $st = $pdo->prepare("SELECT * FROM login_attempts WHERE key=?");
  $st->execute([$key]);
  $r = $st->fetch(PDO::FETCH_ASSOC);
  return $r ?: null;
}

function save_attempt(PDO $pdo, string $ip, string $username, int $fails, int $firstFailAt, int $lockedUntil): void {
  $key = attempt_key($ip, $username);
  $pdo->prepare("REPLACE INTO login_attempts(key, ip, username, fails, first_fail_at, locked_until) VALUES(?,?,?,?,?,?)")
      ->execute([$key,$ip,strtolower($username),$fails,$firstFailAt,$lockedUntil]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $ip = client_ip();
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  if (MODE === 'fixed') {
    ip_rate_limit($pdo, $ip);

    $key = attempt_key($ip, $username);
    $attempt = load_attempt($pdo, $key);
    $now = time();

    if ($attempt && (int)$attempt['locked_until'] > $now) {
      http_response_code(423);
      $remain = (int)$attempt['locked_until'] - $now;
      echo "Account temporarily locked. Try again in {$remain}s.";
      exit;
    }

    $fails = $attempt ? (int)$attempt['fails'] : 0;
    $delayMs = min(2000, $fails * 250);
    if ($delayMs > 0) usleep($delayMs * 1000);
  }

  $st = $pdo->prepare("SELECT id, password_hash FROM users WHERE username=?");
  $st->execute([$username]);
  $user = $st->fetch(PDO::FETCH_ASSOC);

  $ok = $user && password_verify($password, $user['password_hash']);
  if ($ok) {
    if (MODE === 'fixed') {
      $pdo->prepare("DELETE FROM login_attempts WHERE key=?")->execute([attempt_key($ip,$username)]);
    }
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    header('Location: /dashboard.php');
    exit;
  }

  if (MODE === 'vuln') {
    $error = $user ? 'Password salah.' : 'User tidak ditemukan.';
  } else {
    $key = attempt_key($ip, $username);
    $attempt = load_attempt($pdo, $key);
    $now = time();

    $fails = 1;
    $first = $now;
    $lockedUntil = 0;

    if ($attempt) {
      $first = (int)$attempt['first_fail_at'];
      if ($now - $first > 600) {
        $fails = 1;
        $first = $now;
      } else {
        $fails = (int)$attempt['fails'] + 1;
      }
    }

    if ($fails >= 5) $lockedUntil = $now + 600;

    save_attempt($pdo, $ip, $username, $fails, $first, $lockedUntil);
    $error = 'Invalid credentials.';
  }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>AuthLab Login</title></head>
<body>
<h1>AuthLab Login</h1>
<p>Mode: <b><?=h(MODE)?></b> (ubah di bruteforce/config.php)</p>
<?php if ($error): ?><p style="color:red"><?=h($error)?></p><?php endif; ?>
<form method="post">
  <label>Username <input name="username" required></label><br>
  <label>Password <input type="password" name="password" required></label><br>
  <button type="submit">Login</button>
</form>
<p>Demo: alice/alice123</p>
</body></html>
