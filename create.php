<?php
require "config.php";
require "csrf.php";          // CSRF helper
include "partials/header.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=login_required");
    exit;
}

$title = '';
$content = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit("Invalid CSRF token.");
    }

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
        // Reset form fields after success
        $title = $content = '';
    }
}
?>

<h2>Create Post</h2>
<form method="post">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
  <div class="mb-3">
    <input type="text" name="title" class="form-control" placeholder="Enter title"
           value="<?= htmlspecialchars($title) ?>" required minlength="3">
  </div>
  <div class="mb-3">
    <textarea name="content" class="form-control" rows="5" placeholder="Enter content"
              required minlength="10"><?= htmlspecialchars($content) ?></textarea>
  </div>
  <button type="submit" class="btn btn-primary">Create</button>
</form>

<?php include "partials/footer.php"; ?>
