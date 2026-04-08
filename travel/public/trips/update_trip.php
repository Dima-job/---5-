<?php
/**
 * Обработчик обновления публикации
 * * Получает данные из формы редактирования, проверяет принадлежность
 * записи текущему пользователю и обновляет соответствующие поля в БД.
 */

require_once '../config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    
    $id = $_POST['id'];
    $user_id = $_SESSION['user_id'];
    
    // Санитизация текстовых полей
    $title = trim($_POST['title']);
    $location = trim($_POST['location']);
    $description = trim($_POST['description']);
    $price = !empty($_POST['price']) ? $_POST['price'] : null;
    
    // Получение рейтингов
    $r_move = $_POST['rating_movement'];
    $r_safe = $_POST['rating_safety'];
    $r_pop = $_POST['rating_population'];
    $r_nat = $_POST['rating_nature'];

    try {
        // Запрос на обновление с проверкой user_id (защита от несанкционированного доступа)
        $sql = "UPDATE trips SET 
                    title = ?, 
                    location = ?, 
                    description = ?, 
                    price = ?, 
                    rating_movement = ?, 
                    rating_safety = ?, 
                    rating_population = ?, 
                    rating_nature = ? 
                WHERE id = ? AND user_id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $title, $location, $description, $price, 
            $r_move, $r_safe, $r_pop, $r_nat, 
            $id, $user_id
        ]);

        header("Location: my_profile.php?success=1");
        exit;

    } catch (PDOException $e) {
        die("Ошибка при обновлении базы данных: " . $e->getMessage());
    }
} else {
    header("Location: ../index.php");
    exit;
}