<?php
session_start();
include_once 'config/database.php';
include_once 'models/FireHose.php';

$database = new Database();
$db = $database->getConnection();
$hose = new FireHose($db);

// Обработка действий
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? '';

if ($action === 'delete_hose' && $id) {
    $hose->id = $id;
    if($hose->delete()) {
        $message = "✅ Рукав удален!";
    } else {
        $message = "❌ Ошибка удаления рукава!";
    }
}

if (isset($_POST['action']) && $_POST['action'] === 'add_hose') {
    $hose->department_id = $_POST['department_id'];
    $hose->inventory_number = $_POST['inventory_number'];
    $hose->diameter = $_POST['diameter'];
    $hose->length = $_POST['length'];
    $hose->material = $_POST['material'];
    $hose->manufacture_date = $_POST['manufacture_date'];
    $hose->pressure_test_date = $_POST['pressure_test_date'];
    $hose->next_test_date = $_POST['next_test_date'];
    $hose->status = $_POST['status'];
    $hose->location = $_POST['location'];
    $hose->notes = $_POST['notes'];
    
    if($hose->create()) {
        $message = "✅ Рукав добавлен!";
    } else {
        $message = "❌ Ошибка добавления рукава!";
    }
}

// Получение данных
$hoses = $hose->readAll();
$departments = $db->query("SELECT * FROM fire_departments")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление пожарными рукавами</title>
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
            max-width: 1400px;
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

        .form-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
            border: 1px solid #e9ecef;
        }

        .form-section h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e84118;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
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

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s ease;
            font-size: 1em;
            font-weight: 600;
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
            background: #34495e;
            color: white;
            font-weight: 600;
        }

        tr:hover {
            background: #f8f9fa;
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

        .hose-list {
            max-height: 600px;
            overflow-y: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⚙️ Управление пожарными рукавами</h1>
            <p>Добавление и удаление рукавов</p>
        </div>

        <div class="nav">
            <a href="init_database.php">🔄 Инициализация БД</a>
            <a href="add_test_data.php">🧪 Тестовые данные</a>
            <a href="hose_inventory.php">📋 Просмотр инвентаря</a>
        </div>

        <div class="content">
            <?php if (isset($message)): ?>
                <div class="message <?php echo strpos($message, '✅') !== false ? 'success' : 'error'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <div class="form-row">
                <div class="form-section">
                    <h2>➕ Добавить новый рукав</h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="add_hose">
                        
                        <div class="form-group">
                            <label>Инвентарный номер:</label>
                            <input type="text" name="inventory_number" class="form-control" required 
                                   placeholder="РК-2024-001">
                        </div>

                        <div class="form-group">
                            <label>Пожарная часть:</label>
                            <select name="department_id" class="form-control" required>
                                <option value="">Выберите ПСЧ</option>
                                <?php foreach($departments as $dept): ?>
                                <option value="<?php echo $dept['id']; ?>">
                                    <?php echo htmlspecialchars($dept['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div class="form-group">
                                <label>Диаметр (мм):</label>
                                <input type="number" name="diameter" class="form-control" required 
                                       min="25" max="150" value="77">
                            </div>

                            <div class="form-group">
                                <label>Длина (м):</label>
                                <input type="number" name="length" class="form-control" required 
                                       min="10" max="50" value="20">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Материал:</label>
                            <select name="material" class="form-control" required>
                                <option value="латекс">Латекс</option>
                                <option value="полимер">Полимер</option>
                                <option value="резина">Резина</option>
                                <option value="полиэстер">Полиэстер</option>
                            </select>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
                            <div class="form-group">
                                <label>Дата изготовления:</label>
                                <input type="date" name="manufacture_date" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Дата последней проверки:</label>
                                <input type="date" name="pressure_test_date" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Дата след. проверки:</label>
                                <input type="date" name="next_test_date" class="form-control" required>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div class="form-group">
                                <label>Статус:</label>
                                <select name="status" class="form-control" required>
                                    <option value="active">Активен</option>
                                    <option value="repair">В ремонте</option>
                                    <option value="written_off">Списан</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Место хранения:</label>
                                <input type="text" name="location" class="form-control" required 
                                       placeholder="АЦ-1, отсек правый">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Примечания:</label>
                            <textarea name="notes" class="form-control" rows="3" 
                                      placeholder="Дополнительная информация..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-success">➕ Добавить рукав</button>
                    </form>
                </div>
                
                <div class="form-section">
                    <h2>📋 Список рукавов</h2>
                    <div class="hose-list">
                        <?php if ($hoses->rowCount() > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Инв. номер</th>
                                    <th>Диаметр × Длина</th>
                                    <th>ПСЧ</th>
                                    <th>Статус</th>
                                    <th>Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $hoses->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($row['inventory_number']); ?></strong>
                                    </td>
                                    <td><?php echo $row['diameter']; ?>мм × <?php echo $row['length']; ?>м</td>
                                    <td><?php echo htmlspecialchars($row['department_name']); ?></td>
                                    <td>
                                        <?php 
                                        switch($row['status']) {
                                            case 'active': echo '✅ Активен'; break;
                                            case 'repair': echo '🔧 В ремонте'; break;
                                            case 'written_off': echo '❌ Списан'; break;
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <a href="?action=delete_hose&id=<?php echo $row['id']; ?>" 
                                           class="btn btn-danger"
                                           onclick="return confirm('Удалить рукав <?php echo $row['inventory_number']; ?>?')">
                                           🗑️ Удалить
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                        <div style="text-align: center; padding: 40px; color: #7f8c8d;">
                            <h3>📭 Нет данных о рукавах</h3>
                            <p>Добавьте первый рукав используя форму слева</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Устанавливаем даты по умолчанию
        const today = new Date().toISOString().split('T')[0];
        const nextYear = new Date();
        nextYear.setFullYear(nextYear.getFullYear() + 1);
        const nextYearFormatted = nextYear.toISOString().split('T')[0];
        
        document.querySelector('input[name="manufacture_date"]').value = today;
        document.querySelector('input[name="pressure_test_date"]').value = today;
        document.querySelector('input[name="next_test_date"]').value = nextYearFormatted;

        // Автоматическое скрытие сообщений
        setTimeout(() => {
            const messages = document.querySelectorAll('.message');
            messages.forEach(message => {
                message.style.opacity = '0';
                message.style.transition = 'opacity 0.5s ease';
                setTimeout(() => message.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>