<?php
require_once 'config.php';

// Обработка добавления нового курса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_course'])) {
    $title = $_POST['title'];
    $teacher = $_POST['teacher'];
    $duration = $_POST['duration'];
    $price = $_POST['price'];
    $students_count = $_POST['students_count'];
    
    $sql = "INSERT INTO courses (title, teacher, duration, price, students_count) 
            VALUES (:title, :teacher, :duration, :price, :students_count)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':title' => $title,
        ':teacher' => $teacher,
        ':duration' => $duration,
        ':price' => $price,
        ':students_count' => $students_count
    ]);
    header("Location: index.php");
    exit();
}

// Получение списка всех курсов
$stmt = $pdo->query("SELECT * FROM courses ORDER BY id DESC");
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Запрос 1: курсы дороже 5000
$stmtExpensive = $pdo->query("SELECT * FROM courses WHERE price > 5000 ORDER BY price DESC");
$expensiveCourses = $stmtExpensive->fetchAll(PDO::FETCH_ASSOC);

// Запрос 2: курс с самым большим количеством студентов
$stmtMostStudents = $pdo->query("SELECT * FROM courses ORDER BY students_count DESC LIMIT 1");
$mostPopularCourse = $stmtMostStudents->fetch(PDO::FETCH_ASSOC);

// Дополнительная статистика
$stmtStats = $pdo->query("SELECT 
    COUNT(*) as total_courses,
    AVG(price) as avg_price,
    SUM(students_count) as total_students,
    MAX(students_count) as max_students,
    MIN(price) as min_price,
    MAX(price) as max_price
FROM courses");
$stats = $stmtStats->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление курсами - Образовательный портал</title>
    <style>
        * { font-family: Arial, sans-serif; }
        body { max-width: 1400px; margin: 0 auto; padding: 20px; background: #f0f2f5; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .header h1 { margin: 0; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .stat-card { background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center; }
        .stat-number { font-size: 28px; font-weight: bold; color: #667eea; }
        .stat-label { color: #666; font-size: 14px; margin-top: 5px; }
        .container { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h2 { color: #333; border-bottom: 2px solid #667eea; padding-bottom: 10px; }
        .form-inline { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; align-items: end; }
        .form-inline input { padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .form-inline button { background: #667eea; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .form-inline button:hover { background: #5a67d8; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        tr:hover { background: #f5f5f5; }
        .btn { display: inline-block; padding: 6px 12px; margin: 2px; text-decoration: none; border-radius: 4px; font-size: 12px; transition: 0.3s; }
        .view { background: #2196F3; color: white; }
        .view:hover { background: #0b7dda; }
        .edit { background: #FF9800; color: white; }
        .edit:hover { background: #e68900; }
        .delete { background: #f44336; color: white; }
        .delete:hover { background: #da190b; }
        .query-section { background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%); border: 2px solid #667eea; }
        .price-highlight { background: #ffeb3b; font-weight: bold; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; margin-left: 5px; }
        .badge-popular { background: #4CAF50; color: white; }
        .badge-expensive { background: #ff9800; color: white; }
        @media (max-width: 768px) { .form-inline { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="header">
        <h1>📚 Образовательный портал</h1>
        <p>Система управления курсами</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card"><div class="stat-number"><?= $stats['total_courses'] ?></div><div class="stat-label">Всего курсов</div></div>
        <div class="stat-card"><div class="stat-number"><?= number_format($stats['avg_price'], 0) ?> ₽</div><div class="stat-label">Средняя цена</div></div>
        <div class="stat-card"><div class="stat-number"><?= number_format($stats['total_students']) ?></div><div class="stat-label">Всего студентов</div></div>
        <div class="stat-card"><div class="stat-number"><?= number_format($stats['min_price'], 0) ?> ₽</div><div class="stat-label">Мин. цена</div></div>
        <div class="stat-card"><div class="stat-number"><?= number_format($stats['max_price'], 0) ?> ₽</div><div class="stat-label">Макс. цена</div></div>
    </div>

    <div class="container">
        <h2>➕ Добавить новый курс</h2>
        <form method="POST" class="form-inline">
            <input type="text" name="title" placeholder="Название курса" required>
            <input type="text" name="teacher" placeholder="Преподаватель" required>
            <input type="number" name="duration" placeholder="Длительность (ч)" required>
            <input type="number" step="0.01" name="price" placeholder="Цена (руб)" required>
            <input type="number" name="students_count" placeholder="Кол-во студентов" required>
            <button type="submit" name="add_course">➕ Добавить</button>
        </form>
    </div>

    <div class="container">
        <h2>📋 Список всех курсов</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Название</th><th>Преподаватель</th><th>Длительность (ч)</th><th>Цена (руб)</th><th>Студентов</th><th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($courses as $course): ?>
                <tr>
                    <td><?= $course['id'] ?></td>
                    <td><?= htmlspecialchars($course['title']) ?>
                        <?php if ($mostPopularCourse && $course['id'] == $mostPopularCourse['id']): ?>
                            <span class="badge badge-popular">⭐ Популярный</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($course['teacher']) ?></td>
                    <td><?= $course['duration'] ?> ч</td>
                    <td <?= $course['price'] > 5000 ? 'class="price-highlight"' : '' ?>>
                        <?= number_format($course['price'], 2) ?> ₽
                        <?php if ($course['price'] > 5000): ?>
                            <span class="badge badge-expensive">🔥 Дорогой</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $course['students_count'] ?></td>
                    <td>
                        <a href="course.php?id=<?= $course['id'] ?>" class="btn view">👁️ Просмотр</a>
                        <a href="course.php?edit=<?= $course['id'] ?>" class="btn edit">✏️ Редактировать</a>
                        <a href="course.php?delete=<?= $course['id'] ?>" class="btn delete" onclick="return confirm('Удалить курс?')">🗑️ Удалить</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="container query-section">
        <h2>📊 Специальные запросы (по заданию)</h2>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div>
                <h3>💰 Курсы дороже 5000 рублей:</h3>
                <?php if (!empty($expensiveCourses)): ?>
                    <table style="background: white;">
                        <thead><tr><th>Название</th><th>Преподаватель</th><th>Цена (руб)</th><th>Студентов</th></tr></thead>
                        <tbody>
                            <?php foreach ($expensiveCourses as $course): ?>
                            <tr>
                                <td><?= htmlspecialchars($course['title']) ?></td>
                                <td><?= htmlspecialchars($course['teacher']) ?></td>
                                <td><strong><?= number_format($course['price'], 2) ?> ₽</strong></td>
                                <td><?= $course['students_count'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>❌ Нет курсов дороже 5000 руб.</p>
                <?php endif; ?>
            </div>

            <div>
                <h3>⭐ Курс с самым большим количеством студентов:</h3>
                <?php if ($mostPopularCourse): ?>
                    <table style="background: white;">
                        <tr><th>Название</th><td><strong><?= htmlspecialchars($mostPopularCourse['title']) ?></strong> 🎓</td></tr>
                        <tr><th>Преподаватель</th><td><?= htmlspecialchars($mostPopularCourse['teacher']) ?></td></tr>
                        <tr><th>Количество студентов</th><td><strong style="font-size: 18px; color: #4CAF50;"><?= $mostPopularCourse['students_count'] ?> человек</strong></td></tr>
                        <tr><th>Цена</th><td><?= number_format($mostPopularCourse['price'], 2) ?> ₽</td></tr>
                        <tr><th>Длительность</th><td><?= $mostPopularCourse['duration'] ?> часов</td></tr>
                    </table>
                <?php else: ?>
                    <p>❌ Нет данных</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>