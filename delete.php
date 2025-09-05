<?php
require "config.php";

if (!isset($_SESSION['user_id'])) {
    die("⚠ Please <a href='login.php'>login</a> to delete posts.");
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

// Role check (only admin or post owner can delete)
if ($_SESSION['role'] !== 'admin' && $_SESSION['user_id'] != $post['user_id']) {
    die("Access denied.");
}

// Delete post
$stmt = $pdo->prepare("DELETE FROM posts WHERE id=:id");
$stmt->execute([":id" => $id]);

header("Location: index.php?msg=Post+deleted");
exit;
