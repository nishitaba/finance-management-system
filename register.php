<?php
require 'config.php';
require 'lib.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $name = trim($_POST['name']);
    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'];
    if (empty($name) || empty($email) || empty($password)) $errors[] = "All fields are required";
    if (get_user_by_email($email)) $errors[] = "Email already registered";
    if (!$errors) {
        create_user($name, $email, $password);
        header("Location: login.php?registered=1");
        exit;
    }
}
?>
<!doctype html>
<html><head>
  <meta charset="utf-8">
  <title>Register - VaultFlow</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/overrides.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card p-4 shadow-sm">
        <h3>Create account</h3>
        <?php if($errors): ?>
          <div class="alert alert-danger"><?=htmlspecialchars(implode(', ', $errors))?></div>
        <?php endif; ?>
        <form method="post">
          <input type="hidden" name="csrf_token" value="<?=csrf_token()?>">
          <div class="mb-3"><input name="name" class="form-control" placeholder="Full name"></div>
          <div class="mb-3"><input name="email" type="email" class="form-control" placeholder="Email"></div>
          <div class="mb-3"><input name="password" type="password" class="form-control" placeholder="Password"></div>
          <button class="btn btn-accent w-100">Register</button>
        </form>
        <small class="text-muted mt-3 d-block">Already have account? <a href="login.php">Login</a></small>
      </div>
    </div>
  </div>
</div>
</body></html>
