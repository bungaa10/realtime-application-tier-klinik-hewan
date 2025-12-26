<?php
// ===============================
// ERROR & DEBUG (DEV MODE)
// ===============================
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// ===============================
// HEADERS (REST + CORS)
// ===============================
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Handle preflight (CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// ===============================
// BOOTSTRAP APLIKASI
// ===============================
try {
    // CONFIG & CORE
    require_once '../app/config/Config.php';
    require_once '../app/config/Database.php';

    require_once '../app/core/Model.php';
    require_once '../app/core/Controller.php';
    require_once '../app/core/App.php';

    // ===============================
    // MODELS (KLINIK HEWAN)
    // ===============================
    require_once '../app/models/Hewan.php';
    require_once '../app/models/Queue.php';

    // ===============================
    // SERVICES
    // ===============================
    require_once '../app/services/HewanService.php';
    require_once '../app/services/QueueService.php';

    // ===============================
    // CONTROLLERS
    // ===============================
    require_once '../app/controllers/HewanController.php';
    require_once '../app/controllers/QueueController.php';

    // ===============================
    // START APPLICATION
    // ===============================
    $app = new App();

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error'   => $e->getMessage(),
        'file'    => $e->getFile(),
        'line'    => $e->getLine()
    ], JSON_PRETTY_PRINT);
} catch (Error $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error'   => $e->getMessage(),
        'file'    => $e->getFile(),
        'line'    => $e->getLine()
    ], JSON_PRETTY_PRINT);
}
