<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Музыкальный справочник</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>Каталог альбомов</h1>
        <?php if(isLoggedIn()): ?>
            <div>Привет, <?= htmlspecialchars($_SESSION['username']) ?> | <a href="edit.php">Добавить альбом</a> | <a href="logout.php">Выйти</a></div>
        <?php else: ?>
            <div><a href="login.php">Войти</a> (для редактирования)</div>
        <?php endif; ?>
    </div>

    <?php
    $limit = 6;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $limit;
    
    $totalStmt = $pdo->query("SELECT COUNT(*) FROM albums");
    $total = $totalStmt->fetchColumn();
    $totalPages = ceil($total / $limit);
    
    $stmt = $pdo->prepare("SELECT * FROM albums ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $albums = $stmt->fetchAll();
    ?>
    
    <div class="grid">
        <?php if(empty($albums)): ?>
            <p>Пока нет альбомов. Добавьте первый!</p>
        <?php endif; ?>
        
        <?php foreach($albums as $album): ?>
            <div class="card">
                <?php if($album['cover_url']): ?>
                    <img src="<?= htmlspecialchars($album['cover_url']) ?>" alt="обложка" class="cover">
                <?php else: ?>
                    <div class="no-cover">Нет обложки</div>
                <?php endif; ?>
                <h3><?= htmlspecialchars($album['title']) ?></h3>
                <p class="artist"><?= htmlspecialchars($album['artist']) ?></p>
                <p class="desc">
                    <?php 
                    // Простая обрезка без mb_substr
                    $desc = htmlspecialchars($album['description']);
                    if(strlen($desc) > 120) {
                        $desc = substr($desc, 0, 120) . '...';
                    }
                    echo $desc;
                    ?>
                </p>
                <?php if(isLoggedIn()): ?>
                    <div class="actions">
                        <a href="edit.php?id=<?= $album['id'] ?>">Редактировать</a>
                        <a href="delete.php?id=<?= $album['id'] ?>" onclick="return confirm('Удалить альбом?')">Удалить</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    
    <?php if($totalPages > 1): ?>
        <div class="pagination">
            <?php for($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</body>
</html>