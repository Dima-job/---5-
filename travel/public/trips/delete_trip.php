<?php
/**
 * Обработчик удаления публикации
 * * Удаляет запись из базы данных. Включает проверку безопасности,
 * гарантирующую, что пользователь может удалить только свою собственную запись.
 */

require_once '../config/db.php';
session_start();

// Проверка наличия требуемых параметров и авторизации
if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    
    // Выполнение удаления с жесткой привязкой к user_id для предотвращения IDOR-уязвимостей
    $stmt = $pdo->prepare("DELETE FROM trips WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['id'], $_SESSION['user_id']]);
}

// Перенаправление в профиль пользователя
header('Location: my_profile.php');
exit;