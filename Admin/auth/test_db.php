<?php
// Test database connection and table existence
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Database Connection Test</h2>";

try {
    require_once __DIR__ . '/../../Frontend/core/config.php';
    echo "✓ Config file loaded successfully<br>";
    
    $db = Database::getConnexion();
    echo "✓ Database connection established<br>";
    
    // Check if accounts table exists
    $stmt = $db->query("SHOW TABLES LIKE 'accounts'");
    if ($stmt->rowCount() > 0) {
        echo "✓ 'accounts' table exists<br>";
        
        // Check if role column exists
        $stmt = $db->query("SHOW COLUMNS FROM accounts LIKE 'role'");
        if ($stmt->rowCount() > 0) {
            echo "✓ 'role' column exists in accounts table<br>";
        } else {
            echo "✗ 'role' column NOT found in accounts table<br>";
            echo "<strong>Action needed:</strong> Run add_role_column.sql<br>";
        }
        
        // Count existing accounts
        $stmt = $db->query("SELECT COUNT(*) as count FROM accounts");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "✓ Found " . $result['count'] . " accounts in database<br>";
        
    } else {
        echo "✗ 'accounts' table NOT found<br>";
        echo "<strong>Action needed:</strong> Run add_user_tables.sql<br>";
    }
    
    echo "<br><strong>Database connection is working!</strong>";
    echo "<br><a href='sign_up.php'>Go to Sign Up</a>";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage();
}
?>




