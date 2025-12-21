<?php
session_start();
require_once '../core/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit();
}

$message = "";
$messageType = "";
$currentTab = "profile"; // Default tab

try {
    $pdo = Database::getConnexion();
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Update Profile
        if (isset($_POST['update_profile'])) {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $currentTab = "profile";
            
            $passwd_sql = "";
            $params = ['name' => $name, 'email' => $email, 'id' => $_SESSION['user_id']];
            
            if (!empty($_POST['new_password'])) {
                if ($_POST['new_password'] === $_POST['confirm_password']) {
                    $passwd_sql = ", Password = :password";
                    $params['password'] = $_POST['new_password'];
                } else {
                    $message = "New passwords do not match!";
                    $messageType = "danger";
                }
            }

            if (empty($message)) {
                $sql = "UPDATE accounts SET Name = :name, Email = :email $passwd_sql WHERE User_id = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                
                $_SESSION['username'] = $name;
                $_SESSION['email'] = $email;
                $message = "Profile updated successfully!";
                $messageType = "success";
            }
        }
        
        // Change Plan
        if (isset($_POST['change_plan'])) {
            $newPlan = $_POST['plan_name'];
            // Since we lack a DB column, we simulate update in Session
            $_SESSION['plan'] = $newPlan;
            $message = "Subscription plan updated to " . htmlspecialchars($newPlan) . "!";
            $messageType = "success";
            $currentTab = "subscription";
        }
    }

    $stmt = $pdo->prepare("SELECT * FROM accounts WHERE User_id = :id");
    $stmt->execute(['id' => $_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $userPlan = $_SESSION['plan'] ?? 'Free Tier';

} catch (Exception $e) {
    $message = "Error: " . $e->getMessage();
    $messageType = "danger";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Streamlab - My Profile</title>
    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/css/style.css" />
    <link rel="stylesheet" href="../assets/css/responsive.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <style>
        body {
            background-color: #000;
            color: #fff;
            overflow-x: hidden;
        }
        .gen-register-page-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('../assets/images/background/asset-3.jpeg');
            background-size: cover;
            background-position: center;
            opacity: 0.3;
            z-index: -1;
        }
        
        .profile-container {
            margin-top: 100px;
            margin-bottom: 50px;
        }
        
        .profile-card {
            background: rgba(20, 20, 20, 0.95);
            border: 1px solid #333;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.8);
            overflow: hidden;
        }
        
        .profile-sidebar {
            background: rgba(30, 30, 30, 0.5);
            border-right: 1px solid #333;
            padding: 40px 20px;
            text-align: center;
            height: 100%;
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            background: #e40914;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            margin: 0 auto 20px;
            color: #fff;
        }
        
        .nav-pills .nav-link {
            color: #aaa;
            text-align: left;
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 5px;
            transition: all 0.3s;
        }
        .nav-pills .nav-link:hover {
            background: rgba(255,255,255,0.05);
            color: #fff;
        }
        .nav-pills .nav-link.active {
            background: #e40914;
            color: #fff;
        }
        .nav-pills .nav-link i {
            width: 25px;
        }
        
        .tab-content {
            padding: 40px;
        }
        
        .form-control {
            background: #111;
            border: 1px solid #333;
            color: #fff;
            height: 50px;
            padding: 10px 20px;
        }
        .form-control:focus {
            background: #000;
            border-color: #e40914;
            color: #fff;
            box-shadow: none;
        }
        
        .btn-update {
            background: #e40914;
            color: #fff;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
        }
        .btn-update:hover {
            background: #ff0a1b;
            color: #fff;
        }
        
        .plan-card {
            border: 1px solid #333;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            background: rgba(0,0,0,0.3);
            transition: transform 0.3s;
            margin-bottom: 20px;
        }
        .plan-card:hover {
            transform: translateY(-5px);
            border-color: #e40914;
        }
        .plan-card.active-plan {
            border-color: #e40914;
            background: rgba(228, 9, 20, 0.1);
        }
        .plan-price { font-size: 2rem; font-weight: bold; color: #e40914; }
        .plan-name { font-size: 1.5rem; margin-bottom: 15px; }
        
        /* Header mimic */
        .simple-header {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            padding: 20px 50px;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .back-btn {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
        }
        .back-btn:hover { color: #e40914; }
        
        .alert { background: rgba(0,0,0,0.8); border: 1px solid #444; color: #fff; }
        .alert-success { border-left: 4px solid #28a745; }
        .alert-danger { border-left: 4px solid #dc3545; }
    </style>
</head>
<body>
    <div class="gen-register-page-background"></div>

    <div class="simple-header">
        <a href="../index.php">
            <img class="img-fluid logo" src="../assets/images/logo-1.png" alt="streamlab" style="max-height: 50px;">
        </a>
        <a href="../index.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Home</a>
    </div>

    <div class="container profile-container">
        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <?php if($message): ?>
                    <div class="alert alert-<?php echo $messageType; ?> mb-4"><?php echo $message; ?></div>
                <?php endif; ?>
                
                <div class="profile-card d-flex flex-wrap">
                    <div class="col-md-4 p-0">
                        <div class="profile-sidebar">
                            <div class="profile-avatar">
                                <?php echo strtoupper(substr($user['Name'], 0, 1)); ?>
                            </div>
                            <h4 class="mb-1"><?php echo htmlspecialchars($user['Name']); ?></h4>
                            <p class="text-white-50 mb-4"><?php echo htmlspecialchars($user['Email']); ?></p>
                            
                            <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                <a class="nav-link <?php echo ($currentTab == 'profile') ? 'active' : ''; ?>" id="v-pills-profile-tab" data-toggle="pill" href="#v-pills-profile" role="tab">
                                    <i class="fas fa-user-edit mr-2"></i> Edit Profile
                                </a>
                                <a class="nav-link <?php echo ($currentTab == 'subscription') ? 'active' : ''; ?>" id="v-pills-sub-tab" data-toggle="pill" href="#v-pills-sub" role="tab">
                                    <i class="fas fa-crown mr-2"></i> Subscription
                                </a>
                                <a class="nav-link mt-4" href="logout.php">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-8 p-0">
                        <div class="tab-content" id="v-pills-tabContent">
                            <!-- Edit Profile Tab -->
                            <div class="tab-pane fade <?php echo ($currentTab == 'profile') ? 'show active' : ''; ?>" id="v-pills-profile" role="tabpanel">
                                <h3 class="mb-4">Personal Information</h3>
                                <form method="POST">
                                    <div class="form-group">
                                        <label>Username</label>
                                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['Name']); ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Email Address</label>
                                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['Email']); ?>" required>
                                    </div>
                                    
                                    <h4 class="mt-5 mb-3">Change Password</h4>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>New Password</label>
                                                <input type="password" name="new_password" class="form-control" placeholder="••••••">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Confirm Password</label>
                                                <input type="password" name="confirm_password" class="form-control" placeholder="••••••">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="text-right mt-4">
                                        <button type="submit" name="update_profile" class="btn btn-update">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Subscription Tab -->
                            <div class="tab-pane fade <?php echo ($currentTab == 'subscription') ? 'show active' : ''; ?>" id="v-pills-sub" role="tabpanel">
                                <h3 class="mb-4">My Subscription</h3>
                                <div class="mb-4 p-3" style="background: rgba(255,255,255,0.05); border-radius: 5px;">
                                    <span>Current Plan: </span>
                                    <span class="text-danger font-weight-bold ml-2"><?php echo htmlspecialchars($userPlan); ?></span>
                                </div>
                                
                                <div class="row">
                                    <!-- Basic Plan -->
                                    <div class="col-md-6">
                                        <form method="POST">
                                            <input type="hidden" name="plan_name" value="Basic Plan">
                                            <div class="plan-card <?php echo ($userPlan == 'Basic Plan') ? 'active-plan' : ''; ?>">
                                                <div class="plan-name">Basic Plan</div>
                                                <div class="plan-price">$29<span style="font-size:1rem;color:#fff;">/mo</span></div>
                                                <ul class="list-unstyled mt-3 text-white-50">
                                                    <li>SD Quality</li>
                                                    <li>1 Device</li>
                                                </ul>
                                                <button type="submit" name="change_plan" class="btn btn-outline-light mt-3" <?php echo ($userPlan == 'Basic Plan') ? 'disabled' : ''; ?>>
                                                    <?php echo ($userPlan == 'Basic Plan') ? 'Current' : 'Switch to Basic'; ?>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                    
                                    <!-- Premium Plan -->
                                    <div class="col-md-6">
                                        <form method="POST">
                                            <input type="hidden" name="plan_name" value="Premium Plan">
                                            <div class="plan-card <?php echo ($userPlan == 'Premium Plan') ? 'active-plan' : ''; ?>">
                                                <div class="plan-name">Premium Plan</div>
                                                <div class="plan-price">$99<span style="font-size:1rem;color:#fff;">/mo</span></div>
                                                <ul class="list-unstyled mt-3 text-white-50">
                                                    <li>4K Ultra HD</li>
                                                    <li>4 Devices</li>
                                                </ul>
                                                <button type="submit" name="change_plan" class="btn btn-update mt-3" <?php echo ($userPlan == 'Premium Plan') ? 'disabled' : ''; ?>>
                                                    <?php echo ($userPlan == 'Premium Plan') ? 'Current' : 'Upgrade to Premium'; ?>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
</body>
</html>
