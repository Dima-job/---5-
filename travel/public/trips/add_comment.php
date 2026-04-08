<?php
/**
 * Обработчик добавления комментария к публикации
 * * Осуществляет валидацию входящих данных и сохраняет комментарий,
 * связывая его с ID поездки и ID авторизованного пользователя.
 */

require_once '../config/db.php';
session_start();

// Валидация метода запроса и проверки авторизации
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    
    // Инициализация и санитизация входящих параметров
    $trip_id = isset($_POST['trip_id']) ? (int)$_POST['trip_id'] : 0;
    $user_id = $_SESSION['user_id'];
    $comment_text = isset($_POST['comment_text']) ? trim($_POST['comment_text']) : '';

    // Выполнение запроса, если обязательные данные присутствуют
    if (!empty($comment_text) && $trip_id > 0) {
        try {
            $sql = "INSERT INTO comments (trip_id, user_id, comment_text, created_at) 
                    VALUES (:trip_id, :user_id, :comment_text, NOW())";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':trip_id' => $trip_id,
                ':user_id' => $user_id,
                ':comment_text' => $comment_text
            ]);
        } catch (PDOException $e) {
            // Логирование ошибки базы данных (закомментировано для продакшена)
            // error_log("Ошибка при добавлении комментария: " . $e->getMessage());
        }
    }

    // Возврат на главную страницу (ленту)
    header("Location: ../index.php");
    exit;

} else {
    // Отклонение несанкционированного доступа
    header("Location: ../index.php");
    exit;
}