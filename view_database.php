<?php
include_once 'config/database.php';
include_once 'models/FireHose.php';

$database = new Database();
$db = $database->getConnection();
$firehose = new FireHose($db);

// Получаем все рукава
$hoses = $firehose->readAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Просмотр базы данных - Инвентарь пожарных рукавов</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .nav {
            background: #34495e;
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
            padding: 30px;
        }

        .section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
            border: 1px solid #e9ecef;
        }

        .section h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #3498db;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            font-size: 14px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }

        th {
            background: #3498db;
            color: white;
            font-weight: 600;
            position: sticky;
            top: 0;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8em;
            font-weight: 600;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .badge-info {
            background: #d1ecf1;
            color: #0c5460;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .stat-card .number {
            font-size: 2em;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-card .label {
            font-size: 0.9em;
            opacity: 0.9;
        }

        @media (max-width: 768px) {
            .nav {
                flex-direction: column;
                align-items: center;
            }
            
            table {
                font-size: 12px;
            }
            
            th, td {
                padding: 8px 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📖 Просмотр базы данных</h1>
            <p>Инвентарь пожарных рукавов - Все данные системы</p>
        </div>

        <div class="nav">
            <a href="init_database.php">🔄 Инициализация БД</a>
            <a href="add_test_data.php">🧪 Тестовые данные</a>
            <a href="admin_panel.php">⚙️ Панель управления</a>
            <a href="index.html">🏠 Главная страница</a>
        </div>

        <div class="content">
            <!-- Статистика -->
            <div class="stats">
                <?php
                $total_hoses = 0;
                $service_hoses = 0;
                $reserve_hoses = 0;
                $maintenance_hoses = 0;
                $repair_hoses = 0;
                
                $hoses_data = [];
                while ($row = $hoses->fetch(PDO::FETCH_ASSOC)) {
                    $hoses_data[] = $row;
                    $total_hoses++;
                    switch ($row['status']) {
                        case 'service': $service_hoses++; break;
                        case 'reserve': $reserve_hoses++; break;
                        case 'maintenance': $maintenance_hoses++; break;
                        case 'repair': $repair_hoses++; break;
                    }
                }
                ?>
                <div class="stat-card">
                    <div class="number"><?php echo $total_hoses; ?></div>
                    <div class="label">Всего рукавов</div>
                </div>
                <div class="stat-card">
                    <div class="number"><?php echo $service_hoses; ?></div>
                    <div class="label">В эксплуатации</div>
                </div>
                <div class="stat-card">
                    <div class="number"><?php echo $reserve_hoses; ?></div>
                    <div class="label">В резерве</div>
                </div>
                <div class="stat-card">
                    <div class="number"><?php echo $maintenance_hoses + $repair_hoses; ?></div>
                    <div class="label">На обслуживании/ремонте</div>
                </div>
            </div>

            <!-- Таблица рукавов -->
            <div class="section">
                <h2>🚒 Пожарные рукава (<?php echo $total_hoses; ?> шт.)</h2>
                
                <?php if ($total_hoses > 0): ?>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Инв. номер</th>
                                <th>Диаметр</th>
                                <th>Длина</th>
                                <th>Материал</th>
                                <th>Местоположение</th>
                                <th>Статус</th>
                                <th>Дата изготовления</th>
                                <th>Последнее испытание</th>
                                <th>Следующее испытание</th>
                                <th>Пожарная часть</th>
                                <th>Примечания</th>
                                <th>Создан</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($hoses_data as $row): 
                                $status_badge = match($row['status']) {
                                    'service' => 'badge-success',
                                    'reserve' => 'badge-info',
                                    'maintenance' => 'badge-warning',
                                    'repair' => 'badge-danger',
                                    default => 'badge-info'
                                };
                                
                                $status_text = match($row['status']) {
                                    'service' => 'В эксплуатации',
                                    'reserve' => 'В резерве',
                                    'maintenance' => 'На обслуживании',
                                    'repair' => 'В ремонте',
                                    default => $row['status']
                                };
                            ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['inventory_number']); ?></strong></td>
                                <td><?php echo $row['diameter']; ?> мм</td>
                                <td><?php echo $row['length']; ?> м</td>
                                <td><?php echo htmlspecialchars($row['material'] ?? 'Резина'); ?></td>
                                <td><?php echo htmlspecialchars($row['location']); ?></td>
                                <td>
                                    <span class="badge <?php echo $status_badge; ?>">
                                        <?php echo $status_text; ?>
                                    </span>
                                </td>
                                <td><?php echo $row['manufacture_date']; ?></td>
                                <td><?php echo $row['pressure_test_date']; ?></td>
                                <td>
                                    <?php 
                                    $next_test = new DateTime($row['next_test_date']);
                                    $today = new DateTime();
                                    $interval = $today->diff($next_test);
                                    $days = $interval->format('%r%a');
                                    
                                    if ($days < 0) {
                                        echo '<span style="color: #e74c3c; font-weight: bold;">';
                                    } elseif ($days <= 30) {
                                        echo '<span style="color: #f39c12; font-weight: bold;">';
                                    } else {
                                        echo '<span>';
                                    }
                                    echo $row['next_test_date'] . '</span>';
                                    ?>
                                </td>
                                <td>ПЧ-<?php echo $row['department_id']; ?></td>
                                <td><?php echo htmlspecialchars($row['notes'] ?? ''); ?></td>
                                <td><?php echo $row['created_at']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div style="text-align: center; padding: 40px; color: #5f6368;">
                    <span class="material-icons" style="font-size: 48px; margin-bottom: 16px; display: block;">inventory_2</span>
                    <p>В базе данных нет рукавов</p>
                    <a href="add_test_data.php" style="display: inline-block; margin-top: 15px; padding: 10px 20px; background: #3498db; color: white; text-decoration: none; border-radius: 5px;">
                        Добавить тестовые данные
                    </a>
                </div>
                <?php endif; ?>
            </div>

            <!-- Информация о структуре базы -->
            <div class="section">
                <h2>📊 Информация о базе данных</h2>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <h3>Структура таблицы fire_hoses</h3>
                        <ul style="list-style: none; padding: 0;">
                            <li>✅ <strong>id</strong> - PRIMARY KEY AUTO_INCREMENT</li>
                            <li>✅ <strong>inventory_number</strong> - Инвентарный номер</li>
                            <li>✅ <strong>diameter</strong> - Диаметр (мм)</li>
                            <li>✅ <strong>length</strong> - Длина (м)</li>
                            <li>✅ <strong>material</strong> - Материал</li>
                            <li>✅ <strong>location</strong> - Местоположение</li>
                            <li>✅ <strong>status</strong> - Статус рукава</li>
                            <li>✅ <strong>manufacture_date</strong> - Дата изготовления</li>
                            <li>✅ <strong>pressure_test_date</strong> - Дата последнего испытания</li>
                            <li>✅ <strong>next_test_date</strong> - Дата следующего испытания</li>
                            <li>✅ <strong>department_id</strong> - ID пожарной части</li>
                            <li>✅ <strong>notes</strong> - Примечания</li>
                            <li>✅ <strong>created_at</strong> - Дата создания записи</li>
                        </ul>
                    </div>
                    <div>
                        <h3>Статусы рукавов</h3>
                        <ul style="list-style: none; padding: 0;">
                            <li><span class="badge badge-success">service</span> - В эксплуатации</li>
                            <li><span class="badge badge-info">reserve</span> - В резерве</li>
                            <li><span class="badge badge-warning">maintenance</span> - На обслуживании</li>
                            <li><span class="badge badge-danger">repair</span> - В ремонте</li>
                        </ul>
                        
                        <h3 style="margin-top: 20px;">Пожарные части</h3>
                        <ul style="list-style: none; padding: 0;">
                            <li>🏢 <strong>ПЧ-1</strong> - Центральная часть</li>
                            <li>🏢 <strong>ПЧ-2</strong> - Северная часть</li>
                            <li>🏢 <strong>ПЧ-3</strong> - Южная часть</li>
                            <li>🏢 <strong>ПЧ-4</strong> - Западная часть</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>