<?php
require 'config.php';
require 'lib.php';

// Allow both regular users and admins
if (empty($_SESSION['user_id']) && empty($_SESSION['admin_id'])) { 
  header('Location: login.php'); 
  exit; 
}

// Determine if it's an admin or regular user
$is_admin = !empty($_SESSION['admin_id']);

if ($is_admin) {
  // Admin viewing all transactions
  $stmt = $pdo->query("SELECT t.*, a1.user_id as from_user, a2.user_id as to_user
             FROM transactions t
             LEFT JOIN accounts a1 ON t.from_account = a1.id
             LEFT JOIN accounts a2 ON t.to_account = a2.id
             ORDER BY t.created_at DESC");
} else {
  // Regular user viewing their own transactions
  $acc = get_account_by_user_id($_SESSION['user_id']);
  $stmt = $pdo->prepare("SELECT t.*, a1.user_id as from_user, a2.user_id as to_user
               FROM transactions t
               LEFT JOIN accounts a1 ON t.from_account = a1.id
               LEFT JOIN accounts a2 ON t.to_account = a2.id
               WHERE t.from_account = ? OR t.to_account = ?
               ORDER BY t.created_at DESC");
  $stmt->execute([$acc['id'],$acc['id']]);
}

$txs = $stmt->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Transactions</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/overrides.css" rel="stylesheet">
</head><body>
<div class="container py-4">
  <a href="dashboard.php" class="btn btn-outline-accent">&larr; Back</a>
  <div class="card p-3">
    <h5>All transactions</h5>
    <?php if(!$txs) echo "<p class='text-muted'>No transactions</p>"; else { ?>
      <table class="table">
        <thead><tr><th>When</th><th>Type</th><th>Amount</th><th>Description</th></tr></thead>
        <tbody>
        <?php foreach($txs as $t): ?>
          <tr>
            <td><?=htmlspecialchars($t['created_at'])?></td>
            <td><?=htmlspecialchars($t['type'])?></td>
            <td>₹<?=number_format($t['amount'],2)?></td>
            <td><?=htmlspecialchars($t['description'])?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php } ?>
  </div>
</div>
</body></html>
