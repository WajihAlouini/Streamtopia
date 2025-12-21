<!DOCTYPE html>
<html lang="en">
<?php
session_start(); 
require '../config/forum_db_connection.php';
include_once '../core/CategoryController.php';

// Fetch Categories for Navbar
$categoryC = new categoryC();
$prod = $categoryC->affichercategory();

$search = isset($_GET['search']) ? $_GET['search'] : '';

try {
    if (!empty($search)) {
        $stmt = $pdo->prepare("SELECT * FROM forum WHERE title LIKE :search OR descrep LIKE :search ORDER BY id DESC");
        $stmt->execute(['search' => "%$search%"]);
        $list = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        header('Location: index.php');
        exit;
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<head>
    <meta charset="utf-8">
    <meta name="keywords" content="Streamtopia, Forum, Search" />
    <meta name="description" content="Streamtopia - Search results for '<?php echo htmlspecialchars($search); ?>' in our forum." />
    <meta name="author" content="Streamtopia Team" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Search Results: <?php echo htmlspecialchars($search); ?> - Streamtopia Forum</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="../assets/images/favicon.png">
    <!-- CSS bootstrap-->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <!--  Style -->
    <link rel="stylesheet" href="../assets/css/style.css" />
    <!--  Responsive -->
    <link rel="stylesheet" href="../assets/css/responsive.css" />
    <style>
        /* Modern Forum Card Styles */
        .forum-card {
            background: linear-gradient(135deg, #1a1a1a 0%, #252525 100%);
            border: 1px solid #333;
            border-left: 4px solid #e50914;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 25px;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .forum-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.5), 0 0 15px rgba(229, 9, 20, 0.2);
            border-color: #444;
            border-left-color: #ff1a24;
        }
        
        .forum-topic-title {
            color: #fff;
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 12px;
            display: block;
        }
        
        .forum-topic-meta {
            font-size: 0.85rem;
            color: #888;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        
        .forum-topic-meta i {
            margin-right: 6px;
            color: #e50914;
        }
        
        .forum-topic-desc {
            color: #b0b0b0;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .forum-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #333;
        }
        
        .user-tag {
            background: rgba(229, 9, 20, 0.1);
            color: #e50914;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            border: 1px solid rgba(229, 9, 20, 0.2);
        }
        
        .gen-search-form input[type="text"] {
            background-color: #1a1a1a;
            border: 1px solid #333;
            color: #fff;
            padding: 12px 20px;
            border-radius: 4px 0 0 4px;
            height: 50px;
        }
        
        .gen-search-form .gen-button {
            height: 50px;
            border-radius: 0 4px 4px 0;
            padding: 0 25px;
        }
    </style>
</head>

<body>
    <!--=========== Loader =============-->
    <div id="gen-loading">
        <div id="gen-loading-center">
            <img src="../assets/images/logo-1.png" alt="loading">
        </div>
    </div>
    <!--=========== Loader =============-->

    <!--========== Header ==============-->
    <header id="gen-header" class="gen-header-style-1 gen-has-sticky">
        <div class="gen-bottom-header">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-expand-lg navbar-light">
                            <a class="navbar-brand" href="../index.php">
                                <img class="img-fluid logo" src="../assets/images/logo-1.png" alt="streamlab-image">
                            </a>
                            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                <div id="gen-menu-contain" class="gen-menu-contain">
                                    <ul id="gen-main-menu" class="navbar-nav ml-auto">
                                        <li class="menu-item">
                                            <a href="../index.php">Home</a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="../movies/index.php">Movies</a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="../books/index.php">Books</a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="../iptv/index.php">IPTV</a>
                                        </li>
                                        <li class="menu-item active">
                                            <a href="index.php">Forum</a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="../contact/index.php">Reclamation</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="gen-header-info-box">
                                <?php if(isset($_SESSION['username'])): ?>
                                <div class="gen-account-holder">
                                    <a href="javascript:void(0)" id="gen-user-btn"><i class="fas fa-user-circle"></i><span>Account</span></a>
                                    <div class="gen-account-menu">
                                        <ul class="gen-account-menu">
                                            <li>
                                                <a href="../auth/profile.php"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['username']; ?></a>
                                            </li>
                                            <li>
                                                <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <?php else: ?>
                                <a href="../auth/login.html" class="gen-button" id="gen-login-btn">
                                    <i class="fas fa-sign-in-alt"></i>
                                    <span>Login</span>
                                </a>
                                <?php endif; ?>
                                <button class="navbar-toggler" type="button" data-toggle="collapse"
                                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                    aria-expanded="false" aria-label="Toggle navigation">
                                    <i class="fas fa-bars"></i>
                                </button>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!--========== Header ==============-->

    <!-- breadcrumb -->
    <div class="gen-breadcrumb" style="background-image: url('../assets/images/background/asset-25.jpeg');">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <nav aria-label="breadcrumb">
                        <div class="gen-breadcrumb-title">
                            <h1>Search Results</h1>
                        </div>
                        <div class="gen-breadcrumb-container">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="../index.php"><i class="fas fa-home mr-2"></i>Home</a></li>
                                <li class="breadcrumb-item"><a href="index.php">Forum</a></li>
                                <li class="breadcrumb-item active">Search</li>
                            </ol>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="gen-section-padding-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mb-5">
                        <h2>Showing results for: <span style="color: #e50914;">"<?php echo htmlspecialchars($search); ?>"</span></h2>
                        <p class="text-muted"><?php echo count($list); ?> discussions found matching your search.</p>
                    </div>

                    <!-- Search Bar -->
                    <div class="gen-search-form mb-5">
                        <form action="search.php" method="GET" class="d-flex">
                            <input type="text" name="search" class="form-control" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search discussions...">
                            <button type="submit" class="gen-button">
                                <div class="gen-button-block">
                                    <span class="gen-button-text"><i class="fa fa-search"></i></span>
                                </div>
                            </button>
                        </form>
                    </div>

                    <!-- Forum Cards Grid -->
                    <div class="row">
                        <?php if (empty($list)): ?>
                            <div class="col-12">
                                <div class="text-center py-5" style="background: #1a1a1a; border-radius: 8px; border: 1px dashed #444;">
                                    <i class="fas fa-search fa-3x mb-3" style="color: #333;"></i>
                                    <p class="text-muted">No matches found for your search query.</p>
                                    <a href="index.php" class="gen-link">Back to Forum Index</a>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($list as $row): ?>
                                <div class="col-xl-4 col-lg-6">
                                    <div class="forum-card">
                                        <div>
                                            <a href="view_post.php?title=<?php echo urlencode($row['title']); ?>" class="forum-topic-title">
                                                <?php echo htmlspecialchars($row['title']); ?>
                                            </a>
                                            <div class="forum-topic-meta">
                                                <span><i class="far fa-user"></i> <?php echo htmlspecialchars($row['username']); ?></span>
                                            </div>
                                            <p class="forum-topic-desc">
                                                <?php echo htmlspecialchars($row['descrep']); ?>
                                            </p>
                                        </div>
                                        <div class="forum-card-footer">
                                            <span class="user-tag">Result</span>
                                            <a href="view_post.php?title=<?php echo urlencode($row['title']); ?>" class="gen-button small">
                                                <div class="gen-button-block">
                                                    <span class="gen-button-text">View Topic <i class="fas fa-arrow-right ml-1" style="font-size: 0.7rem;"></i></span>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- footer start -->
    <footer id="gen-footer">
        <div class="gen-footer-style-1">
            <div class="gen-footer-top">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-3 col-md-6">
                            <div class="widget">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <img src="../assets/images/logo-1.png" class="gen-footer-logo" alt="gen-footer-logo">
                                        <p>The ultimate entertainment platform for Movies, Books, and IPTV.</p>
                                        <ul class="social-link">
                                            <li><a href="#" class="facebook"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="#" class="facebook"><i class="fab fa-instagram"></i></a></li>
                                            <li><a href="#" class="facebook"><i class="fab fa-skype"></i></a></li>
                                            <li><a href="#" class="facebook"><i class="fab fa-twitter"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="widget">
                                <h4 class="footer-title">Explore</h4>
                                <div class="menu-explore-container">
                                    <ul class="menu">
                                        <li class="menu-item"><a href="../index.php">Home</a></li>
                                        <li class="menu-item"><a href="../movies/index.php">Movies</a></li>
                                        <li class="menu-item"><a href="../books/index.php">Books</a></li>
                                        <li class="menu-item"><a href="../iptv/channels.php?id=9">IPTV</a></li>
                                        <li class="menu-item"><a href="index.php">Forum</a></li>
                                        <li class="menu-item"><a href="../contact/index.php">Reclamation</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="widget">
                                <h4 class="footer-title">Support</h4>
                                <div class="menu-about-container">
                                    <ul class="menu">
                                        <li class="menu-item"><a href="../contact/index.php">Help Center</a></li>
                                        <li class="menu-item"><a href="../contact/index.php">Privacy Policy</a></li>
                                        <li class="menu-item"><a href="../contact/index.php">Terms Of Use</a></li>
                                        <li class="menu-item"><a href="../contact/index.php">Contact Us</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="widget">
                                <h4 class="footer-title">Newsletter</h4>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <p>Stay updated with our latest releases and news.</p>
                                        <form class="mt-3">
                                            <?php if(!isset($_SESSION['username'])): ?>
                                                <input type="email" class="form-control mb-2" placeholder="Your Email" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: #fff;" required>
                                                <button type="submit" class="gen-button small" style="width: 100%;">Subscribe</button>
                                            <?php else: ?>
                                                <p class="small mb-2">Logged in as <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
                                                <button type="submit" class="gen-button small" style="width: 100%;">Quick Subscribe</button>
                                            <?php endif; ?>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="gen-copyright-footer">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 align-self-center">
                            <span class="gen-copyright">Copyright <?php echo date('Y'); ?> <a target="_blank" href="#">Streamtopia</a> All Rights Reserved.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back-to-Top start -->
    <div id="back-to-top">
        <a class="top" id="top" href="#top"> <i class="ion-ios-arrow-up"></i> </a>
    </div>

    <!-- js-min -->
    <script src="../assets/js/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/asyncloader.min.js"></script>
    <!-- JS bootstrap -->
    <script src="../assets/js/bootstrap.min.js"></script>
    <!-- popper-js -->
    <script src="../assets/js/popper.min.js"></script>
    <script src="../assets/js/streamlab-core.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>
