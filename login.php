<?php
require "config.php";
include "partials/header.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=:u");
    $stmt->execute([":u"=>$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($password,$user['password'])) {
        $_SESSION['user_id']=$user['id'];
        $_SESSION['username']=$user['username'];
        header("Location: index.php");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Invalid login.</div>";
    }
}
?>
<h2>Login</h2>
<form method="post">
  <div class="mb-3"><input type="text" name="username" placeholder="Username" class="form-control"></div>
  <div class="mb-3"><input type="password" name="password" placeholder="Password" class="form-control"></div>
  <button type="submit" class="btn btn-success">Login</button>
</form>
<?php include "partials/footer.php"; ?>