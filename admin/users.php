<?php
require '../config.php';
require '../lib.php';
if (empty($_SESSION['admin_id'])) { header('Location: login_admin.php'); exit; }

// admin adjust: simple credit/debit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['adjust'])) {
    check_csrf();
    $acc_id = (int)$_POST['acc_id'];
    $amount = number_format((float)$_POST['amount'],2,'.','');
    $action = $_POST['action']; // credit or debit
    try {
        if ($action === 'credit') {
            deposit($acc_id, $amount, 'Admin credit');
        } else {
            withdraw($acc_id, $amount, 'Admin debit');
        }
        $msg = "Adjustment applied";
    } catch (Exception $e) { $err = $e->getMessage(); }
}

// Delete user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    check_csrf();
    $user_id = (int)$_POST['user_id'];
    try {
        $pdo->prepare("DELETE FROM accounts WHERE user_id = ?")->execute([$user_id]);
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$user_id]);
        $msg = "User deleted successfully";
    } catch (Exception $e) { $err = $e->getMessage(); }
}

$users = $pdo->query("SELECT u.id as user_id, u.name, u.email, a.id as acc_id, a.balance FROM users u JOIN accounts a ON u.id = a.user_id ORDER BY u.id DESC")->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Manage users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/overrides.css">
</head><body>
<div class="container py-5">
  <a href="dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
  <h1 class="page-header"><i class="fas fa-users-cog"></i> Manage Users</h1>
  
  <?php if(!empty($msg)) echo "<div class='alert alert-success'><i class='fas fa-check-circle'></i> $msg</div>";
        if(!empty($err)) echo "<div class='alert alert-danger'><i class='fas fa-exclamation-circle'></i> $err</div>"; ?>
  
  <div class="table-container">
    <table class="table">
      <thead><tr><th><i class="fas fa-id-card"></i> ID</th><th><i class="fas fa-user"></i> Name</th><th><i class="fas fa-envelope"></i> Email</th><th><i class="fas fa-credit-card"></i> Account</th><th><i class="fas fa-coins"></i> Balance</th><th><i class="fas fa-cogs"></i> Actions</th></tr></thead>
      <tbody>
      <?php foreach($users as $u): ?>
        <tr>
          <td class="user-id"><?=htmlspecialchars($u['user_id'])?></td>
          <td><?=htmlspecialchars($u['name'])?></td>
          <td><?=htmlspecialchars($u['email'])?></td>
          <td><?=htmlspecialchars($u['acc_id'])?></td>
          <td class="balance">₹<?=number_format($u['balance'],2)?></td>
          <td>
            <div class="actions-cell">
              <form method="post" style="display:inline-block">
                <input type="hidden" name="csrf_token" value="<?=csrf_token()?>">
                <input type="hidden" name="acc_id" value="<?=htmlspecialchars($u['acc_id'])?>">
                <input type="number" step="0.01" name="amount" placeholder="Amount" class="form-control d-inline-block" style="width:90px">
                <select name="action" class="form-select d-inline-block" style="width:100px">
                  <option value="credit">Credit</option>
                  <option value="debit">Debit</option>
                </select>
                <button name="adjust" class="btn btn-apply">Apply</button>
              </form>
              <button class="btn btn-delete" data-bs-toggle="modal" data-bs-target="#deleteModal" onclick="document.getElementById('deleteUserId').value=<?=$u['user_id']?>;document.getElementById('deleteUserName').textContent='<?=htmlspecialchars($u['name'])?>'" title="Delete this user">
                <i class="fas fa-trash"></i> Delete
              </button>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-exclamation-triangle"></i> Confirm Delete</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to delete <strong id="deleteUserName"></strong>?</p>
        <p class="text-muted mb-0"><small><i class="fas fa-info-circle"></i> This action cannot be undone. All associated accounts and data will be deleted.</small></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-accent" data-bs-dismiss="modal">Cancel</button>
        <form method="post" style="display:inline">
          <input type="hidden" name="csrf_token" value="<?=csrf_token()?>">
          <input type="hidden" id="deleteUserId" name="user_id">
          <button type="submit" name="delete_user" class="btn btn-danger"><i class="fas fa-trash"></i> Delete User</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
