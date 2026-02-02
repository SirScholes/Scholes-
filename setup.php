<?php
// Quick setup script
echo "<h2>TechShop Setup Check</h2>";

// Check PHP version
echo "PHP Version: " . phpversion() . "<br>";

// Check PDO MySQL
if (extension_loaded('pdo_mysql')) {
    echo "PDO MySQL: ✓ Enabled<br>";
} else {
    echo "PDO MySQL: ✗ Not enabled<br>";
}

// Check if database exists
try {
    $pdo = new PDO('mysql:host=localhost', 'root', '');
    $stmt = $pdo->query("SHOW DATABASES LIKE 'techshop_db'");
    if ($stmt->rowCount() > 0) {
        echo "Database: ✓ techshop_db exists<br>";
    } else {
        echo "Database: ✗ techshop_db doesn't exist<br>";
    }
} catch (PDOException $e) {
    echo "Database connection failed: " . $e->getMessage() . "<br>";
}

// Check directory structure
$dirs = ['api', 'css', 'js', 'assets/images', 'partials'];
foreach ($dirs as $dir) {
    if (is_dir($dir)) {
        echo "Directory $dir: ✓ Exists<br>";
    } else {
        echo "Directory $dir: ✗ Missing<br>";
    }
}

echo "<h3>Next Steps:</h3>";
echo "1. Import the SQL file in phpMyAdmin<br>";
echo "2. Update database credentials in api/config/database.php if needed<br>";
echo "3. Visit http://localhost/techshop-electronics/<br>";
?>