<?php
require 'config.php';
require 'lib.php';
if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$user_id = $_SESSION['user_id'];
$acc = get_account_by_user_id($user_id);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $amount = number_format((float)$_POST['amount'], 2, '.', '');
    try {
        withdraw($acc['id'], $amount, 'User withdrawal');
        header("Location: dashboard.php");
        exit;
    } catch (Exception $e) { $error = $e->getMessage(); }
}
?>
<!doctype html><html><head>
  <meta charset="utf-8"><title>Withdraw - VaultFlow</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/overrides.css" rel="stylesheet">
</head><body>
<div class="container py-4">
  <a href="dashboard.php" class="btn btn-outline-accent">&larr; Back</a>
  <div class="card p-3">
    <h5>Withdraw</h5>
    <?php if(!empty($error)) echo "<div class='alert alert-danger'>".htmlspecialchars($error)."</div>"; ?>
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?=csrf_token()?>">
      <div class="mb-3"><input name="amount" type="number" step="0.01" class="form-control" placeholder="Amount"></div>
      <button class="btn btn-accent">Withdraw</button>
    </form>
  </div>
</div>
</body></html>
