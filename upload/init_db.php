<?php
require_once __DIR__ . '/lib/db.php';
@mkdir(__DIR__ . '/data', 0777, true);
@mkdir(__DIR__ . '/public/uploads', 0777, true);
@mkdir(__DIR__ . '/storage/uploads', 0777, true);

$pdo = db();
$pdo->exec("
CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  username TEXT UNIQUE NOT NULL,
  password_hash TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS avatars (
  user_id INTEGER PRIMARY KEY,
  storage_path TEXT NOT NULL,
  mime TEXT NOT NULL,
  updated_at TEXT NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
");

$hash = password_hash('alice123', PASSWORD_DEFAULT);
$pdo->prepare("INSERT OR IGNORE INTO users(username,password_hash) VALUES(?,?)")->execute(['alice',$hash]);

echo "Upload ProfileApp DB initialized. Login: alice/alice123
";
