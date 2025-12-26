<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🐾 Test Koneksi Database – Klinik Hewan</h2>";

// ===============================
// 1. CEK FILE EXISTS
// ===============================
echo "<h3>1️⃣ Cek File Exists</h3>";
$files = [
    'app/config/Config.php',
    'app/config/Database.php',
    'app/core/Model.php',
    'app/models/Hewan.php',
    'app/models/Queue.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "✅ {$file} - EXISTS<br>";
    } else {
        echo "❌ {$file} - NOT FOUND<br>";
    }
}

// ===============================
// 2. LOAD FILES
// ===============================
echo "<h3>2️⃣ Load Files</h3>";
try {
    require_once 'app/config/Config.php';
    echo "✅ Config.php loaded<br>";

    require_once 'app/config/Database.php';
    echo "✅ Database.php loaded<br>";

    require_once 'app/core/Model.php';
    echo "✅ Model.php loaded<br>";

    require_once 'app/models/Hewan.php';
    echo "✅ Hewan.php loaded<br>";

    require_once 'app/models/Queue.php';
    echo "✅ Queue.php loaded<br>";

} catch (Exception $e) {
    echo "❌ Error loading file: " . $e->getMessage() . "<br>";
    die();
}

// ===============================
// 3. TEST DATABASE CONNECTION
// ===============================
echo "<h3>3️⃣ Test Database Connection</h3>";
try {
    $db = new Database();
    $conn = $db->getConnection();

    if ($conn) {
        echo "✅ Database connected successfully!<br>";
        echo "📦 Database: " . Config::$DB_NAME . "<br>";

        // Test tabel hewan
        $stmt = $conn->query("SELECT COUNT(*) as total FROM hewan");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "✅ Total data hewan: " . $result['total'] . "<br>";

        // Test tabel antrian
        $stmt = $conn->query("SELECT COUNT(*) as total FROM antrian");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "✅ Total data antrian: " . $result['total'] . "<br>";

    } else {
        echo "❌ Database connection failed<br>";
    }
} catch (Exception $e) {
    echo "❌ Error DB: " . $e->getMessage() . "<br>";
}

// ===============================
// 4. TEST MODEL HEWAN
// ===============================
echo "<h3>4️⃣ Test Model Hewan</h3>";
try {
    $hewan = new Hewan($conn);
    $stmt = $hewan->getAll();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "✅ Model Hewan works! Data:<br>";
    echo "<pre>";
    print_r($data);
    echo "</pre>";

} catch (Exception $e) {
    echo "❌ Model Hewan Error: " . $e->getMessage() . "<br>";
}

// ===============================
// 5. TEST MODEL QUEUE
// ===============================
echo "<h3>5️⃣ Test Model Antrian</h3>";
try {
    $queue = new Queue($conn);
    $stmt = $queue->getAll();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "✅ Model Queue works! Data:<br>";
    echo "<pre>";
    print_r($data);
    echo "</pre>";

} catch (Exception $e) {
    echo "❌ Model Queue Error: " . $e->getMessage() . "<br>";
}
