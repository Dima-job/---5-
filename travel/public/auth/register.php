<?php
/**
 * Контроллер регистрации новых пользователей
 * * Выполняет хэширование пароля перед сохранением в БД и
 * обрабатывает исключения, связанные с уникальностью имен пользователей.
 */

require_once '../config/db.php';

$error = '';

// Обработка данных формы регистрации
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (!empty($user) && !empty($pass)) {
        // Создание безопасного хэша пароля (Bcrypt по умолчанию)
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        
        // Попытка добавления новой записи в таблицу пользователей
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        try {
            $stmt->execute([$user, $hashed_pass]);
            
            // Переход на страницу авторизации после успешной регистрации
            header('Location: login.php');
            exit;
        } catch (PDOException $e) {
            // Обработка ошибки дубликата (если username — UNIQUE ключ)
            $error = "Этот логин уже занят. Придумайте другой.";
        }
    } else {
        $error = "Пожалуйста, заполните все поля.";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация — Travel Diary</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="auth-body">
    <div class="auth-container">
        <form action="register.php" method="POST">
            <h2>Регистрация</h2>
            
            <?php if($error): ?>
                <div class="error"><?= $error ?></div>
            <?php endif; ?>
            
            <input type="text" name="username" placeholder="Придумайте логин" required>
            <input type="password" name="password" placeholder="Придумайте пароль" required>
            
            <button type="submit">Создать аккаунт</button>
            
            <a href="login.php">Уже есть профиль? Войти</a>
            <br>
            <a href="../index.php" style="color: #888; font-size: 12px;">← На главную</a>
        </form>
    </div>
</body>
</html>