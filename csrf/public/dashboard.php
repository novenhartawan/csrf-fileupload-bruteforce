<?php
require_once __DIR__ . '/../lib/bootstrap.php';
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/csrf.php';
require_login();

$pdo = db();
$uid = current_user_id();
$username = $pdo->query("SELECT username FROM users WHERE id=".(int)$uid)->fetchColumn();
$balance = (int)$pdo->query("SELECT balance FROM balances WHERE user_id=".(int)$uid)->fetchColumn();
$users = $pdo->query("SELECT id, username FROM users WHERE id != ".(int)$uid." ORDER BY username")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>MiniBank</title></head>
<body>
<h1>MiniBank</h1>
<p>Mode: <b><?=h(MODE)?></b> (ubah di csrf/config.php)</p>
<p>Login: <b><?=h($username)?></b> | Balance: <b><?=number_format($balance)?></b> | <a href="/logout.php">Logout</a></p>

<h2>Transfer</h2>
<form method="post" action="/transfer.php">
  <label>To:
    <select name="to_user_id" required>
      <?php foreach ($users as $u): ?>
        <option value="<?=$u['id']?>"><?=h($u['username'])?></option>
      <?php endforeach; ?>
    </select>
  </label><br>
  <label>Amount: <input type="number" name="amount" min="1" step="1" required></label><br>

  <?php if (MODE === 'fixed'): ?>
    <input type="hidden" name="_csrf" value="<?=h(csrf_token())?>">
  <?php endif; ?>

  <button type="submit">Send</button>
</form>

<h2>Transactions (last 10)</h2>
<ul>
<?php
$st = $pdo->prepare("
  SELECT t.created_at, fu.username as from_user, tu.username as to_user, t.amount
  FROM transactions t
  JOIN users fu ON fu.id=t.from_user_id
  JOIN users tu ON tu.id=t.to_user_id
  WHERE t.from_user_id=? OR t.to_user_id=?
  ORDER BY t.id DESC LIMIT 10
");
$st->execute([$uid,$uid]);
foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $t):
?>
  <li><?=h($t['created_at'])?>: <?=h($t['from_user'])?> → <?=h($t['to_user'])?> (<?=number_format((int)$t['amount'])?>)</li>
<?php endforeach; ?>
</ul>
</body></html>
