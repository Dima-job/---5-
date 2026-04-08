<?php
/**
 * Обработчик завершения сеанса (Logout)
 * * Очищает данные текущей сессии и уничтожает её, обеспечивая
 * безопасный выход пользователя из системы.
 */

session_start();

// 1. Очистка массива данных текущей сессии
$_SESSION = array();

// 2. Аннулирование параметров cookies сессии, если они используются
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Полное уничтожение сессии на стороне сервера
session_destroy();

// 4. Перенаправление на главную страницу
header('Location: ../index.php');
exit;