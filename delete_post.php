<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
requireLogin();
$user = currentUser();

$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT user_id FROM posts WHERE id=? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$post) { header('Location: index.php'); exit; }
if ($post['user_id'] != $user['id']) { die('Unauthorized'); }

$del = $mysqli->prepare("DELETE FROM posts WHERE id=?");
$del->bind_param('i', $id);
$del->execute();

header('Location: index.php');
exit;
?>
