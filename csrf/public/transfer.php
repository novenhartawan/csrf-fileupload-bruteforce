<?php
require_once __DIR__ . '/../lib/bootstrap.php';
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/csrf.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method Not Allowed'); }

if (MODE === 'fixed') {
  enforce_same_origin();
  csrf_verify();
}

$from = current_user_id();
$to = (int)($_POST['to_user_id'] ?? 0);
$amount = (int)($_POST['amount'] ?? 0);

if ($to <= 0 || $amount <= 0) { http_response_code(400); exit('Bad Request'); }

$pdo = db();
$pdo->beginTransaction();

$fromBal = (int)$pdo->query("SELECT balance FROM balances WHERE user_id=".(int)$from)->fetchColumn();
if ($fromBal < $amount) {
  $pdo->rollBack();
  http_response_code(400);
  exit('Insufficient balance');
}

$pdo->prepare("UPDATE balances SET balance=balance-? WHERE user_id=?")->execute([$amount,$from]);
$pdo->prepare("UPDATE balances SET balance=balance+? WHERE user_id=?")->execute([$amount,$to]);
$pdo->prepare("INSERT INTO transactions(from_user_id,to_user_id,amount,created_at) VALUES(?,?,?,?)")
    ->execute([$from,$to,$amount, gmdate('c')]);

$pdo->commit();
header('Location: /dashboard.php');
