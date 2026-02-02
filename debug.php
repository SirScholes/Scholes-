<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>TechShop Debug</h1>";

// Check PHP version
echo "<h3>PHP Version: " . phpversion() . "</h3>";

// Check PDO
echo "<h3>Checking PDO MySQL:</h3>";
if (extension_loaded('pdo_mysql')) {
    echo "✓ PDO MySQL enabled<br>";
    
    // Try database connection
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=techshop_db', 'root', '');
        echo "✓ Database connection successful<br>";
        
        // Check tables
        $tables = ['users', 'products', 'categories', 'cart', 'orders', 'order_items'];
        foreach ($tables as $table) {
            $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
            if ($stmt->rowCount() > 0) {
                echo "✓ Table '$table' exists<br>";
                
                // Count rows
                $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
                echo "&nbsp;&nbsp;Rows: $count<br>";
            } else {
                echo "✗ Table '$table' missing<br>";
            }
        }
    } catch (PDOException $e) {
        echo "✗ Database connection failed: " . $e->getMessage() . "<br>";
    }
} else {
    echo "✗ PDO MySQL not enabled<br>";
}

// Check file structure
echo "<h3>Checking File Structure:</h3>";
$required_files = [
    'index.php',
    'css/style.css',
    'js/main.js',
    'api/config/database.php',
    'api/products/get_products.php'
];

foreach ($required_files as $file) {
    if (file_exists($file)) {
        echo "✓ $file exists<br>";
    } else {
        echo "✗ $file missing<br>";
    }
}

// Check API endpoint
echo "<h3>Testing API Endpoint:</h3>";
$api_url = 'http://' . $_SERVER['HTTP_HOST'] . '/techshop-electronics/api/products/get_products.php';
echo "API URL: $api_url<br>";

$context = stream_context_create([
    'http' => [
        'ignore_errors' => true
    ]
]);

$response = @file_get_contents($api_url, false, $context);
if ($response === FALSE) {
    echo "✗ API endpoint not accessible<br>";
    echo "Error: " . error_get_last()['message'] . "<br>";
} else {
    echo "✓ API endpoint accessible<br>";
    $data = json_decode($response, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "✓ Valid JSON response<br>";
        echo "Products found: " . count($data['products'] ?? []) . "<br>";
        echo "Categories found: " . count($data['categories'] ?? []) . "<br>";
    } else {
        echo "✗ Invalid JSON response<br>";
        echo "Response: " . htmlspecialchars($response) . "<br>";
    }
}

echo "<h3>Quick Fixes:</h3>";
echo "1. Make sure XAMPP/WAMP is running<br>";
echo "2. Check if database 'techshop_db' exists<br>";
echo "3. Import the SQL file if database is empty<br>";
echo "4. Check file permissions<br>";
?>