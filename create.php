<?php
require "config.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include "partials/header.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    if ($title && $content) {
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, user_id) VALUES (:t,:c,:u)");
        $stmt->execute([":t"=>$title, ":c"=>$content, ":u"=>$_SESSION['user_id']]);
        header("Location: index.php");
        exit;
    } else {
        echo "<div class='alert alert-danger'>All fields required.</div>";
    }
}
?>
<h2>New Post</h2>
<form method="post">
  <div class="mb-3"><input type="text" name="title" placeholder="Title" class="form-control"></div>
  <div class="mb-3"><textarea name="content" placeholder="Content" class="form-control"></textarea></div>
  <button type="submit" class="btn btn-primary">Save</button>
</form>
<?php include "partials/footer.php"; ?>