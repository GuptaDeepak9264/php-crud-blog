<?php
require "config.php";
include "partials/header.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    if ($username && $password) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username,password) VALUES (:u,:p)");
            $stmt->execute([":u"=>$username, ":p"=>$hashed]);
            echo "<div class='alert alert-success'>Signup successful! <a href='login.php'>Login</a></div>";
        } catch (PDOException $e) {
            echo "<div class='alert alert-danger'>Username already taken.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>All fields required.</div>";
    }
}
?>
<h2>Signup</h2>
<form method="post">
  <div class="mb-3"><input type="text" name="username" placeholder="Username" class="form-control"></div>
  <div class="mb-3"><input type="password" name="password" placeholder="Password" class="form-control"></div>
  <button type="submit" class="btn btn-primary">Signup</button>
</form>
<?php include "partials/footer.php"; ?>