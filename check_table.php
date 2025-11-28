<?php
include_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Проверяем структуру таблицы
$stmt = $db->query("PRAGMA table_info(fire_hoses)");
$columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h3>Структура таблицы fire_hoses:</h3>";
echo "<table border='1'>";
echo "<tr><th>Название</th><th>Тип</th></tr>";
foreach ($columns as $col) {
    echo "<tr><td>{$col['name']}</td><td>{$col['type']}</td></tr>";
}
echo "</table>";
?>