
<?php
session_start();
require_once '../core/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rating'])) {
    $rating = $_POST['rating'];
    $user_id = $_SESSION['user_id'] ?? 0; // 0 for guest

    try {
        $pdo = Database::getConnexion();
        
        // Ensure table exists (quick fix for dev env, ideally migration)
        $pdo->exec("CREATE TABLE IF NOT EXISTS support_ratings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            rating INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        $stmt = $pdo->prepare("INSERT INTO support_ratings (user_id, rating) VALUES (:uid, :rating)");
        $stmt->execute(['uid' => $user_id, 'rating' => $rating]);
        
        $_SESSION['success_rating'] = "Thanks for your feedback!";
        
    } catch (PDOException $e) {
        // error_log($e->getMessage());
        $_SESSION['error_rating'] = "Error submitting rating.";
    }
}

header('Location: index.php');
exit();
?>
