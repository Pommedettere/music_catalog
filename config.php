<?php
session_start();

$dbFile = __DIR__ . '/music_catalog.sqlite';
try {
    $pdo = new PDO("sqlite:" . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS albums (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        artist TEXT NOT NULL,
        description TEXT,
        cover_url TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS edit_logs (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        album_id INTEGER,
        action TEXT,
        field_name TEXT,
        old_value TEXT,
        new_value TEXT,
        username TEXT,
        ip TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password_hash TEXT NOT NULL
    )");
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = 'admin'");
    $stmt->execute();
    if($stmt->fetchColumn() == 0) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO users (username, password_hash) VALUES ('admin', ?)")->execute([$hash]);
    }
} catch(PDOException $e) {
    die("Ошибка БД: " . $e->getMessage());
}

function fetchFromLastFM($albumName, $artistName = '') {
    $search = urlencode($albumName . ' ' . $artistName);
    $url = "https://api.deezer.com/search/album?q={$search}&limit=1";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    
    if ($response) {
        $data = json_decode($response, true);
        if (isset($data['data'][0])) {
            $album = $data['data'][0];
            return [
                'artist' => $album['artist']['name'],
                'description' => "Альбом: {$album['title']}\nИсполнитель: {$album['artist']['name']}\nТреков: {$album['nb_tracks']}",
                'cover_url' => $album['cover_xl']
            ];
        }
    }
    return null;
}

function logAction($pdo, $albumId, $action, $field, $oldVal, $newVal) {
    $username = $_SESSION['username'] ?? 'guest';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $stmt = $pdo->prepare("INSERT INTO edit_logs (album_id, action, field_name, old_value, new_value, username, ip) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$albumId, $action, $field, $oldVal, $newVal, $username, $ip]);
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
?>