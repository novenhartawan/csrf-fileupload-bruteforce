<?php
require_once __DIR__ . '/lib/db.php';
@mkdir(__DIR__ . '/data', 0777, true);

$pdo = db();
$pdo->exec("
CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  username TEXT UNIQUE NOT NULL,
  password_hash TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS login_attempts (
  key TEXT PRIMARY KEY,
  ip TEXT NOT NULL,
  username TEXT NOT NULL,
  fails INTEGER NOT NULL,
  first_fail_at INTEGER NOT NULL,
  locked_until INTEGER NOT NULL
);
CREATE TABLE IF NOT EXISTS ip_window (
  ip TEXT PRIMARY KEY,
  window_start INTEGER NOT NULL,
  count INTEGER NOT NULL
);
");

$hash = password_hash('alice123', PASSWORD_DEFAULT);
$pdo->prepare("INSERT OR IGNORE INTO users(username,password_hash) VALUES(?,?)")->execute(['alice',$hash]);

echo "AuthLab DB initialized. Login: alice/alice123
";
