<?php
require "config.php";
include "partials/header.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$limit = 5;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

$search = trim($_GET['search'] ?? "");
$where = "";
$params = [];

if ($search !== "") {
    $where = "WHERE posts.title LIKE :s OR posts.content LIKE :s";
    $params[':s'] = "%$search%";
}

// Count total posts
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM posts $where");
$countStmt->execute($params);
$totalPosts = (int)$countStmt->fetchColumn();
$totalPages = max(1, ceil($totalPosts / $limit));

// If user tries to access page beyond limit, redirect
if ($page > $totalPages) {
    header("Location: ?page=$totalPages&search=" . urlencode($search));
    exit;
}

// Get posts with pagination
$sql = "SELECT posts.*, users.username 
        FROM posts 
        JOIN users ON posts.user_id = users.id
        $where 
        ORDER BY posts.created_at DESC 
        LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}
$stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Posts</h2>

<form method="get" class="mb-3">
  <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" 
         placeholder="Search posts..." class="form-control" />
</form>

<?php if (empty($posts)): ?>
  <div class="alert alert-info">No posts found.</div>
<?php else: ?>
  <?php foreach ($posts as $post): ?>
  <div class="card mb-3">
    <div class="card-body">
      <h5 class="card-title"><?= htmlspecialchars($post['title']) ?></h5>
      <p class="card-text"><?= nl2br(htmlspecialchars(substr($post['content'],0,200))) ?>...</p>
      <small class="text-muted">
        By <?= htmlspecialchars($post['username']) ?> 
        on <?= date("M d, Y H:i", strtotime($post['created_at'])) ?>
      </small><br>
      <?php if (isset($_SESSION['role']) && ($_SESSION['role'] === 'admin' || $_SESSION['user_id'] == $post['user_id'])): ?>
        <a href="edit.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
        <!-- Safer to use a form with POST + CSRF instead of GET -->
        <form action="delete.php" method="post" style="display:inline;" 
              onsubmit="return confirm('Delete this post?');">
          <input type="hidden" name="id" value="<?= $post['id'] ?>">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <button type="submit" class="btn btn-sm btn-danger">Delete</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
<?php endif; ?>

<nav>
  <ul class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
      <li class="page-item <?= $i == $page ? 'active' : '' ?>">
        <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>

<?php include "partials/footer.php"; ?>
