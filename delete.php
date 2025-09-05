<?php
require "config.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id=:id AND user_id=:uid");
    $stmt->execute([":id"=>$id, ":uid"=>$_SESSION['user_id']]);
}
header("Location: index.php");
exit;
?>