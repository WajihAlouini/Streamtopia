
<?php
session_start();
require_once '../core/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['user_login'] ?? '';
    $email = $_POST['user_email'] ?? '';
    $pass1 = $_POST['pass1'] ?? ''; 
    $pass2 = $_POST['pass2'] ?? '';

    if (!empty($username) && !empty($pass1) && !empty($pass2) && !empty($email)) {
        if ($pass1 !== $pass2) {
            $_SESSION['error'] = "Passwords do not match.";
            header('Location: register.php');
            exit();
        }

        try {
            $db = Database::getConnexion();
            
            // Check if user already exists
            $check = $db->prepare('SELECT * FROM accounts WHERE Name = :name OR Email = :email');
            $check->bindParam(':name', $username);
            $check->bindParam(':email', $email);
            $check->execute();
            
            if ($check->rowCount() > 0) {
                $_SESSION['error'] = "Username or Email already exists.";
                header('Location: register.php');
                exit();
            }

            // Insert new user
            $query = $db->prepare('INSERT INTO accounts (Name, Email, Password, age) VALUES (:name, :email, :password, 0)');
            $query->bindParam(':name', $username);
            $query->bindParam(':email', $email);
            $query->bindParam(':password', $pass1);
            $query->execute();

            $_SESSION['success'] = "Registration successful! Please login.";
            header('Location: login.html');
            exit();

        } catch (PDOException $e) {
            $_SESSION['error'] = "Registration failed: " . $e->getMessage();
            header('Location: register.php');
            exit();
        }
    } else {
        $_SESSION['error'] = "Please fill in all required fields.";
        header('Location: register.php');
        exit();
    }
} else {
    // If someone tries to access this file directly without POST
    header('Location: register.php');
    exit();
}
?>
