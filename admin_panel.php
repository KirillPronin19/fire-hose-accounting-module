<?php
session_start();
include_once 'config/database.php';
include_once 'models/FireHose.php';

$database = new Database();
$db = $database->getConnection();
$firehose = new FireHose($db);

// Обработка действий
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? '';

if ($action === 'delete_hose' && $id) {
    $firehose->id = $id;
    if($firehose->delete()) {
        $message = "✅ Рукав удален!";
    } else {
        $message = "❌ Ошибка удаления рукава!";
    }
}

// Проверяем существование ключа 'action' в $_POST перед использованием
if (isset($_POST['action'])) {
    $postAction = $_POST['action'];
    
    if ($postAction === 'add_hose') {
        // Проверяем уникальность инвентарного номера
        $check_sql = "SELECT id FROM fire_hoses WHERE inventory_number = :inventory_number";
        $check_stmt = $db->prepare($check_sql);
        $check_stmt->bindParam(":inventory_number", $_POST['inventory_number']);
        $check_stmt->execute();
        
        if ($check_stmt->fetch()) {
            $message = "❌ Ошибка: рукав с таким инвентарным номером уже существует!";
        } else {
            $firehose->hose_number = $_POST['inventory_number'];
            $firehose->diameter = $_POST['diameter'];
            $firehose->length = $_POST['length'];
            $firehose->material = "Резина";
            $firehose->manufacture_date = $_POST['last_check'];
            $firehose->pressure_test_date = $_POST['last_check'];
            $firehose->next_test_date = $_POST['next_check'];
            $firehose->status = $_POST['status'];
            $firehose->location = $_POST['location'];
            $firehose->notes = "";
            $firehose->department_id = 1;
            
            if($firehose->create()) {
                $message = "✅ Рукав добавлен!";
            } else {
                $message = "❌ Ошибка добавления рукава!";
            }
        }
    }
}

// Получение данных
$hoses = $firehose->readAll();

// Статистика
$total_hoses = 0;
$service_hoses = 0;
$reserve_hoses = 0;

while ($row = $hoses->fetch(PDO::FETCH_ASSOC)) {
    $total_hoses++;
    if ($row['status'] === 'service') $service_hoses++;
    if ($row['status'] === 'reserve') $reserve_hoses++;
}
$hoses->execute(); // Сбрасываем курсор
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель управления - Инвентарь пожарных рукавов</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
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
            padding: 30px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .stat-card h3 {
            font-size: 1.1em;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .stat-card .number {
            font-size: 2.5em;
            font-weight: bold;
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
            border-bottom: 2px solid #e84118;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }

        th {
            background: #e84118;
            color: white;
            font-weight: 600;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s ease;
            font-size: 0.9em;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .btn-success {
            background: #27ae60;
            color: white;
        }

        .btn-success:hover {
            background: #219a52;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #2c3e50;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 2px solid #e9ecef;
            border-radius: 5px;
            font-size: 1em;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #e84118;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
            font-weight: 600;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .nav {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚒 Панель управления</h1>
            <p>Инвентарь пожарных рукавов - Административная панель</p>
        </div>

        <div class="nav">
            <a href="index.html">🏠 Главная</a>
            <a href="hose_inventory.php">📋 Инвентарь</a>
            <a href="init_database.php">🔄 Инициализация БД</a>
            <a href="add_test_data.php">🧪 Тестовые данные</a>
            <a href="view_database.php">👁️ Просмотр БД</a>
        </div>

        <div class="content">
            <?php if (isset($message)): ?>
                <div class="message <?php echo strpos($message, '✅') !== false ? 'success' : 'error'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <div class="stats">
                <div class="stat-card">
                    <h3>🚒 Всего рукавов</h3>
                    <div class="number"><?php echo $total_hoses; ?></div>
                </div>
                <div class="stat-card">
                    <h3>✅ В эксплуатации</h3>
                    <div class="number"><?php echo $service_hoses; ?></div>
                </div>
                <div class="stat-card">
                    <h3>📦 В резерве</h3>
                    <div class="number"><?php echo $reserve_hoses; ?></div>
                </div>
                <div class="stat-card">
                    <h3>⚠️ На обслуживании</h3>
                    <div class="number"><?php echo $total_hoses - $service_hoses - $reserve_hoses; ?></div>
                </div>
            </div>

            <div class="section">
                <h2>🚒 Управление пожарными рукавами</h2>
                
                <div class="form-row">
                    <div>
                        <h3>Добавить рукав</h3>
                        <form method="POST">
                            <input type="hidden" name="action" value="add_hose">
                            <div class="form-group">
                                <label>Инвентарный номер (уникальный):</label>
                                <input type="text" name="inventory_number" class="form-control" value="РК-<?php echo rand(100, 999); ?>" required>
                                <small style="color: #666;">Измените номер если нужно</small>
                            </div>
                            <div class="form-group">
                                <label>Диаметр (мм):</label>
                                <input type="number" name="diameter" class="form-control" required min="1">
                            </div>
                            <div class="form-group">
                                <label>Длина (м):</label>
                                <input type="number" name="length" class="form-control" required min="1" step="0.1">
                            </div>
                            <div class="form-group">
                                <label>Место хранения:</label>
                                <input type="text" name="location" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Статус:</label>
                                <select name="status" class="form-control" required>
                                    <option value="service">В эксплуатации</option>
                                    <option value="reserve">В резерве</option>
                                    <option value="maintenance">На обслуживании</option>
                                    <option value="repair">В ремонте</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Последняя проверка:</label>
                                <input type="date" name="last_check" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Следующая проверка:</label>
                                <input type="date" name="next_check" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-success">➕ Добавить рукав</button>
                        </form>
                    </div>
                    
                    <div>
                        <h3>Список рукавов</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>Инв. №</th>
                                    <th>Диаметр</th>
                                    <th>Длина</th>
                                    <th>Статус</th>
                                    <th>Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $hoses->fetch(PDO::FETCH_ASSOC)): 
                                    $status_badge = match($row['status']) {
                                        'service' => 'badge-success',
                                        'reserve' => 'badge-warning',
                                        default => 'badge-danger'
                                    };
                                    
                                    $status_text = match($row['status']) {
                                        'service' => 'В эксплуатации',
                                        'reserve' => 'В резерве',
                                        'maintenance' => 'На обслуживании',
                                        'repair' => 'В ремонте',
                                        default => 'Неизвестно'
                                    };
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($row['inventory_number']); ?></strong></td>
                                    <td><?php echo $row['diameter']; ?> мм</td>
                                    <td><?php echo $row['length']; ?> м</td>
                                    <td>
                                        <span class="badge <?php echo $status_badge; ?>">
                                            <?php echo $status_text; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="?action=delete_hose&id=<?php echo $row['id']; ?>" 
                                           class="btn btn-danger"
                                           onclick="return confirm('Удалить рукав?')">🗑️ Удалить</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Автоматическое скрытие сообщений через 5 секунд
        setTimeout(() => {
            const messages = document.querySelectorAll('.message');
            messages.forEach(message => {
                message.style.opacity = '0';
                message.style.transition = 'opacity 0.5s ease';
                setTimeout(() => message.remove(), 500);
            });
        }, 5000);

        // Установка дат по умолчанию
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            const nextYear = new Date();
            nextYear.setFullYear(nextYear.getFullYear() + 1);
            const nextYearFormatted = nextYear.toISOString().split('T')[0];
            
            document.querySelector('input[name="last_check"]').value = today;
            document.querySelector('input[name="next_check"]').value = nextYearFormatted;
        });
    </script>
</body>
</html>