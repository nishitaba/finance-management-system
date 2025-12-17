<?php
require 'config.php';
require 'lib.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'];
    $user = get_user_by_email($email);
    if ($user && password_verify($password, $user['password'])) {
        // regenerate session id
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid credentials";
    }
}
?>
<!doctype html><html><head>
  <meta charset="utf-8"><title>Login - VaultFlow</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/overrides.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card p-4">
        <h3>Login</h3>
        <?php if(!empty($_GET['registered'])): ?>
          <div class="alert alert-success">Registration successful. Please login.</div>
        <?php endif; ?>
        <?php if(!empty($error)): ?>
          <div class="alert alert-danger"><?=htmlspecialchars($error)?></div>
        <?php endif; ?>
        <form method="post">
          <input type="hidden" name="csrf_token" value="<?=csrf_token()?>">
          <div class="mb-3"><input name="email" type="email" class="form-control" placeholder="Email"></div>
          <div class="mb-3"><input name="password" type="password" class="form-control" placeholder="Password"></div>
          <button class="btn btn-accent w-100">Login</button>
        </form>
        <small class="text-muted mt-3 d-block">Admin? <a href="admin/login_admin.php">Admin login</a></small>
      </div>
    </div>
  </div>
</div>
</body></html>
