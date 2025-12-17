<?php
require '../config.php';
if (empty($_SESSION['admin_id'])) { header('Location: login_admin.php'); exit; }
$stats = [
    'users' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'total_balance' => $pdo->query("SELECT COALESCE(SUM(balance),0) FROM accounts")->fetchColumn(),
    'transactions' => $pdo->query("SELECT COUNT(*) FROM transactions")->fetchColumn()
];
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin - dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/overrides.css">
</head><body>
<nav class="navbar navbar-light"><div class="container">
  <a class="navbar-brand" href="#"><i class="fas fa-shield-alt"></i> VaultFlow admin</a>
  <div><a class="btn logout-btn" href="../logout.php">Logout</a></div>
</div></nav>
<div class="container py-4">
  <div class="row">
    <div class="col-md-4 mb-4">
      <div class="card stat-card">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-label">Total Users</div>
        <div class="stat-value"><?=htmlspecialchars($stats['users'])?></div>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card stat-card">
        <div class="stat-icon"><i class="fas fa-wallet"></i></div>
        <div class="stat-label">Total Balance</div>
        <div class="stat-value">₹<?=number_format($stats['total_balance'],2)?></div>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card stat-card">
        <div class="stat-icon"><i class="fas fa-exchange-alt"></i></div>
        <div class="stat-label">Transactions</div>
        <div class="stat-value"><?=htmlspecialchars($stats['transactions'])?></div>
      </div>
    </div>
  </div>

  <div class="action-section">
    <h5>Quick Actions</h5>
    <a class="btn btn-action" href="users.php"><i class="fas fa-users-cog"></i> Manage users</a>
    <a class="btn btn-action" href="../transactions.php"><i class="fas fa-list"></i> View transactions</a>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
