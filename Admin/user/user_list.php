<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {


    session_start();


}
// Security check: only admins should access this. 
// For now, we'll assume any logged in user can see it if they found the admin panel, 
// but eventually we should check for a 'role' column.

try {
    include_once __DIR__ . "/../../Frontend/core/config.php";
    $db = Database::getConnexion();

    // Handle deletion if requested via POST (moved from usersup.php)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprim'])) {
        $id = $_POST['supprim'];
        try {
            $stmt = $db->prepare("DELETE FROM accounts WHERE User_id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $message = "User deleted successfully.";
        } catch (Exception $e) {
            $error = "Error deleting user: " . $e->getMessage();
        }
    }

    // Fetch users with their subscription info
    $order = "ASC";
    if (isset($_POST['desc'])) $order = "DESC";

    $sql = "SELECT accounts.*, abonnement.id_abon, abonnement.vod, abonnement.iptv, abonnement.audio_books 
            FROM accounts 
            LEFT JOIN abonnement ON accounts.User_id = abonnement.User_id 
            ORDER BY accounts.User_id $order";

    $users = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    die("<h1>Error</h1><p>" . $e->getMessage() . "</p><p>File: " . $e->getFile() . " Line: " . $e->getLine() . "</p>");
}
?>

<!doctype html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
   <title>Streamtopia - User Management</title>
   <link rel="shortcut icon" href="../assets/images/favicon.ico" />
   <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
   <link rel="stylesheet" href="../assets/css/dataTables.bootstrap4.min.css">
   <link rel="stylesheet" href="../assets/css/typography.css">
   <link rel="stylesheet" href="../assets/css/style.css">
   <link rel="stylesheet" href="../assets/css/responsive.css">
   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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
                  <h4 class="mb-0 text-dark">User Management</h4>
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
                           <h4 class="card-title">User Lists</h4>
                        </div>
                        <div class="iq-card-header-toolbar d-flex align-items-center">
                            <form action="" method="POST" class="d-flex">
                                <button type="submit" name="asc" class="btn btn-sm btn-primary mr-2"><i class="fas fa-sort-numeric-down"></i> Asc</button>
                                <button type="submit" name="desc" class="btn btn-sm btn-primary"><i class="fas fa-sort-numeric-up"></i> Desc</button>
                            </form>
                        </div>
                     </div>
                     <div class="iq-card-body">
                        <?php if (isset($message)): ?>
                            <div class="alert alert-success"><?php echo $message; ?></div>
                        <?php endif; ?>
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered mt-4" style="width:100%">
                              <thead>
                                 <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Age</th>
                                    <th>Role</th>
                                    <th>Abonnement ID</th>
                                    <th>VOD</th>
                                    <th>IPTV</th>
                                    <th>Audio Books</th>
                                    <th>Actions</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php foreach ($users as $user): ?>
                                 <tr>
                                    <td><?php echo $user['User_id']; ?></td>
                                    <td><?php echo $user['Name']; ?></td>
                                    <td><?php echo $user['Email']; ?></td>
                                    <td><?php echo $user['age']; ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo ($user['role'] == 'admin') ? 'primary' : 'info'; ?>">
                                            <?php echo ucfirst($user['role'] ?? 'user'); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $user['id_abon'] ?? 'N/A'; ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo ($user['vod'] == 1) ? 'success' : 'secondary'; ?>">
                                            <?php echo ($user['vod'] == 1) ? 'Yes' : 'No'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?php echo ($user['iptv'] == 1) ? 'success' : 'secondary'; ?>">
                                            <?php echo ($user['iptv'] == 1) ? 'Yes' : 'No'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?php echo ($user['audio_books'] == 1) ? 'success' : 'secondary'; ?>">
                                            <?php echo ($user['audio_books'] == 1) ? 'Yes' : 'No'; ?>
                                        </span>
                                    </td>
                                    <td>
                                       <div class="d-flex align-items-center">
                                          <form action="" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                             <input type="hidden" name="supprim" value="<?php echo $user['User_id']; ?>">
                                             <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="ri-delete-bin-line"></i> Delete
                                             </button>
                                          </form>
                                          <a href="edit_user.php?id=<?php echo $user['User_id']; ?>" class="btn btn-sm btn-primary ml-2">
                                             <i class="ri-pencil-line"></i> Edit
                                          </a>
                                       </div>
                                    </td>
                                 </tr>
                                 <?php endforeach; ?>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>

   <!-- Footer -->
   <footer class="iq-footer">
      <div class="container-fluid">
         <div class="row">
            <div class="col-lg-6">
               <ul class="list-inline mb-0">
                  <li class="list-inline-item"><a href="../general_pages/privacy_policy.html">Privacy Policy</a></li>
                  <li class="list-inline-item"><a href="../general_pages/terms_of_service.html">Terms of Use</a></li>
               </ul>
            </div>
            <div class="col-lg-6 text-right">
               Copyright 2020 <a href="#">Streamtopia</a> All Rights Reserved.
            </div>
         </div>
      </div>
   </footer>

   <!-- Scripts -->
   <script src="../assets/js/jquery.min.js"></script>
   <script src="../assets/js/popper.min.js"></script>
   <script src="../assets/js/bootstrap.min.js"></script>
   <script src="../assets/js/jquery.dataTables.min.js"></script>
   <script src="../assets/js/dataTables.bootstrap4.min.js"></script>
   <script src="../assets/js/custom.js"></script>
</body>
</html>
