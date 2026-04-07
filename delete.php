<?php
require 'config.php';
if(!isLoggedIn()) die("Доступ запрещён");

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM albums WHERE id = ?");
$stmt->execute([$id]);
$album = $stmt->fetch();
if(!$album) die("Альбом не найден");

logAction($pdo, $id, 'delete', 'all', $album['title'] . ' by ' . $album['artist'], 'deleted');

$pdo->prepare("DELETE FROM albums WHERE id = ?")->execute([$id]);
header('Location: index.php');
exit;
?>