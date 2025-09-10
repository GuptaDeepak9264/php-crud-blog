<?php
require "config.php";
require "csrf.php";       // <-- CSRF helper
include "partials/header.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=login_required");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id || !ctype_digit($id)) {
    exit("Invalid post ID.");
}

// Fetch post
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = :id");
$stmt->execute([":id" => $id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    exit("Post not found.");
}

// Role check (only admin or post owner can edit)
if ($_SESSION['role'] !== 'admin' && $_SESSION['user_id'] != $post['user_id']) {
    http_response_code(403);
    exit("Access denied.");
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit("Invalid CSRF token");
    }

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
  <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
  <div class="mb-3">
    <input type="text" name="title" class="form-control" 
           value="<?= htmlspecialchars($post['title']) ?>" 
           required minlength="3">
  </div>
  <div class="mb-3">
    <textarea name="content" class="form-control" rows="5" 
              required minlength="10"><?= htmlspecialchars($post['content']) ?></textarea>
  </div>
  <button type="submit" class="btn btn-warning">Update</button>
</form>

<?php include "partials/footer.php"; ?>
