<?php
session_start();
require '../config/forum_db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $forum_id = isset($_POST['forum_id']) ? $_POST['forum_id'] : null;
    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
    
    if ($forum_id && !empty($comment)) {
        // Get username from session or use default
        $username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Anonymous';
        
        // Insert the reply
        $stmt = $pdo->prepare("INSERT INTO reponses (id_forum, rep, username) VALUES (:id_forum, :rep, :username)");
        $stmt->execute([
            'id_forum' => $forum_id,
            'rep' => $comment,
            'username' => $username
        ]);
        
        // Get the forum title to redirect back
        $stmt = $pdo->prepare("SELECT title FROM forum WHERE id = :id");
        $stmt->execute(['id' => $forum_id]);
        $forum = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($forum) {
            header('Location: view_post.php?title=' . urlencode($forum['title']));
            exit;
        }
    }
}

// If something went wrong, redirect to forum index
header('Location: indexforum.php');
exit;
?>
