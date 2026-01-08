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
CREATE TABLE IF NOT EXISTS balances (
  user_id INTEGER PRIMARY KEY,
  balance INTEGER NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS transactions (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  from_user_id INTEGER NOT NULL,
  to_user_id INTEGER NOT NULL,
  amount INTEGER NOT NULL,
  created_at TEXT NOT NULL,
  FOREIGN KEY (from_user_id) REFERENCES users(id),
  FOREIGN KEY (to_user_id) REFERENCES users(id)
);
");

function upsert_user(PDO $pdo, string $username, string $pass, int $balance): void {
  $hash = password_hash($pass, PASSWORD_DEFAULT);
  $pdo->prepare("INSERT OR IGNORE INTO users(username,password_hash) VALUES(?,?)")->execute([$username,$hash]);
  $id = (int)$pdo->query("SELECT id FROM users WHERE username=" . $pdo->quote($username))->fetchColumn();
  $pdo->prepare("INSERT OR IGNORE INTO balances(user_id,balance) VALUES(?,?)")->execute([$id,$balance]);
}

upsert_user($pdo, 'alice', 'alice123', 1000000);
upsert_user($pdo, 'bob', 'bob123', 500000);
upsert_user($pdo, 'attacker', 'attacker123', 0);

echo "CSRF MiniBank DB initialized. Users: alice/alice123, bob/bob123, attacker/attacker123
";
