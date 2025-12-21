<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
if (session_status() === PHP_SESSION_NONE) {

    session_start();

}

include_once __DIR__ . "/../../Frontend/core/config.php";
$db = Database::getConnexion();

// Get user ID from URL
$user_id = $_GET['id'] ?? null;

if (!$user_id) {
    header('Location: user_list.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $age = $_POST['age'] ?? 0;
    $role = $_POST['role'] ?? 'user';
    
    try {
        $stmt = $db->prepare("UPDATE accounts SET Name = :name, Email = :email, age = :age, role = :role WHERE User_id = :id");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':age', $age);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':id', $user_id);
        $stmt->execute();
        
        $_SESSION['success'] = "User updated successfully!";
        header('Location: user_list.php');
        exit();
    } catch (Exception $e) {
        $error = "Error updating user: " . $e->getMessage();
    }
}

// Fetch user data
try {
    $stmt = $db->prepare("SELECT * FROM accounts WHERE User_id = :id");
    $stmt->bindParam(':id', $user_id);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        $_SESSION['error'] = "User not found!";
        header('Location: user_list.php');
        exit();
    }
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>

<!doctype html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
   <title>Edit User - Streamtopia</title>
   <link rel="shortcut icon" href="../assets/images/favicon.ico" />
   <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
   <link rel="stylesheet" href="../assets/css/typography.css">
   <link rel="stylesheet" href="../assets/css/style.css">
   <link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body class="sidebar-main-active right-column-fixed">
   <div id="loading">
      <div id="loading-center"></div>
   </div>
   <div class="wrapper">
      <!-- Sidebar -->
      <?php include '../shared/sidebar.php'; ?>
      
      <!-- TOP Nav Bar -->
      <div class="iq-top-navbar">
         <div class="iq-navbar-custom">
            <nav class="navbar navbar-expand-lg navbar-light p-0">
               <div class="iq-menu-bt d-flex align-items-center">
                  <div class="wrapper-menu">
                     <div class="main-circle"><i class="las la-bars"></i></div>
                  </div>
                  <div class="iq-navbar-logo d-flex justify-content-between">
                     <a href="../index.php" class="header-logo">
                        <img src="../assets/images/logo.png" class="img-fluid rounded-normal" alt="">
                        <div class="logo-title">
                           <span class="text-primary text-uppercase">Streamtopia</span>
                        </div>
                     </a>
                  </div>
               </div>
               <div class="navbar-breadcrumb">
                  <h4 class="mb-0 text-dark">Edit User</h4>
               </div>
            </nav>
         </div>
      </div>
      
      <!-- Page Content -->
      <div id="content-page" class="content-page">
         <div class="container-fluid">
            <div class="row">
               <div class="col-sm-12">
                  <div class="iq-card">
                     <div class="iq-card-header d-flex justify-content-between">
                        <div class="iq-header-title">
                           <h4 class="card-title">Edit User: <?php echo htmlspecialchars($user['Name']); ?></h4>
                        </div>
                     </div>
                     <div class="iq-card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                           <div class="form-group">
                              <label for="name">Username *</label>
                              <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($user['Name']); ?>" required>
                           </div>
                           
                           <div class="form-group">
                              <label for="email">Email *</label>
                              <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['Email']); ?>" required>
                           </div>
                           
                           <div class="form-group">
                              <label for="age">Age</label>
                              <input type="number" class="form-control" id="age" name="age" value="<?php echo $user['age']; ?>">
                           </div>
                           
                           <div class="form-group">
                              <label for="role">Role *</label>
                              <select class="form-control" id="role" name="role" required>
                                 <option value="user" <?php echo ($user['role'] == 'user') ? 'selected' : ''; ?>>User</option>
                                 <option value="admin" <?php echo ($user['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                              </select>
                           </div>
                           
                           <div class="form-group">
                              <button type="submit" class="btn btn-primary">Update User</button>
                              <a href="user_list.php" class="btn btn-secondary">Cancel</a>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>

   <!-- Scripts -->
   <script src="../assets/js/jquery.min.js"></script>
   <script src="../assets/js/popper.min.js"></script>
   <script src="../assets/js/bootstrap.min.js"></script>
   <script src="../assets/js/custom.js"></script>
</body>
</html>




