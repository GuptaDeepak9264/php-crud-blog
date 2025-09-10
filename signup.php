<?php
require "config.php";
include "partials/header.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm']);

    // Validation
    if (strlen($username) < 3) {
        $error = "⚠ Username must be at least 3 characters.";
    } elseif ($password !== $confirm) {
        $error = "⚠ Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "⚠ Password must be at least 6 characters.";
    } else {
        // Check if username already exists
        $check = $pdo->prepare("SELECT id FROM users WHERE username = :u");
        $check->execute([":u" => $username]);
        if ($check->fetch()) {
            $error = "⚠ Username already taken.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            try {
                $stmt = $pdo->prepare("INSERT INTO users (username,password,role) VALUES (:u,:p,:r)");
                $stmt->execute([":u"=>$username, ":p"=>$hashed, ":r"=>"user"]);
                $success = "✅ Signup successful! <a href='login.php' class='alert-link'>Login here</a>.";
            } catch (PDOException $e) {
                $error = "⚠ Error: " . htmlspecialchars($e->getMessage());
            }
        }
    }
}
?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-body p-4">
        <h2 class="text-center mb-3">Create Account ✨</h2>

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?= $error ?></div>
        <?php elseif (!empty($success)): ?>
          <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="post" novalidate>
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required minlength="3" placeholder="Choose a username">
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" required minlength="6" placeholder="Enter password">
            <div id="strengthMessage" class="form-text text-muted"></div>
          </div>

          <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="confirm" class="form-control" required placeholder="Re-enter password">
          </div>

          <button type="submit" class="btn btn-primary w-100">Sign Up</button>
        </form>

        <p class="mt-3 text-center">
          Already have an account? <a href="login.php">Login</a>
        </p>
      </div>
    </div>
  </div>
</div>

<script>
  // Simple password strength indicator
  document.getElementById("password").addEventListener("input", function () {
    const val = this.value;
    const msg = document.getElementById("strengthMessage");
    if (val.length < 6) {
      msg.textContent = "Weak 🔴 (min 6 chars)";
      msg.className = "form-text text-danger";
    } else if (!/[0-9]/.test(val) || !/[A-Z]/.test(val)) {
      msg.textContent = "Medium 🟡 (add a number & uppercase)";
      msg.className = "form-text text-warning";
    } else {
      msg.textContent = "Strong 🟢";
      msg.className = "form-text text-success";
    }
  });
</script>

<?php include "partials/footer.php"; ?>
