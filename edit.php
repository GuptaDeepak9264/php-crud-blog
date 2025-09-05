<?php
require "config.php";
include "partials/header.php";

if (!isset($_SESSION['user_id'])) {
    die("⚠ Please <a href='login.php'>login</a> to edit posts.");
}

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Invalid post ID.");
}

// Fetch post
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id=:id");
$stmt->execute([":id" => $id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Post not found.");
}

// Role check (only admin or post owner can edit)
if ($_SESSION['role'] !== 'admin' && $_SESSION['user_id'] != $post['user_id']) {
    die("Access denied.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (strlen($title) < 3) {
        echo "<div class='alert alert-danger'>Title must be at least 3 characters.</div>";
    } elseif (strlen($content) < 10) {
        echo "<div class='alert alert-danger'>Content must be at least 10 characters.</div>";
    } else {
        $stmt = $pdo->prepare("UPDATE posts SET title=:t, content=:c WHERE id=:id");
        $stmt->execute([
            ":t" => $title,
            ":c" => $content,
            ":id" => $id
        ]);
        echo "<div class='alert alert-success'>Post updated successfully!</div>";
        // Reload updated data
        $post['title'] = $title;
        $post['content'] = $content;
    }
}
?>

<h2>Edit Post</h2>
<form method="post">
  <div class="mb-3">
    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($post['title']) ?>" required minlength="3">
  </div>
  <div class="mb-3">
    <textarea name="content" class="form-control" rows="5" required minlength="10"><?= htmlspecialchars($post['content']) ?></textarea>
  </div>
  <button type="submit" class="btn btn-warning">Update</button>
</form>

<?php include "partials/footer.php"; ?>
