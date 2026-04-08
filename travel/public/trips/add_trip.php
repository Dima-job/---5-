<?php
/**
 * Обработчик добавления новой публикации (поездки)
 * * Принимает данные из POST-запроса, обрабатывает загрузку изображения
 * и сохраняет новую запись в базу данных с привязкой к текущему пользователю.
 */

require_once '../config/db.php';
session_start();

// Проверка наличия POST-запроса и активной сессии пользователя
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $img = null;
    
    // Обработка загрузки файла изображения, если он был передан без ошибок
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $img = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $img);
    }
    
    // Подготовка SQL-запроса для вставки данных
    $sql = "INSERT INTO trips (user_id, title, location, rating_movement, rating_safety, rating_population, rating_nature, image, price, description) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    // Выполнение запроса с передачей параметров
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_SESSION['user_id'], 
        $_POST['title'], 
        $_POST['location'],
        $_POST['rating_movement'], 
        $_POST['rating_safety'],
        $_POST['rating_population'], 
        $_POST['rating_nature'],
        $img, 
        $_POST['price'] ?: null, 
        $_POST['description'] ?: null
    ]);
    
    // Перенаправление пользователя обратно в профиль после успешного сохранения
    header('Location: my_profile.php');
    exit;
}