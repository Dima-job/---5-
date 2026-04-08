<?php
require_once '../config/db.php';
session_start();

// Проверка авторизации
if (!isset($_SESSION['user_id'])) { 
    header('Location: ../auth/login.php'); 
    exit; 
}

// Загружаем только посты текущего пользователя
$stmt = $pdo->prepare("SELECT * FROM trips WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$my_trips = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой профиль — Travel Diary</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body { padding-top: 80px; background: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        
        .add-card { background: white; padding: 25px; border-radius: 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.05); margin-bottom: 35px; border: 1px solid #eef2f7; }
        .add-card h3 { margin-bottom: 20px; color: #1e293b; font-size: 1.2rem; }
        
        input, select, textarea { width: 100%; padding: 12px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 12px; font-family: inherit; font-size: 14px; outline: none; transition: 0.2s; }
        input:focus, textarea:focus { border-color: #007bff; box-shadow: 0 0 0 3px rgba(0,123,255,0.1); }
        
        .stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 15px; }
        
        .btn-submit { width: 100%; padding: 15px; background: #007bff; color: white; border: none; border-radius: 12px; cursor: pointer; font-weight: bold; font-size: 15px; transition: 0.3s; }
        .btn-submit:hover { background: #0056b3; transform: translateY(-1px); }

        .my-card { background: white; padding: 20px; border-radius: 18px; margin-bottom: 20px; border: 1px solid #f1f5f9; position: relative; }
        .my-card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .loc-tag { font-size: 11px; font-weight: bold; color: #007bff; background: #ebf5ff; padding: 4px 10px; border-radius: 20px; }
        
        .actions-group { display: flex; gap: 12px; align-items: center; }
        .edit-link { color: #6366f1; text-decoration: none; font-size: 12px; font-weight: 500; }
        .edit-link:hover { text-decoration: underline; }
        .del-link { color: #ff4757; text-decoration: none; font-size: 12px; font-weight: 500; }
        .del-link:hover { text-decoration: underline; }
        
        .my-card h4 { margin: 10px 0; font-size: 17px; color: #1e293b; }
        .my-card p { font-size: 13px; color: #64748b; line-height: 1.5; margin-bottom: 12px; }
        
        .my-card-img { width: 100%; height: 220px; object-fit: cover; border-radius: 12px; margin-bottom: 10px; background: #f1f5f9; }
        .no-photo-placeholder { width: 100%; height: 120px; background: #f8fafc; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #cbd5e1; font-size: 12px; border: 2px dashed #e2e8f0; margin-bottom: 10px; }
    </style>
</head>
<body>
    <header class="glass-header">
        <a href="../index.php" class="logo-text">TRAVEL<span style="color:#007bff">.</span></a>
        <div class="nav-group">
            <a href="../index.php" class="nav-link">Лента</a>
            <a href="../auth/logout.php" class="nav-link" style="color: #ff4757; margin-left: 15px;">Выход</a>
        </div>
    </header>

    <main class="main-container" style="max-width: 600px;">
        <div class="add-card">
            <h3>📍 Новое приключение</h3>
            <form action="add_trip.php" method="POST" enctype="multipart/form-data">
                <input type="text" name="title" placeholder="Название вашей поездки" required>
                <input type="text" name="location" placeholder="Где это находится? (Место)" required>
                
                <textarea name="description" placeholder="Расскажите подробнее: что понравилось, а что нет..." rows="4"></textarea>
                <input type="number" name="price" placeholder="Примерная стоимость (₸)">
                
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 12px; color: #94a3b8; display: block; margin-bottom: 5px;">Прикрепить фотографию:</label>
                    <input type="file" name="image" accept="image/*">
                </div>
                
                <div class="stats-grid">
                    <select name="rating_movement"><?php for($i=1;$i<=10;$i++) echo "<option value='$i'>Движение $i/10</option>"; ?></select>
                    <select name="rating_safety"><?php for($i=1;$i<=10;$i++) echo "<option value='$i'>Безопасность $i/10</option>"; ?></select>
                    <select name="rating_population"><?php for($i=1;$i<=10;$i++) echo "<option value='$i'>Люди $i/10</option>"; ?></select>
                    <select name="rating_nature"><?php for($i=1;$i<=10;$i++) echo "<option value='$i'>Природа $i/10</option>"; ?></select>
                </div>
                
                <button type="submit" class="btn-submit">Опубликовать в ленте</button>
            </form>
        </div>

        <h2 style="margin-bottom: 20px; font-size: 18px; color: #334155;">Мои публикации</h2>

        <?php if (empty($my_trips)): ?>
            <div style="text-align: center; padding: 50px; background: white; border-radius: 20px; border: 2px dashed #e2e8f0;">
                <p style="color: #94a3b8; font-size: 14px;">У вас пока нет записей. Создайте первую!</p>
            </div>
        <?php else: ?>
            <?php foreach ($my_trips as $t): ?>
                <div class="my-card">
                    <div class="my-card-header">
                        <span class="loc-tag">📍 <?= htmlspecialchars($t['location']) ?></span>
                        <div class="actions-group">
                            <a href="edit_trip.php?id=<?= $t['id'] ?>" class="edit-link">✏️ Редактировать</a>
                            <a href="delete_trip.php?id=<?= $t['id'] ?>" class="del-link" onclick="return confirm('Удалить эту запись навсегда?')">🗑️ Удалить</a>
                        </div>
                    </div>
                    
                    <h4><?= htmlspecialchars($t['title']) ?></h4>

                    <?php if(!empty($t['description'])): ?>
                        <p><?= mb_strimwidth(htmlspecialchars($t['description']), 0, 120, "...") ?></p>
                    <?php endif; ?>

                    <?php if(!empty($t['image'])): ?>
                        <img src="../uploads/<?= htmlspecialchars($t['image']) ?>" class="my-card-img">
                    <?php else: ?>
                        <div class="no-photo-placeholder">Без фотографии</div>
                    <?php endif; ?>
                    
                    <div style="font-size: 11px; color: #94a3b8; text-align: right;">
                        Дата: <?= date('d.m.Y', strtotime($t['created_at'])) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</body>
</html>