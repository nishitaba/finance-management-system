<?php
require '../config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $username = $_POST['username'];
    $password = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid credentials";
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/overrides.css">
</head><body>
<div class="container py-5">
  <div class="col-md-4 mx-auto">
    <div class="card p-4">
      <h4>Admin Sign in</h4>
      <?php if(!empty($error)) echo "<div class='alert alert-danger'>".htmlspecialchars($error)."</div>"; ?>
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?=csrf_token()?>">
        <input class="form-control mb-2" name="username" placeholder="Username">
        <input class="form-control mb-2" name="password" placeholder="Password" type="password">
        <button class="btn btn-accent w-100">Sign in</button>
      </form>
    </div>
  </div>
</div>
</body></html>
