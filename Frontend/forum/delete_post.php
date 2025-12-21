<?php
session_start(); 

require '../config/forum_db_connection.php';

if (isset($_POST['title']) && isset($_SESSION['username'])) {
    try {
        // Only allow deletion if the user is the owner (or we could add admin check later)
        $req = "DELETE FROM forum WHERE title = :title AND username = :username";
        $query = $pdo->prepare($req);
        $query->execute([
            'title' => $_POST['title'],
            'username' => $_SESSION['username']
        ]);
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}

header('location:index.php');
?>

