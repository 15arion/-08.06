<?php
// Подключение к SQLite
try {
    $pdo = new PDO('sqlite:'.__DIR__.'/courses.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Создание таблицы courses
    $sql = "CREATE TABLE IF NOT EXISTS courses (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        teacher TEXT NOT NULL,
        duration INTEGER NOT NULL,
        price REAL NOT NULL,
        students_count INTEGER NOT NULL
    )";
    $pdo->exec($sql);
    
    // Проверка, есть ли данные в таблице
    $check = $pdo->query("SELECT COUNT(*) as count FROM courses")->fetch(PDO::FETCH_ASSOC);
    
    // Если таблица пустая - заполняем тестовыми данными
    if ($check['count'] == 0) {
        $testData = [
            ['PHP для начинающих', 'Иван Иванов', 40, 4500, 156],
            ['Python и Data Science', 'Мария Петрова', 60, 12000, 89],
            ['JavaScript Полный курс', 'Алексей Сидоров', 50, 6800, 234],
            ['Java с нуля до профи', 'Дмитрий Козлов', 80, 15000, 67],
            ['Веб-дизайн для всех', 'Анна Смирнова', 35, 3800, 312],
            ['React.js Мастер', 'Павел Новиков', 45, 9500, 145],
            ['Базы данных SQL', 'Елена Морозова', 30, 4200, 178],
            ['Алгоритмы и структуры', 'Сергей Васильев', 55, 5500, 98],
            ['Машинное обучение', 'Татьяна Лебедева', 70, 25000, 45],
            ['Flutter для мобильных', 'Андрей Павлов', 40, 8900, 67],
            ['DevOps практики', 'Михаил Соколов', 65, 18500, 52],
            ['Кибербезопасность', 'Ольга Федорова', 50, 13500, 76]
        ];
        
        $insertSql = "INSERT INTO courses (title, teacher, duration, price, students_count) 
                      VALUES (:title, :teacher, :duration, :price, :students_count)";
        $stmt = $pdo->prepare($insertSql);
        
        foreach ($testData as $course) {
            $stmt->execute([
                ':title' => $course[0],
                ':teacher' => $course[1],
                ':duration' => $course[2],
                ':price' => $course[3],
                ':students_count' => $course[4]
            ]);
        }
    }
} catch(PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}
?>