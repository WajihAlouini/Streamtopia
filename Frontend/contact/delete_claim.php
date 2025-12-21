
<?php
session_start();
require_once '../core/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.html');
    exit();
}

if (isset($_POST['id'])) {
    try {
        $pdo = Database::getConnexion();
        
        // Secure Delete: Check ownership
        $query = $pdo->prepare('DELETE FROM reclamation WHERE idrec = :idrec AND iduser = :iduser');
        $query->bindParam(':idrec', $_POST['id']);
        $query->bindParam(':iduser', $_SESSION['user_id']);
        $query->execute();
        
    } catch (PDOException $e) {
        // Log error or ignore
        // error_log($e->getMessage());
    }
}

header('Location: claims.php');
exit();
?>
