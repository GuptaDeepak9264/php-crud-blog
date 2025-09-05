<?php
require "config.php";
include "partials/header.php";

if (!isset($_SESSION['user_id'])) {
    die("⚠ Please <a href='login.php'>login</a> to create posts.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (strlen($title) < 3) {
        echo "<div class='alert alert-danger'>Title must be at least 3 characters.</div>";
    } elseif (strlen($content) < 10) {
        echo "<div class='alert alert-danger'>Content must be at least 10 characters.</div>";
    } else {
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, user_id) VALUES (:t, :c, :uid)");
        $stmt->execute([
            ":t" => $title,
            ":c" => $content,
            ":uid" => $_SESSION['user_id']
        ]);
        echo "<div class='alert alert-success'>Post created successfully!</div>";
    }
}
?>

<h2>Create Post</h2>
<form method="post">
  <div class="mb-3">
    <input type="text" name="title" class="form-control" placeholder="Enter title" required minlength="3">
  </div>
  <div class="mb-3">
    <textarea name="content" class="form-control" rows="5" placeholder="Enter content" required minlength="10"></textarea>
  </div>
  <button type="submit" class="btn btn-primary">Create</button>
</form>

<?php include "partials/footer.php"; ?>
