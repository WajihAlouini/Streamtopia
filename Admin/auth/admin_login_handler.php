<?php
if (session_status() === PHP_SESSION_NONE) {

    session_start();

}
require_once '../../Frontend/core/config.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Email and password are required.";
        header('Location: sign_in.html');
        exit();
    }

    try {
        $db = Database::getConnexion();
        // We allow login via Email or Name for flexibility
        $query = $db->prepare('SELECT * FROM accounts WHERE (Email = :email OR Name = :name) AND Password = :password');
        $query->bindParam(':email', $email);
        $query->bindParam(':name', $email); // Checking name field too
        $query->bindParam(':password', $password);
        $query->execute();

        $user = $query->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if ($user['role'] !== 'admin') {
                $_SESSION['error'] = "Access denied. You do not have administrator privileges.";
                header('Location: sign_in.html');
                exit();
            }

            $_SESSION['admin_id'] = $user['User_id'];
            $_SESSION['admin_name'] = $user['Name'];
            $_SESSION['admin_role'] = $user['role'];
            
            // Redirect to Admin Dashboard
            header('Location: ../index.php');
            exit();
        } else {
            $_SESSION['error'] = "Invalid credentials.";
            header('Location: sign_in.html');
            exit();
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Connection failed: " . $e->getMessage();
        header('Location: sign_in.html');
        exit();
    }
}
?>




