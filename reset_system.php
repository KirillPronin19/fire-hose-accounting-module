<?php
// Удаляем базу данных если существует
if (file_exists('database/habits.db')) {
    unlink('database/habits.db');
}

// Создаем папку database если не существует
if (!is_dir('database')) {
    mkdir('database', 0777, true);
}

// Создаем новую базу данных и таблицы
try {
    $db = new PDO('sqlite:database/habits.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Создаем таблицы
    $db->exec("
        CREATE TABLE fire_departments (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            address TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
        
        CREATE TABLE fire_hoses (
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
        
        CREATE TABLE hose_tests (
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
        
        CREATE TABLE repairs (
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
    ");
    
    // Добавляем тестовые данные сразу
    $db->exec("
        INSERT INTO fire_departments (name, address) VALUES 
        ('ПСЧ-1', 'г. Москва, ул. Пожарная, 1'),
        ('ПСЧ-2', 'г. Москва, ул. Огнеборцев, 15'),
        ('ПСЧ-3', 'г. Москва, пр. Спасателей, 28');
        
        INSERT INTO fire_hoses (department_id, inventory_number, diameter, length, material, manufacture_date, pressure_test_date, next_test_date, status, location, notes) VALUES 
        (1, 'РК-2024-001', 77, 20, 'латекс', '2023-01-15', '2024-01-10', '2025-01-10', 'active', 'АЦ-1, отсек правый', 'Новый рукав, в отличном состоянии'),
        (1, 'РК-2024-002', 51, 15, 'латекс', '2023-03-20', '2024-02-15', '2025-02-15', 'active', 'АЦ-2, отсек левый', 'Используется для тренировок'),
        (2, 'РК-2024-003', 77, 25, 'полимер', '2022-11-10', '2024-03-01', '2025-03-01', 'repair', 'Склад, стеллаж 3', 'Требует замены соединительной головки'),
        (3, 'РК-2023-045', 66, 15, 'резина', '2021-08-30', '2024-01-20', '2025-01-20', 'active', 'АЦ-1, отсек задний', 'Резервный рукав');
    ");
    
    echo '<!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Система сброшена</title>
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
                text-align: center;
            }
            .header {
                background: linear-gradient(135deg, #c23616 0%, #e84118 100%);
                color: white;
                padding: 30px;
            }
            .content {
                padding: 40px;
            }
            .success {
                background: #d4edda;
                color: #155724;
                padding: 20px;
                border-radius: 10px;
                margin-bottom: 30px;
                border: 1px solid #c3e6cb;
            }
            .stats {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 20px;
                margin: 30px 0;
            }
            .stat-card {
                background: #f8f9fa;
                padding: 20px;
                border-radius: 10px;
                border-left: 4px solid #e84118;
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
                font-weight: 600;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>🚒 Система полностью пересоздана!</h1>
                <p>База данных и тестовые данные добавлены</p>
            </div>
            <div class="content">
                <div class="success">
                    <h2>✅ Успех!</h2>
                    <p>Все таблицы созданы и заполнены тестовыми данными</p>
                </div>
                
                <div class="stats">
                    <div class="stat-card">
                        <h3>🏢 Пожарных частей</h3>
                        <p style="font-size: 2em; font-weight: bold; color: #e84118;">3</p>
                    </div>
                    <div class="stat-card">
                        <h3>🔥 Пожарных рукавов</h3>
                        <p style="font-size: 2em; font-weight: bold; color: #e84118;">4</p>
                    </div>
                </div>
                
                <div class="nav-links">
                    <a href="hose_inventory.php">📋 Посмотреть инвентарь</a>
                    <a href="hose_management.php">⚙️ Управление рукавами</a>
                </div>
            </div>
        </div>
    </body>
    </html>';
    
} catch (PDOException $e) {
    echo "Ошибка: " . $e->getMessage();
}
?>