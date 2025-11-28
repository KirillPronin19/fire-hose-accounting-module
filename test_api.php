<?php
header('Content-Type: application/json');

try {
    include_once 'config/database.php';
    include_once 'models/FireHose.php';

    $database = new Database();
    $db = $database->getConnection();
    $firehose = new FireHose($db);

    $hoses = $firehose->readAll();
    $count = 0;
    while ($row = $hoses->fetch(PDO::FETCH_ASSOC)) {
        $count++;
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'API работает',
        'hose_count' => $count
    ]);

} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>