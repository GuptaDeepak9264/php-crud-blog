<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Mini Blog</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
   <link href="assets/style.css" rel="stylesheet">

  <style>
    body {
      font-family: "Poppins", sans-serif;
      background: #f8fafc;
    }
    .navbar {
      background: linear-gradient(90deg, #1d4ed8, #3b82f6);
    }
    .navbar .nav-link, .navbar-brand {
      color: #fff !important;
      font-weight: 500;
    }
    .navbar .btn {
      border-radius: 50px;
      font-size: 0.9rem;
    }
    .flash-message {
      position: fixed;
      top: 80px;
      right: 20px;
      min-width: 250px;
      z-index: 1055;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark mb-4 shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">📝 Mini Blog</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <?php if (isset($_SESSION['user_id'])): ?>
          <li class="nav-item me-2 text-white">
            Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
          </li>
          <li class="nav-item me-2">
            <a href="create.php" class="btn btn-success btn-sm">+ New Post</a>
          </li>
          <li class="nav-item">
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
          </li>
        <?php else: ?>
          <li class="nav-item me-2">
            <a href="login.php" class="btn btn-light btn-sm">Login</a>
          </li>
          <li class="nav-item">
            <a href="signup.php" class="btn btn-warning btn-sm">Signup</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <!-- Flash messages -->
  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="flash-message">
      <?php foreach ($_SESSION['flash'] as $type => $msg): ?>
        <div class="alert alert-<?= $type ?> alert-dismissible fade show" role="alert">
          <?= htmlspecialchars($msg) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endforeach; unset($_SESSION['flash']); ?>
    </div>
  <?php endif; ?>
