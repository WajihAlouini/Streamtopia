
<?php
session_start();
require_once '../core/config.php';

if (!isset($_SESSION['user_id'])) {
    // Should be caught by index.php check, but just in case
    header('Location: ../auth/login.html');
    exit();
}

$pdo = Database::getConnexion();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['titrerec'])) {
    try {
        $numrec = uniqid('REC-'); // Generate a unique ID for numrec
        $iduser = $_SESSION['user_id'];
        $titrerec = $_POST['titrerec'];
        $description = $_POST['description'];

        // Modified prompt implied idrec is AI. If not, this might fail, but it's the standard practice.
        // Assuming idrec is AUTO_INCREMENT.
        $query = $pdo->prepare('INSERT INTO reclamation (numrec, titrerec, description, iduser, status) VALUES (:numrec, :titrerec, :description, :iduser, "not done")');
        $query->bindParam(':numrec', $numrec);
        $query->bindParam(':titrerec', $titrerec);
        $query->bindParam(':description', $description);
        $query->bindParam(':iduser', $iduser);
        
        $query->execute();
        
        $success_msg = "Reclamation submitted successfully!";
        
    } catch(PDOException $e) {
        $error_msg = "Error submitting reclamation: " . $e->getMessage();
    }
}

// Fetch user's reclamations
try {
    $query = $pdo->prepare('SELECT * FROM reclamation WHERE iduser = :iduser');
    $query->bindParam(':iduser', $_SESSION['user_id']);
    $query->execute();
    $result = $query->fetchAll();
} catch (PDOException $e) {
    $error_msg = "Error fetching reclamations: " . $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>My Reclamations</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <style>
        body {
            background-color: #141414;
            font-family: Arial, sans-serif;
            color: #FFFFFF;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            color: #E50914;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #222;
        }
        th, td {
            padding: 15px;
            border-bottom: 1px solid #444;
            text-align: left;
        }
        th {
            background-color: #E50914;
            color: white;
        }
        tr:hover {
            background-color: #333;
        }
        .btn-back {
            display: inline-block;
            margin-top: 20px;
            color: #fff;
            text-decoration: none;
            background: #E50914;
            padding: 10px 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>My Reclamations</h1>
        <?php if (isset($success_msg)): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
        <?php endif; ?>
        <?php if (isset($error_msg)): ?>
            <div class="alert alert-danger"><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result): ?>
                    <?php foreach($result as $rec): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($rec['numrec']); ?></td>
                            <td><?php echo htmlspecialchars($rec['titrerec']); ?></td>
                            <td><?php echo htmlspecialchars($rec['description']); ?></td>
                            <td><?php echo htmlspecialchars($rec['status']); ?></td>
                            <td>
                                <form action="delete_claim.php" method="POST" onsubmit="return confirm('Are you sure?');">
                                    <input type="hidden" name="id" value="<?php echo $rec['idrec']; ?>">
                                    <input type="submit" value="Delete" class="btn btn-sm btn-danger">
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5">No reclamations found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <a href="index.php" class="btn-back">Back to Form</a>
    </div>
</body>
</html>
