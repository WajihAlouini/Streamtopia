<?php
session_start();
require_once '../core/config.php'; // Uses the existing Database class that connects to 'topia'

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['log'] ?? '';
    $password = $_POST['pwd'] ?? '';

    if (!empty($username) && !empty($password)) {
        try {
            $db = Database::getConnexion();
            $query = $db->prepare('SELECT * FROM accounts WHERE Name = :name AND Password = :password');
            $query->bindParam(':name', $username);
            $query->bindParam(':password', $password);
            $query->execute();

            $user = $query->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $_SESSION['user_id'] = $user['User_id'];
                $_SESSION['username'] = $user['Name'];
                $_SESSION['email'] = $user['Email'];
                
                // Redirect to homepage
                header('Location: ../index.php');
                exit();
            } else {
                $_SESSION['error'] = "Invalid username or password.";
                header('Location: login.html');
                exit();
            }
        } catch (PDOException $e) {
            $_SESSION['error'] = "Connection failed: " . $e->getMessage();
            header('Location: login.html');
            exit();
        }
    } else {
        $_SESSION['error'] = "Please fill in all fields.";
        header('Location: login.html');
        exit();
    }
}
?>
