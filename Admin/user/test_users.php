<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>User List Debug</h1>";

try {
    include_once __DIR__ . "/../../Frontend/core/config.php";
    echo "<p>✓ Config loaded</p>";
    
    $db = Database::getConnexion();
    echo "<p>✓ Database connected</p>";
    
    $sql = "SELECT accounts.*, abonnement.id_abon, abonnement.vod, abonnement.iptv, abonnement.audio_books 
            FROM accounts 
            LEFT JOIN abonnement ON accounts.User_id = abonnement.User_id 
            ORDER BY accounts.User_id ASC";
    
    $users = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    echo "<p>✓ Query executed. Found " . count($users) . " users</p>";
    
    echo "<h2>Users:</h2>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Age</th><th>VOD</th><th>IPTV</th><th>Books</th></tr>";
    
    foreach ($users as $user) {
        echo "<tr>";
        echo "<td>" . $user['User_id'] . "</td>";
        echo "<td>" . $user['Name'] . "</td>";
        echo "<td>" . $user['Email'] . "</td>";
        echo "<td>" . ($user['role'] ?? 'N/A') . "</td>";
        echo "<td>" . $user['age'] . "</td>";
        echo "<td>" . ($user['vod'] ?? 'N/A') . "</td>";
        echo "<td>" . ($user['iptv'] ?? 'N/A') . "</td>";
        echo "<td>" . ($user['audio_books'] ?? 'N/A') . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<hr>";
    echo "<p><a href='user_list.php'>Back to User List</a></p>";
    
} catch (Exception $e) {
    echo "<h2 style='color:red'>Error:</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<p>File: " . $e->getFile() . "</p>";
    echo "<p>Line: " . $e->getLine() . "</p>";
}
?>




