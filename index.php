<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>VaultFlow - Modern Banking</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/overrides.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light py-3 px-5 mb-5">
  <a class="navbar-brand" href="#">VaultFlow</a>
  <div class="ms-auto">
    <a class="btn btn-outline-accent me-2" href="register.php">Register</a>
    <a class="btn btn-outline-accent" href="login.php">Login</a>
  </div>
</nav>

<main class="container">
  <div class="row align-items-center">
    <div class="col-md-6">
      <h1 class="display-4 hero-title">Banking, Simplified</h1>
      <p class="lead">Securely manage your money with ease. Deposit, withdraw, transfer, and track your transactions effortlessly.</p>
      <a href="register.php" class="btn btn-accent btn-lg mt-3">Get Started</a>
    </div>
    <div class="col-md-6 text-center">
      <img src="assets/bankimage.png" class="img-fluid" alt="Modern banking illustration">
    </div>
  </div>
</main>

<footer class="mt-5">
  &copy; <?=date('Y')?> VaultFlow. All rights reserved.
</footer>
</body>
</html>
