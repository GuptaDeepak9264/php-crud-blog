<?php
require "config.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include "partials/header.php";

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Post ID missing.");
}
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id=:id AND user_id=:uid");
$stmt->execute([":id"=>$id, ":uid"=>$_SESSION['user_id']]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Post not found or access denied.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    if ($title && $content) {
        $stmt = $pdo->prepare("UPDATE posts SET title=:t, content=:c WHERE id=:id");
        $stmt->execute([":t"=>$title, ":c"=>$content, ":id"=>$id]);
        header("Location: index.php");
        exit;
    } else {
        echo "<div class='alert alert-danger'>All fields required.</div>";
    }
}
?>
<h2>Edit Post</h2>
<form method="post">
  <div class="mb-3"><input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" class="form-control"></div>
  <div class="mb-3"><textarea name="content" class="form-control"><?= htmlspecialchars($post['content']) ?></textarea></div>
  <button type="submit" class="btn btn-primary">Update</button>
</form>
<?php include "partials/footer.php"; ?>