<?php
require '../config.php';
$pass = 'iamadmin'; // change this default if needed
$hash = password_hash($pass, PASSWORD_DEFAULT);
$ok = false;
try {
    $pdo->prepare("UPDATE admins SET password = ? WHERE username = 'nishita'")->execute([$hash]);
    $ok = true;
} catch (Exception $e) {
    $err = $e->getMessage();
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Admin Info</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/overrides.css">
</head><body>
<div class="container py-5">
  <div class="col-md-6 mx-auto">
    <div class="card p-4 text-center">
      <h4>Admin setup</h4>
      <?php if(!empty($ok)): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> Admin password has been set to the default.</div>
        <p class="small text-muted">For security, change the password immediately via the admin panel.</p>
      <?php else: ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> Failed to update admin password.</div>
        <?php if(!empty($err)) echo '<pre>'.htmlspecialchars($err).'</pre>'; ?>
      <?php endif; ?>
      <a class="btn btn-accent mt-3" href="login_admin.php">Go to Admin Login</a>
    </div>
  </div>
</div>
</body></html>
<?php
require '../config.php';
$pass = 'iamadmin'; // change
$hash = password_hash($pass, PASSWORD_DEFAULT);
$pdo->prepare("UPDATE admins SET password = ? WHERE username = 'nishita'")->execute([$hash]);
echo "Admin password set\n";
