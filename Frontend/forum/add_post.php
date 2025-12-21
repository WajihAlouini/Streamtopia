<?php
session_start();
require '../config/forum_db_connection.php';

if(isset($_POST['title']) && isset($_POST['descrep'])) {
    $title = $_POST['title'];
    $descrep = $_POST['descrep'];
    // Use session username if available, otherwise check POST, otherwise Guest
    $name = $_SESSION['username'] ?? $_POST['name'] ?? 'Guest';

    // Secured with Prepared Statement
    $stmt = $pdo->prepare("INSERT INTO FORUM (title, descrep, username) VALUES (:title, :descrep, :name)");
    
    if($stmt->execute(['title' => $title, 'descrep' => $descrep, 'name' => $name])){
        header("Location: index.php");
        exit;
    } else {
        echo "Error inserting post.";
    }
} else {
    echo "Missing input data (Title or Description).";
}
?>
