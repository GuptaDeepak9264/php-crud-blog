<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Mini Blog</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">Mini Blog</a>
    <div>
      <?php if (isset($_SESSION['user_id'])): ?>
        <span class="text-white me-2">Welcome, <?= htmlspecialchars($_SESSION['username']) ?></span>
        <a href="create.php" class="btn btn-success btn-sm">+ New Post</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-light btn-sm">Login</a>
        <a href="signup.php" class="btn btn-warning btn-sm">Signup</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class="container">