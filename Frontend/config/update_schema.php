<?php
include_once "configiptv.php";
try {
    $db = config::getConnexion();
    // Add vote_count column if it doesn't exist
    $sql = "ALTER TABLE iptv_channel ADD COLUMN vote_count INT(11) NOT NULL DEFAULT 0";
    $db->exec($sql);
    echo "Column vote_count added successfully.<br>";
    
    // Initialize vote_count to 1 for existing ratings > 0 to avoid division by zero
    $sqlInit = "UPDATE iptv_channel SET vote_count = 1 WHERE raiting > 0 AND vote_count = 0";
    $db->exec($sqlInit);
    echo "Initialized vote_count for existing data.<br>";

} catch (Exception $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "Column vote_count already exists.<br>";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
?>

