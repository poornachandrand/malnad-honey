<?php
require_once 'config/config.php';

echo "Testing MALNADHONEY setup...\n";
echo "Site Name: " . SITE_NAME . "\n";
echo "Site URL: " . SITE_URL . "\n";
echo "Database Name: " . DB_NAME . "\n";

// Test database connection
try {
    $db = new Database();
    $conn = $db->getConnection();
    if ($conn) {
        echo "✅ Database connection: SUCCESS\n";
    } else {
        echo "❌ Database connection: FAILED\n";
    }
} catch (Exception $e) {
    echo "❌ Database connection ERROR: " . $e->getMessage() . "\n";
}

echo "Test completed.\n";
?>
