<?php
require 'config.php';
session_start();

// CSRF check (must include csrf.php helpers)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_check($_POST['csrf'] ?? '')) {
    http_response_code(400);
    exit("Invalid request.");
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=login_required");
    exit;
}

$id = $_POST['id'] ?? null;
if (!$id || !ctype_digit($id)) {
    exit("Invalid post ID.");
}

// Fetch post and check ownership
$stmt = $pdo->prepare("SELECT id, user_id FROM posts WHERE id = :id");
$stmt->execute([':id' => $id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    exit("Post not found.");
}

// Check if logged-in user owns this post
if ($post['user_id'] != $_SESSION['user_id']) {
    http_response_code(403);
    exit("You are not allowed to delete this post.");
}

// Perform delete
$stmt = $pdo->prepare("DELETE FROM posts WHERE id = :id");
$stmt->execute([':id' => $id]);

// Redirect after delete
header("Location: index.php?msg=Post+deleted");
exit;
