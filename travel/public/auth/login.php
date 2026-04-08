<?php
/**
 * Контроллер авторизации пользователей
 * * Осуществляет проверку учетных данных пользователя, верификацию хэша пароля
 * и инициализацию сессии при успешном входе.
 */

require_once '../config/db.php';
session_start();

$error = '';

// Обработка входящего POST-запроса от формы входа
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        // Поиск пользователя в базе данных по уникальному логину
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Сверка пароля с использованием безопасного алгоритма хэширования
        if ($user && password_verify($password, $user['password'])) {
            // Регистрация идентификатора пользователя в глобальном массиве сессии
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            // Перенаправление на главную страницу после аутентификации
            header('Location: ../index.php');
            exit;
        } else {
            $error = "Неверный логин или пароль.";
        }
    } else {
        $error = "Заполните все поля для входа.";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход — Travel Diary</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="auth-body">
    <div class="auth-container">
        <form action="login.php" method="POST">
            <h2>Вход в систему</h2>
            
            <?php if($error): ?>
                <div class="error"><?= $error ?></div>
            <?php endif; ?>
            
            <input type="text" name="username" placeholder="Логин" required>
            <input type="password" name="password" placeholder="Пароль" required>
            
            <button type="submit">Войти</button>
            
            <a href="register.php">Нет аккаунта? Зарегистрироваться</a>
            <br>
            <a href="../index.php" style="color: #888; font-size: 12px;">← На главную</a>
        </form>
    </div>
</body>
</html>