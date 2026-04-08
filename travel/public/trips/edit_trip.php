<?php
/**
 * Интерфейс редактирования публикации
 * * Проверяет права доступа текущего пользователя к запрашиваемой записи
 * и генерирует HTML-форму, предзаполненную текущими данными из БД.
 */

require_once '../config/db.php';
session_start();

// Проверка сессии (редирект на страницу входа для неавторизованных)
if (!isset($_SESSION['user_id'])) { 
    header('Location: ../auth/login.php'); 
    exit; 
}

// Извлечение данных публикации с проверкой принадлежности текущему пользователю
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM trips WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$trip = $stmt->fetch();

// Прерывание выполнения, если запись не найдена или нет прав доступа
if (!$trip) { 
    die("Запись не найдена или у вас нет прав на её редактирование."); 
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать поездку</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body { padding-top: 80px; background: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        .edit-container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #475569; font-size: 13px; }
        input, textarea, select { width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #e2e8f0; margin-bottom: 20px; font-family: inherit; }
        .stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .btn-save { width: 100%; padding: 15px; background: #007bff; color: white; border: none; border-radius: 12px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <header class="glass-header">
        <a href="../index.php" class="logo-text">TRAVEL<span style="color:#007bff">.</span></a>
        <div class="nav-group"><a href="my_profile.php" class="nav-link">Назад в профиль</a></div>
    </header>

    <main class="edit-container">
        <h3>✏️ Редактирование записи</h3>
        <form action="update_trip.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $trip['id'] ?>">

            <label>Название приключения:</label>
            <input type="text" name="title" value="<?= htmlspecialchars($trip['title']) ?>" required>

            <label>Местоположение:</label>
            <input type="text" name="location" value="<?= htmlspecialchars($trip['location']) ?>" required>

            <label>Описание (Подробнее):</label>
            <textarea name="description" rows="6" placeholder="Расскажите о деталях..."><?= htmlspecialchars($trip['description']) ?></textarea>

            <label>Цена (₸):</label>
            <input type="number" name="price" value="<?= htmlspecialchars($trip['price']) ?>">

            <div class="stats-grid">
                <div>
                    <label>Движение:</label>
                    <select name="rating_movement">
                        <?php for($i=1;$i<=10;$i++): ?>
                            <option value="<?= $i ?>" <?= $trip['rating_movement'] == $i ? 'selected' : '' ?>><?= $i ?>/10</option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label>Безопасность:</label>
                    <select name="rating_safety">
                        <?php for($i=1;$i<=10;$i++): ?>
                            <option value="<?= $i ?>" <?= $trip['rating_safety'] == $i ? 'selected' : '' ?>><?= $i ?>/10</option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn-save">Сохранить изменения</button>
        </form>
    </main>
</body>
</html>