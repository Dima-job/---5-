<?php 
require_once 'config/db.php';
session_start();

// Запрос на получение всех поездок
$stmt = $pdo->query("SELECT trips.*, users.username FROM trips JOIN users ON trips.user_id = users.id ORDER BY created_at DESC");
$all_trips = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Diary — Лента</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { padding-top: 80px; background: #f1f5f9; font-family: 'Segoe UI', sans-serif; }
        
        .feed-title { margin-bottom: 25px; font-size: 24px; color: #1e293b; font-weight: 800; letter-spacing: -0.5px; }

        .card { background: white; padding: 20px; border-radius: 20px; margin-bottom: 25px; box-shadow: 0 10px 25px rgba(0,0,0,0.03); border: 1px solid #f0f0f0; }
        .card-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; }
        .loc-tag { font-size: 11px; font-weight: bold; color: #007bff; background: #ebf5ff; padding: 4px 10px; border-radius: 20px; }
        
        .meta-info { text-align: right; }
        .user-tag { font-size: 12px; font-weight: bold; color: #334155; display: block; }
        .date-tag { font-size: 10px; color: #94a3b8; display: block; margin-top: 2px; }

        .main-img { width: 100%; height: auto; max-height: 500px; object-fit: cover; border-radius: 15px; margin: 15px 0; display: block; }
        
        .trip-desc { font-size: 14px; color: #475569; line-height: 1.6; background: #f8fafc; padding: 15px; border-radius: 12px; border-left: 4px solid #007bff; margin: 15px 0; }

        .stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 15px; }
        .stat-item { background: #f8fafc; padding: 8px 12px; border-radius: 10px; display: flex; justify-content: space-between; font-size: 11px; }
        .stat-value { font-weight: bold; color: #007bff; }

        .comments-toggle-btn { background: #f1f5f9; color: #64748b; border: none; padding: 7px 15px; border-radius: 20px; font-size: 11px; font-weight: bold; cursor: pointer; float: right; }

        .comment-section { display: none; clear: both; margin-top: 15px; padding-top: 15px; border-top: 1px solid #eee; }
        .comment-item { background: #f8fafc; padding: 10px 14px; border-radius: 12px; margin-bottom: 8px; font-size: 13px; }
        .comment-user { font-weight: bold; color: #007bff; margin-right: 6px; }

        .comment-form { display: flex; gap: 10px; margin-top: 15px; align-items: center; }
        .comment-input { flex: 1; padding: 10px 18px; border: 1px solid #e2e8f0; border-radius: 25px; font-size: 14px; outline: none; }
        .comment-submit { background: #007bff; color: white; border: none; width: 38px; height: 38px; min-width: 38px; border-radius: 50%; cursor: pointer; font-size: 18px; display: flex; align-items: center; justify-content: center; }
    </style>
</head>
<body>
    <header class="glass-header">
        <a href="index.php" class="logo-text">TRAVEL<span style="color:#007bff">.</span></a>
        <div class="nav-group">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="trips/my_profile.php" class="nav-link">Профиль</a>
                <a href="auth/logout.php" class="nav-link" style="color: #ff4757; margin-left: 15px;">Выход</a>
            <?php else: ?>
                <a href="auth/login.php" class="nav-link">Войти</a>
            <?php endif; ?>
        </div>
    </header>

    <main class="main-container">
        <h2 class="feed-title">Лента приключений</h2>

        <div class="feed">
            <?php foreach ($all_trips as $t): ?>
                <div class="card">
                    <div class="card-header">
                        <span class="loc-tag">📍 <?= htmlspecialchars($t['location']) ?></span>
                        <div class="meta-info">
                            <span class="user-tag">👤 <?= htmlspecialchars($t['username']) ?></span>
                            <span class="date-tag"><?= date('d.m.Y в H:i', strtotime($t['created_at'])) ?></span>
                        </div>
                    </div>

                    <h3 style="margin-bottom: 5px;"><?= htmlspecialchars($t['title']) ?></h3>

                    <?php if(!empty($t['description'])): ?>
                        <div class="trip-desc"><?= nl2br(htmlspecialchars($t['description'])) ?></div>
                    <?php endif; ?>

                    <?php if(!empty($t['image'])): ?>
                        <img src="uploads/<?= htmlspecialchars($t['image']) ?>" class="main-img">
                    <?php endif; ?>

                    <div class="stats-grid">
                        <div class="stat-item"><span>🏃 Движение</span><span class="stat-value"><?= $t['rating_movement'] ?>/10</span></div>
                        <div class="stat-item"><span>🛡️ Безопасность</span><span class="stat-value"><?= $t['rating_safety'] ?>/10</span></div>
                        <div class="stat-item"><span>👥 Люди</span><span class="stat-value"><?= $t['rating_population'] ?>/10</span></div>
                        <div class="stat-item"><span>🌳 Природа</span><span class="stat-value"><?= $t['rating_nature'] ?>/10</span></div>
                    </div>

                    <button class="comments-toggle-btn" onclick="toggleComments(<?= $t['id'] ?>)">💬 Комментарии</button>

                    <div id="box-<?= $t['id'] ?>" class="comment-section">
                        <?php
                        $c_stmt = $pdo->prepare("SELECT comments.*, users.username FROM comments JOIN users ON comments.user_id = users.id WHERE trip_id = ? ORDER BY created_at ASC");
                        $c_stmt->execute([$t['id']]);
                        $comments = $c_stmt->fetchAll();
                        
                        foreach ($comments as $c): ?>
                            <div class="comment-item">
                                <span class="comment-user"><?= htmlspecialchars($c['username']) ?>:</span>
                                <span><?= htmlspecialchars($c['comment_text']) ?></span>
                            </div>
                        <?php endforeach; ?>

                        <?php if (isset($_SESSION['user_id'])): ?>
                            <form action="trips/add_comment.php" method="POST" class="comment-form">
                                <input type="hidden" name="trip_id" value="<?= $t['id'] ?>">
                                <input type="text" name="comment_text" class="comment-input" placeholder="Ваш комментарий..." required>
                                <button type="submit" class="comment-submit">➔</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <script>
        function toggleComments(id) {
            const el = document.getElementById('box-' + id);
            el.style.display = (el.style.display === 'block') ? 'none' : 'block';
        }
    </script>
</body>
</html>