<?php
if (session_status() === PHP_SESSION_NONE) {

    session_start();

}
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Correct path from Admin/theme/auth/ to Frontend/core/config.php
require_once __DIR__ . '/../../Frontend/core/config.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $repeat_password = $_POST['repeat_password'] ?? '';

    if (empty($username) || empty($email) || empty($password)) {
        $_SESSION['error'] = "All mandatory fields are required.";
        header('Location: sign_up.php');
        exit();
    }

    if ($password !== $repeat_password) {
        $_SESSION['error'] = "Passwords do not match.";
        header('Location: sign_up.php');
        exit();
    }

    try {
        $db = Database::getConnexion();
        
        // Check if exists
        $check = $db->prepare('SELECT * FROM accounts WHERE Name = :name OR Email = :email');
        $check->bindParam(':name', $username);
        $check->bindParam(':email', $email);
        $check->execute();
        
        if ($check->rowCount() > 0) {
            $_SESSION['error'] = "Username or Email already exists.";
            header('Location: sign_up.php');
            exit();
        }

        // Insert as ADMIN
        $query = $db->prepare('INSERT INTO accounts (Name, Email, Password, role, age) VALUES (:name, :email, :password, "admin", 0)');
        $query->bindParam(':name', $username);
        $query->bindParam(':email', $email);
        $query->bindParam(':password', $password); // Note: Should hash in production
        $query->execute();

        $_SESSION['success'] = "Admin account created successfully! Please sign in.";
        header('Location: sign_in.html');
        exit();

    } catch (PDOException $e) {
        $_SESSION['error'] = "Database Error: " . $e->getMessage();
        header('Location: sign_up.php');
        exit();
    } catch (Exception $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
        header('Location: sign_up.php');
        exit();
    }
} else {
    // If accessed directly without POST
    header('Location: sign_up.php');
    exit();
}
?>





