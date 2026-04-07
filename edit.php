<?php
require 'config.php';

if(!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isEdit = $id > 0;

$album = ['id'=>'', 'title'=>'', 'artist'=>'', 'description'=>'', 'cover_url'=>''];

if($isEdit) {
    $stmt = $pdo->prepare("SELECT * FROM albums WHERE id = ?");
    $stmt->execute([$id]);
    $album = $stmt->fetch();
}

$error = '';
$success = '';

if(isset($_POST['fetch'])) {
    $title = trim($_POST['title']);
    if($title) {
        $album['title'] = $title;  
        $result = fetchFromLastFM($title, '');
        if($result) {
            $album['artist'] = $result['artist'];
            $album['description'] = $result['description'];
            $album['cover_url'] = $result['cover_url'];
            $success = "Альбом найден!";
        } else {
            $error = "Не найден. Пример: Nevermind";
        }
    } else {
        $error = "Введите название";
    }
}

if(isset($_POST['save'])) {
    $title = trim($_POST['title']);
    $artist = trim($_POST['artist']);
    $description = trim($_POST['description']);
    $cover = trim($_POST['cover_url']);
    
    if($title) {
        if($isEdit) {
            $stmt = $pdo->prepare("UPDATE albums SET title=?, artist=?, description=?, cover_url=? WHERE id=?");
            $stmt->execute([$title, $artist, $description, $cover, $id]);
            $success = "Сохранено!";
        } else {
            $stmt = $pdo->prepare("INSERT INTO albums (title, artist, description, cover_url) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $artist, $description, $cover]);
            header("Location: index.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Альбом</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h2><?= $isEdit ? 'Редактировать' : 'Новый альбом' ?></h2>
        <a href="index.php">← Назад</a>
        
        <?php if($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
        <?php if($success): ?><div class="success"><?= $success ?></div><?php endif; ?>
        
        <form method="post">
            <input type="text" name="title" placeholder="Название альбома" value="<?= htmlspecialchars($album['title']) ?>" required>
            <input type="text" name="artist" placeholder="Исполнитель" value="<?= htmlspecialchars($album['artist']) ?>">
            
            <button type="submit" name="fetch" class="btn-blue">Найти альбом</button>
            
            <textarea name="description" placeholder="Описание" rows="4"><?= htmlspecialchars($album['description']) ?></textarea>
            <input type="text" name="cover_url" placeholder="URL обложки" value="<?= htmlspecialchars($album['cover_url']) ?>">
            
            <?php if($album['cover_url']): ?>
                <div class="cover-preview">
                    <img src="<?= htmlspecialchars($album['cover_url']) ?>" alt="обложка" style="max-width: 150px; max-height: 150px; border-radius: 12px;">
                </div>  
            <?php endif; ?>
            
            <button type="submit" name="save" class="btn-green">Сохранить</button>
        </form>
    </div>
</body>
</html>