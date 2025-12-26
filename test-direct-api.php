<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json; charset=UTF-8");

echo "🐾 Testing Direct Controller Access – Klinik Hewan\n\n";

// ===============================
// LOAD FILES
// ===============================
require_once 'app/config/Config.php';
require_once 'app/config/Database.php';

require_once 'app/core/Model.php';
require_once 'app/core/Controller.php';

// MODELS
require_once 'app/models/Hewan.php';
require_once 'app/models/Queue.php';

// SERVICES
require_once 'app/services/HewanService.php';
require_once 'app/services/QueueService.php';

// CONTROLLERS
require_once 'app/controllers/HewanController.php';
require_once 'app/controllers/QueueController.php';

try {
    echo "✅ All files loaded successfully!\n\n";

    // ===============================
    // TEST HEWAN CONTROLLER
    // ===============================
    echo "➡️ Testing HewanController...\n";

    $hewanController = new HewanController();
    echo "✅ HewanController instantiated!\n";

    if (method_exists($hewanController, 'index')) {
        echo "✅ Method 'index' exists in HewanController\n";
        echo "➡️ Calling HewanController::index()\n\n";
        $hewanController->index();
    } else {
        echo "❌ ERROR: Method 'index' not found in HewanController\n";
    }

    echo "\n--------------------------------------\n\n";

    // ===============================
    // TEST QUEUE CONTROLLER
    // ===============================
    echo "➡️ Testing QueueController...\n";

    $queueController = new QueueController();
    echo "✅ QueueController instantiated!\n";

    if (method_exists($queueController, 'index')) {
        echo "✅ Method 'index' exists in QueueController\n";
        echo "➡️ Calling QueueController::index()\n\n";
        $queueController->index();
    } else {
        echo "❌ ERROR: Method 'index' not found in QueueController\n";
    }

} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "\nTrace:\n" . $e->getTraceAsString();
} catch (Error $e) {
    echo "❌ FATAL ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
