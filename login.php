<?php
require "config.php";
include "partials/header.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = "";
$success = "";

// Show logout message
if (isset($_GET['logout'])) {
    $success = "✅ You have been logged out successfully.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? "");
    $password = trim($_POST['password'] ?? "");
    $csrf     = $_POST['csrf'] ?? "";

    if (!isset($_SESSION['csrf']) || $csrf !== $_SESSION['csrf']) {
        die("Invalid CSRF token.");
    }

    if ($username && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u LIMIT 1");
        $stmt->execute([":u" => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Please enter both fields.";
    }
}

// Generate CSRF token
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
?>

<div class="auth-container">
  <div class="auth-card shadow-lg p-4 rounded-3">
    <h2 class="text-center mb-4">🔑 Login</h2>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="post">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
      <div class="mb-3">
        <input type="text" name="username" class="form-control form-control-lg" required placeholder="Enter username">
      </div>
      <div class="mb-3">
        <input type="password" name="password" class="form-control form-control-lg" required placeholder="Enter password">
      </div>
      <button type="submit" class="btn btn-success w-100 btn-lg">Login</button>
    </form>

    <div class="text-center mt-3">
      <small>Don’t have an account? <a href="signup.php">Signup here</a></small>
    </div>
  </div>
</div>

<style>
  body {
    background: linear-gradient(135deg, #f3f9ff, #dbeafe);
    font-family: "Segoe UI", sans-serif;
  }
  .auth-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 80vh;
  }
  .auth-card {
    background: #fff;
    max-width: 400px;
    width: 100%;
    border-radius: 1rem;
  }
  .btn {
    border-radius: 50px;
  }
</style>

<?php include "partials/footer.php"; ?>
