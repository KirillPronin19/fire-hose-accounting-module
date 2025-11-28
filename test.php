<?php
echo "<h1>✅ Тест работает!</h1>";
echo "<p>PHP функционирует корректно</p>";
echo "<p>Текущая папка: " . __DIR__ . "</p>";

// Покажем все файлы в папке
echo "<h2>Файлы в htdocs:</h2>";
$files = scandir(__DIR__);
foreach($files as $file) {
    if($file != '.' && $file != '..') {
        $type = is_dir($file) ? '📁' : '📄';
        echo "<div>$type $file</div>";
    }
}
?>