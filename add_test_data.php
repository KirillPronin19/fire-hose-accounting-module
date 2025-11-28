<?php
include_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

echo '<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Тестовые данные - Учет пожарных рукавов</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            min-height: 100vh; 
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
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
        .nav {
            background: #2f3640;
            padding: 15px;
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .nav a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.1);
        }
        .nav a:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }
        .content {
            padding: 40px;
        }
        .message {
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            text-align: center;
            font-weight: 600;
        }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .hose-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .hose-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #e84118;
        }
        .hose-card h4 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .hose-card p {
            margin: 5px 0;
            color: #555;
        }
        .nav-links {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🧪 Тестовые данные</h1>
            <p>Добавление демонстрационных данных в систему</p>
        </div>
        
        <div class="nav">
            <a href="init_database.php">🔄 Инициализация БД</a>
            <a href="hose_inventory.php">📋 Просмотр инвентаря</a>
            <a href="hose_management.php">⚙️ Управление рукавами</a>
        </div>
        
        <div class="content">';

try {
    // Добавляем пожарные части
    $departments = [
        ['name' => 'ПСЧ-1', 'address' => 'г. Москва, ул. Пожарная, 1'],
        ['name' => 'ПСЧ-2', 'address' => 'г. Москва, ул. Огнеборцев, 15'],
        ['name' => 'ПСЧ-3', 'address' => 'г. Москва, пр. Спасателей, 28']
    ];
    
    $dept_count = 0;
    foreach($departments as $dept) {
        $query = "INSERT OR IGNORE INTO fire_departments (name, address) VALUES (:name, :address)";
        $stmt = $db->prepare($query);
        $stmt->execute($dept);
        $dept_count++;
    }
    echo "<div class='message success'>✅ Добавлено пожарных частей: $dept_count</div>";

    // Добавляем пожарные рукава
    $hoses = [
        [
            'department_id' => 1,
            'inventory_number' => 'РК-2024-001',
            'diameter' => 77,
            'length' => 20,
            'material' => 'латекс',
            'manufacture_date' => '2023-01-15',
            'pressure_test_date' => '2024-01-10',
            'next_test_date' => '2025-01-10',
            'status' => 'active',
            'location' => 'АЦ-1, отсек правый',
            'notes' => 'Новый рукав, в отличном состоянии'
        ],
        [
            'department_id' => 1,
            'inventory_number' => 'РК-2024-002',
            'diameter' => 51,
            'length' => 15,
            'material' => 'латекс',
            'manufacture_date' => '2023-03-20',
            'pressure_test_date' => '2024-02-15',
            'next_test_date' => '2025-02-15',
            'status' => 'active',
            'location' => 'АЦ-2, отсек левый',
            'notes' => 'Используется для тренировок'
        ],
        [
            'department_id' => 2,
            'inventory_number' => 'РК-2024-003',
            'diameter' => 77,
            'length' => 25,
            'material' => 'полимер',
            'manufacture_date' => '2022-11-10',
            'pressure_test_date' => '2024-03-01',
            'next_test_date' => '2025-03-01',
            'status' => 'repair',
            'location' => 'Склад, стеллаж 3',
            'notes' => 'Требует замены соединительной головки'
        ],
        [
            'department_id' => 3,
            'inventory_number' => 'РК-2023-045',
            'diameter' => 66,
            'length' => 15,
            'material' => 'резина',
            'manufacture_date' => '2021-08-30',
            'pressure_test_date' => '2024-01-20',
            'next_test_date' => '2025-01-20',
            'status' => 'active',
            'location' => 'АЦ-1, отсек задний',
            'notes' => 'Резервный рукав'
        ]
    ];

    $hose_count = 0;
    echo '<div class="hose-grid">';
    foreach($hoses as $hose) {
        $query = "INSERT OR IGNORE INTO fire_hoses 
                  (department_id, inventory_number, diameter, length, material, 
                   manufacture_date, pressure_test_date, next_test_date, status, location, notes) 
                  VALUES 
                  (:department_id, :inventory_number, :diameter, :length, :material,
                   :manufacture_date, :pressure_test_date, :next_test_date, :status, :location, :notes)";
        
        $stmt = $db->prepare($query);
        $stmt->execute($hose);
        $hose_count++;
        
        echo '<div class="hose-card">
            <h4>🔥 ' . $hose['inventory_number'] . '</h4>
            <p><strong>Диаметр:</strong> ' . $hose['diameter'] . ' мм</p>
            <p><strong>Длина:</strong> ' . $hose['length'] . ' м</p>
            <p><strong>Материал:</strong> ' . $hose['material'] . '</p>
            <p><strong>Место:</strong> ' . $hose['location'] . '</p>
            <p><strong>Статус:</strong> ' . ($hose['status'] == 'active' ? '✅ Активен' : '🔧 В ремонте') . '</p>
        </div>';
    }
    echo '</div>';

    echo "<div class='message success'>
        <h3>✅ Тестовые данные успешно добавлены!</h3>
        <p>Добавлено: <strong>$dept_count пожарных частей</strong> и <strong>$hose_count пожарных рукавов</strong></p>
    </div>";
    
} catch(PDOException $exception) {
    echo "<div class='message error'>
        <h3>❌ Ошибка добавления данных:</h3>
        <p>" . $exception->getMessage() . "</p>
    </div>";
}

echo '<div class="nav-links">
    <a href="hose_inventory.php">📋 Перейти к инвентарю</a>
    <a href="hose_management.php">⚙️ Управление рукавами</a>
</div>';

echo '</div></div></body></html>';
?>