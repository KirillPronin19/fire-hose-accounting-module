<?php
include_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Создание таблиц для пожарного депо
$sql = "
CREATE TABLE IF NOT EXISTS fire_departments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    address TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS fire_hoses (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    department_id INTEGER NOT NULL,
    inventory_number TEXT UNIQUE NOT NULL,
    diameter INTEGER NOT NULL,
    length INTEGER NOT NULL,
    material TEXT NOT NULL,
    manufacture_date DATE NOT NULL,
    pressure_test_date DATE NOT NULL,
    next_test_date DATE NOT NULL,
    status TEXT DEFAULT 'active',
    location TEXT NOT NULL,
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES fire_departments (id)
);

CREATE TABLE IF NOT EXISTS hose_tests (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    hose_id INTEGER NOT NULL,
    test_date DATE NOT NULL,
    test_pressure REAL NOT NULL,
    test_result TEXT NOT NULL,
    tester_name TEXT NOT NULL,
    notes TEXT,
    next_test_date DATE NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (hose_id) REFERENCES fire_hoses (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS repairs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    hose_id INTEGER NOT NULL,
    repair_date DATE NOT NULL,
    repair_type TEXT NOT NULL,
    description TEXT,
    cost REAL,
    repair_status TEXT DEFAULT 'completed',
    repaired_by TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (hose_id) REFERENCES fire_hoses (id) ON DELETE CASCADE
);
";

try {
    $db->exec($sql);
    echo '<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Инициализация БД - Учет пожарных рукавов</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 800px;
            width: 100%;
        }
        .header {
            background: linear-gradient(135deg, #c23616 0%, #e84118 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        .content {
            padding: 40px;
            text-align: center;
        }
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            border: 1px solid #c3e6cb;
        }
        .nav-links {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .nav-links a {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 25px;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        .nav-links a:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .table-list {
            text-align: left;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .table-list ul {
            list-style: none;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
        }
        .table-list li {
            padding: 10px;
            background: white;
            border-radius: 5px;
            border-left: 4px solid #e84118;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚒 Инициализация БД</h1>
            <p>Система учета пожарных рукавов ПСЧ</p>
        </div>
        <div class="content">
            <div class="success-message">
                <h2>✅ База данных успешно создана!</h2>
                <p>Файл: <strong>database/habits.db</strong></p>
            </div>
            
            <div class="table-list">
                <h3>Созданные таблицы:</h3>
                <ul>
                    <li>🏢 fire_departments</li>
                    <li>🔥 fire_hoses</li>
                    <li>🧪 hose_tests</li>
                    <li>🔧 repairs</li>
                </ul>
            </div>
            
            <div class="nav-links">
                <a href="add_test_data.php">🧪 Добавить тестовые данные</a>
                <a href="hose_inventory.php">📋 Просмотр инвентаря</a>
                <a href="hose_management.php">⚙️ Управление рукавами</a>
            </div>
        </div>
    </div>
</body>
</html>';
} catch(PDOException $exception) {
    echo '<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ошибка - Учет пожарных рукавов</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 600px;
            width: 100%;
        }
        .header {
            background: linear-gradient(135deg, #c23616 0%, #e84118 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .content {
            padding: 40px;
            text-align: center;
        }
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚒 Ошибка БД</h1>
            <p>Система учета пожарных рукавов ПСЧ</p>
        </div>
        <div class="content">
            <div class="error-message">
                <h2>❌ Ошибка создания базы:</h2>
                <p>' . $exception->getMessage() . '</p>
            </div>
        </div>
    </div>
</body>
</html>';
}
?>