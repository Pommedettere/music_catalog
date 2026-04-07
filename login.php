<?php require 'config.php';
if(isLoggedIn()) header('Location: index.php');

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit;
    } else {
        $error = "Неверный логин или пароль";
    }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"><title>Вход</title></head>
<body>
    <div class="login-box">
        <h2>Вход для редактирования</h2>
        <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Логин: admin" required>
            <input type="password" name="password" placeholder="Пароль: admin123" required>
            <button type="submit">Войти</button>
        </form>
    </div>
</body>
</html>