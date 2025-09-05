<?php
require "config.php";
include "partials/header.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Validation
    if (strlen($username) < 3) {
        echo "<div class='alert alert-danger'>Username must be at least 3 characters.</div>";
    } elseif (strlen($password) < 6) {
        echo "<div class='alert alert-danger'>Password must be at least 6 characters.</div>";
    } else {
        // Check if username already exists
        $check = $pdo->prepare("SELECT id FROM users WHERE username = :u");
        $check->execute([":u" => $username]);
        if ($check->fetch()) {
            echo "<div class='alert alert-danger'>Username already taken.</div>";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            try {
                $stmt = $pdo->prepare("INSERT INTO users (username,password,role) VALUES (:u,:p,:r)");
                $stmt->execute([":u"=>$username, ":p"=>$hashed, ":r"=>"user"]);
                echo "<div class='alert alert-success'>Signup successful! <a href='login.php'>Login</a></div>";
            } catch (PDOException $e) {
                echo "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
            }
        }
    }
}
?>
<h2>Signup</h2>
<form method="post">
  <div class="mb-3"><input type="text" name="username" class="form-control" required minlength="3"></div>
  <div class="mb-3"><input type="password" name="password" class="form-control" required minlength="6"></div>
  <button type="submit" class="btn btn-primary">Signup</button>
</form>
<?php include "partials/footer.php"; ?>
