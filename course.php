<?php
require_once 'config.php';

// Обработка удаления курса
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php");
    exit();
}

// Обработка редактирования курса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_course'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $teacher = $_POST['teacher'];
    $duration = $_POST['duration'];
    $price = $_POST['price'];
    $students_count = $_POST['students_count'];
    
    $sql = "UPDATE courses SET title=:title, teacher=:teacher, duration=:duration, 
            price=:price, students_count=:students_count WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $id,
        ':title' => $title,
        ':teacher' => $teacher,
        ':duration' => $duration,
        ':price' => $price,
        ':students_count' => $students_count
    ]);
    header("Location: course.php?id=" . $id);
    exit();
}

// Получение курса для просмотра или редактирования
$course = null;
if (isset($_GET['id']) || isset($_GET['edit'])) {
    $id = isset($_GET['id']) ? $_GET['id'] : $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->execute([$id]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$course) {
        die("Курс не найден");
    }
}

$isEditMode = isset($_GET['edit']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isEditMode ? 'Редактирование' : 'Просмотр' ?> курса</title>
    <style>
        * { font-family: Arial, sans-serif; }
        body { max-width: 800px; margin: 0 auto; padding: 20px; background: #f0f2f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 20px; border-left: 4px solid #667eea; padding-left: 15px; }
        .info-card { background: #f8f9fa; border-radius: 8px; padding: 20px; margin-bottom: 20px; }
        .info-item { margin-bottom: 15px; padding: 10px; border-bottom: 1px solid #e0e0e0; display: flex; }
        .label { font-weight: bold; color: #667eea; width: 180px; font-size: 14px; }
        .value { color: #333; font-size: 16px; }
        .price { font-size: 24px; font-weight: bold; color: #4CAF50; }
        form input { width: 100%; padding: 10px; margin: 5px 0 15px 0; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 14px; transition: 0.3s; }
        form input:focus { border-color: #667eea; outline: none; }
        form label { font-weight: bold; color: #555; margin-top: 10px; display: block; }
        .btn-group { margin-top: 30px; display: flex; gap: 10px; }
        .btn { padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: bold; text-decoration: none; display: inline-block; transition: 0.3s; }
        .btn-save { background: #4CAF50; color: white; }
        .btn-save:hover { background: #45a049; transform: translateY(-2px); }
        .btn-edit { background: #FF9800; color: white; }
        .btn-edit:hover { background: #e68900; transform: translateY(-2px); }
        .btn-delete { background: #f44336; color: white; }
        .btn-delete:hover { background: #da190b; transform: translateY(-2px); }
        .btn-back { background: #666; color: white; }
        .btn-back:hover { background: #555; transform: translateY(-2px); }
        .btn-cancel { background: #999; color: white; }
        .stat-badge { display: inline-block; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; margin-left: 10px; }
        .stat-high { background: #4CAF50; color: white; }
        .stat-medium { background: #FF9800; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($isEditMode): ?>
            <h1>✏️ Редактирование курса</h1>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $course['id'] ?>">
                
                <label>📖 Название курса:</label>
                <input type="text" name="title" value="<?= htmlspecialchars($course['title']) ?>" required>
                
                <label>👨‍🏫 Преподаватель:</label>
                <input type="text" name="teacher" value="<?= htmlspecialchars($course['teacher']) ?>" required>
                
                <label>⏱️ Длительность (часов):</label>
                <input type="number" name="duration" value="<?= $course['duration'] ?>" required>
                
                <label>💰 Цена (руб):</label>
                <input type="number" step="0.01" name="price" value="<?= $course['price'] ?>" required>
                
                <label>👥 Количество студентов:</label>
                <input type="number" name="students_count" value="<?= $course['students_count'] ?>" required>
                
                <div class="btn-group">
                    <button type="submit" name="update_course" class="btn btn-save">💾 Сохранить изменения</button>
                    <a href="course.php?id=<?= $course['id'] ?>" class="btn btn-cancel">❌ Отмена</a>
                </div>
            </form>
        <?php else: ?>
            <h1>📖 Детальная информация о курсе</h1>
            
            <div class="info-card">
                <div class="info-item">
                    <div class="label">ID курса:</div>
                    <div class="value">#<?= $course['id'] ?></div>
                </div>
                <div class="info-item">
                    <div class="label">Название:</div>
                    <div class="value"><strong><?= htmlspecialchars($course['title']) ?></strong></div>
                </div>
                <div class="info-item">
                    <div class="label">Преподаватель:</div>
                    <div class="value">👨‍🏫 <?= htmlspecialchars($course['teacher']) ?></div>
                </div>
                <div class="info-item">
                    <div class="label">Длительность:</div>
                    <div class="value">⏱️ <?= $course['duration'] ?> часов (<?= round($course['duration']/8, 1) ?> дней)</div>
                </div>
                <div class="info-item">
                    <div class="label">Стоимость:</div>
                    <div class="value price"><?= number_format($course['price'], 2) ?> ₽</div>
                </div>
                <div class="info-item">
                    <div class="label">Количество студентов:</div>
                    <div class="value">
                        👥 <?= number_format($course['students_count']) ?> студентов
                        <?php 
                        if ($course['students_count'] > 200) echo '<span class="stat-badge stat-high">🔥 Очень популярный</span>';
                        elseif ($course['students_count'] > 100) echo '<span class="stat-badge stat-medium">⭐ Популярный</span>';
                        ?>
                    </div>
                </div>
                <div class="info-item">
                    <div class="label">Стоимость за час:</div>
                    <div class="value"><?= number_format($course['price'] / $course['duration'], 2) ?> ₽/час</div>
                </div>
                <div class="info-item">
                    <div class="label">Общий доход:</div>
                    <div class="value">💰 <?= number_format($course['price'] * $course['students_count'], 0) ?> ₽</div>
                </div>
            </div>
            
            <div class="btn-group">
                <a href="course.php?edit=<?= $course['id'] ?>" class="btn btn-edit">✏️ Редактировать</a>
                <a href="course.php?delete=<?= $course['id'] ?>" class="btn btn-delete" onclick="return confirm('⚠️ Вы уверены, что хотите удалить курс? Это действие нельзя отменить.')">🗑️ Удалить</a>
                <a href="index.php" class="btn btn-back">⬅️ Вернуться к списку</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>