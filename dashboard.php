<?php
require 'config.php';
require 'lib.php';
if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$user_id = $_SESSION['user_id'];
// fetch user info
$stmt = $pdo->prepare("SELECT u.*, a.id as acc_id, a.balance FROM users u JOIN accounts a ON a.user_id = u.id WHERE u.id = ?");
$stmt->execute([$user_id]);
$me = $stmt->fetch();
?>
<!doctype html><html><head>
  <meta charset="utf-8"><title>Dashboard - VaultFlow</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/overrides.css" rel="stylesheet">
</head><body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="#">VaultFlow</a>
    <div>
      <a class="btn btn-danger" href="logout.php">Logout</a>
    </div>
  </div>
</nav>
<main class="container py-4">
  <div class="row">
    <div class="col-md-4">
      <div class="card p-3">
        <h5 style='color:white;'>Welcome, <?=htmlspecialchars($me['name'])?></h5>
        <p><strong>Balance:</strong> ₹<?=number_format($me['balance'],2)?></p>
        <p><strong>Account ID:</strong> <?=htmlspecialchars($me['acc_id'])?></p>
      </div>
    </div>
    <div class="col-md-8">
      <div class="card p-3 mb-3">
        <h5 style='color:white;'>Quick actions</h5>
        <div class="row">
          <div class="col-sm-4">
            <a class="btn btn-accent w-100" href="deposit.php">Deposit</a>
          </div>
          <div class="col-sm-4">
            <a class="btn btn-accent w-100" href="withdraw.php">Withdraw</a>
          </div>
          <div class="col-sm-4">
            <a class="btn btn-accent w-100" href="transfer.php">Transfer</a>
          </div>
        </div>
      </div>

      <div class="card p-3">
        <h5 style='color:white;'>Recent transactions</h5>
        <?php
        $stmt = $pdo->prepare("SELECT t.*, a1.user_id as from_user, a2.user_id as to_user
                               FROM transactions t
                               LEFT JOIN accounts a1 ON t.from_account = a1.id
                               LEFT JOIN accounts a2 ON t.to_account = a2.id
                               WHERE t.from_account = ? OR t.to_account = ?
                               ORDER BY t.created_at DESC LIMIT 10");
        $stmt->execute([$me['acc_id'],$me['acc_id']]);
        $txs = $stmt->fetchAll();
        if (!$txs) {
            echo "<p class='text-muted'>No transactions yet.</p>";
        } else {
            echo "<ul class='list-group'>";
            foreach($txs as $t) {
                $label = ucfirst($t['type']);
                echo "<li class='list-group-item d-flex justify-content-between align-items-start'>";
                echo "<div><strong>{$label}</strong> - ".htmlspecialchars($t['description'])."<br><small class='text-muted'>{$t['created_at']}</small></div>";
                echo "<div><strong>₹".number_format($t['amount'],2)."</strong></div>";
                echo "</li>";
            }
            echo "</ul>";
        }
        ?>
      </div>
    </div>
  </div>
  
</main>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Simple fade-in animations
  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll('.card').forEach(card => {
      card.style.opacity = 0;
      card.style.transform = 'translateY(20px)';
      setTimeout(() => {
        card.style.transition = 'all 0.5s ease';
        card.style.opacity = 1;
        card.style.transform = 'translateY(0)';
      }, 200);
    });
  });
</script></html>
