<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Обработка OPTIONS запроса для CORS
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

try {
    include_once 'config/database.php';
    include_once 'models/FireHose.php';

    $database = new Database();
    $db = $database->getConnection();
    $firehose = new FireHose($db);

    $action = $_GET['action'] ?? '';

    switch ($action) {
        case 'get_all':
            $hoses = $firehose->readAll();
            $result = [];
            while ($row = $hoses->fetch(PDO::FETCH_ASSOC)) {
                $result[] = [
                    'id' => $row['id'],
                    'inventory_number' => $row['inventory_number'],
                    'diameter' => $row['diameter'],
                    'length' => $row['length'],
                    'location' => $row['location'],
                    'status' => $row['status'],
                    'next_test_date' => $row['next_test_date'],
                    'pressure_test_date' => $row['pressure_test_date'],
                    'notes' => $row['notes'] ?? '',
                    'department_id' => $row['department_id'] ?? 1
                ];
            }
            echo json_encode($result);
            break;

        case 'get_stats':
            $hoses = $firehose->readAll();
            $stats = [
                'total' => 0,
                'active' => 0,
                'testing' => 0,
                'repair' => 0
            ];
            
            while ($row = $hoses->fetch(PDO::FETCH_ASSOC)) {
                $stats['total']++;
                switch ($row['status']) {
                    case 'service': 
                    case 'reserve': 
                        $stats['active']++; 
                        break;
                    case 'maintenance': 
                        $stats['testing']++;
                        break;
                    case 'repair': 
                        $stats['repair']++; 
                        break;
                    default: 
                        $stats['active']++; 
                        break;
                }
            }
            echo json_encode($stats);
            break;

        case 'add':
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);
            
            if (!$data) {
                throw new Exception('Invalid JSON data');
            }
            
            // Проверяем уникальность инвентарного номера
            $check_sql = "SELECT id FROM fire_hoses WHERE inventory_number = :inventory_number";
            $check_stmt = $db->prepare($check_sql);
            $check_stmt->bindParam(":inventory_number", $data['inventory_number']);
            $check_stmt->execute();
            
            if ($check_stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Рукав с таким инвентарным номером уже существует']);
                break;
            }
            
            $firehose->inventory_number = $data['inventory_number'];
            $firehose->diameter = $data['diameter'];
            $firehose->length = $data['length'];
            $firehose->location = $data['location'];
            $firehose->status = $data['status'] ?? 'service';
            $firehose->material = 'Резина';
            $firehose->manufacture_date = date('Y-m-d');
            $firehose->pressure_test_date = date('Y-m-d');
            $firehose->next_test_date = date('Y-m-d', strtotime('+1 year'));
            $firehose->notes = $data['notes'] ?? '';
            $firehose->department_id = $data['department_id'] ?? 1;
            
            if ($firehose->create()) {
                echo json_encode(['success' => true, 'message' => 'Рукав добавлен']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Ошибка добавления рукава']);
            }
            break;

        case 'update_status':
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);
            
            if (!$data) {
                throw new Exception('Invalid JSON data');
            }
            
            $firehose->id = $data['id'];
            
            // Сначала получаем текущие данные рукава
            if ($firehose->readOne()) {
                $firehose->status = $data['status'] ?? $firehose->status;
                $firehose->next_test_date = $data['next_test_date'] ?? $firehose->next_test_date;
                $firehose->notes = $data['notes'] ?? $firehose->notes;
                
                if ($firehose->update()) {
                    echo json_encode(['success' => true, 'message' => 'Статус обновлен']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Ошибка обновления']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Рукав не найден']);
            }
            break;

        case 'delete':
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);
            
            if (!$data) {
                throw new Exception('Invalid JSON data');
            }
            
            $firehose->id = $data['id'];
            
            if ($firehose->delete()) {
                echo json_encode(['success' => true, 'message' => 'Рукав удален']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Ошибка удаления']);
            }
            break;

        default:
            echo json_encode(['error' => 'Неизвестное действие: ' . $action]);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}
?>