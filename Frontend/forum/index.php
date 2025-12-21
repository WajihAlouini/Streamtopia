<!DOCTYPE html>
<html lang="en">
<?php
session_start(); 
require '../config/forum_db_connection.php';
include_once '../core/CategoryController.php';
// Fetch Categories for Navbar
$categoryC = new categoryC();
$prod = $categoryC->affichercategory();

try {
    $stmt = $pdo->query("SELECT * FROM forum ORDER BY id DESC");
    $list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
<head>
    <meta charset="utf-8">
    <meta name="keywords" content="Streamtopia, Forum, Discussions" />
    <meta name="description" content="Streamtopia - Join our community discussions about movies, books, and technology." />
    <meta name="author" content="Streamtopia Team" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Streamtopia - Community Forum</title>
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
        
        .new-post-btn {
            background: #e50914;
            color: #fff;
            border: none;
            padding: 12px 25px;
            border-radius: 4px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        .new-post-btn:hover {
            background: #b00710;
            transform: translateY(-2px);
            color: #fff;
        }
        
        .new-post-btn i {
            margin-right: 8px;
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
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 40px;
            border-bottom: 1px solid #333;
            padding-bottom: 20px;
        }

        .form-container {
            background: #1a1a1a;
            border: 1px solid #333;
            padding: 30px;
            border-radius: 8px;
            display: none;
        }

        .gen-link {
            color: #e50914;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .gen-link:hover {
            color: #ff1a24;
            text-decoration: underline;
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
    </header>
    <!--========== Header ==============-->

    <!-- breadcrumb -->
    <div class="gen-breadcrumb" style="background-image: url('../assets/images/background/asset-25.jpeg');">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <nav aria-label="breadcrumb">
                        <div class="gen-breadcrumb-title">
                            <h1>Forum Discussions</h1>
                        </div>
                        <div class="gen-breadcrumb-container">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="../index.php"><i class="fas fa-home mr-2"></i>Home</a></li>
                                <li class="breadcrumb-item active">Forum</li>
                            </ol>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->

    <!-- Forum Section -->
    <section class="gen-section-padding-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Add New Post Form -->
                    <!-- Add New Post Form -->
                    <div class="section-header">
                        <div>
                            <h2 class="mb-0">Active Discussions</h2>
                            <p class="text-muted mt-2">Join the conversation with thousands of members.</p>
                        </div>
                        <?php if(isset($_SESSION['username'])): ?>
                            <button onclick="togglePostForm()" class="new-post-btn">
                                <i class="fa fa-plus"></i> New Discussion
                            </button>
                        <?php endif; ?>
                    </div>

                    <!-- Add New Post Form -->
                    <div id="postFormContainer" class="form-container mb-5">
                       <h3 class="mb-4">Start a New Discussion</h3>
                       <form action="add_post.php" method="POST">
                           <div class="row">
                               <div class="col-md-12 mb-3">
                                   <input type="text" name="title" class="form-control" placeholder="Discussion Topic" required style="background: #252525; border: 1px solid #444; color: #fff; padding: 12px;">
                               </div>
                               <div class="col-12 mb-3">
                                   <textarea name="descrep" class="form-control" rows="4" placeholder="What's on your mind?" required style="background: #252525; border: 1px solid #444; color: #fff; padding: 12px;"></textarea>
                               </div>
                               <div class="col-12 d-flex justify-content-end">
                                    <button type="button" onclick="togglePostForm()" class="gen-button mr-2" style="background: #444;">Cancel</button>
                                    <button type="submit" class="gen-button">Post Discussion</button>
                               </div>
                           </div>
                       </form>
                    </div>

                    <?php if(!isset($_SESSION['username'])): ?>
                        <div class="alert alert-dark mb-5" role="alert" style="background: #1a1a1a; border-left: 4px solid #e50914;">
                            <i class="fas fa-info-circle mr-2 text-primary"></i> You must be <a href="../auth/login.html" class="alert-link" style="color: #e50914;">logged in</a> to start a new discussion.
                        </div>
                    <?php endif; ?>

                    <!-- Search Bar -->
                    <div class="gen-search-form mb-5">
                        <form action="search.php" method="GET" class="d-flex">
                            <input type="text" name="search" class="form-control" placeholder="Search discussions by keyword..." style="max-width: 500px;">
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
                                    <i class="fas fa-comments fa-3x mb-3" style="color: #333;"></i>
                                    <p class="text-muted">No discussions found. Be the first to start one!</p>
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
                                                <span class="ml-3"><i class="far fa-clock"></i> Just now</span>
                                            </div>
                                            <p class="forum-topic-desc">
                                                <?php echo htmlspecialchars($row['descrep']); ?>
                                            </p>
                                        </div>
                                        <div class="forum-card-footer">
                                            <span class="user-tag">Community</span>
                                            <div class="d-flex align-items-center">
                                                <?php if (isset($_SESSION['username']) && $_SESSION['username'] == $row['username']): ?>
                                                    <form action="delete_post.php" method="POST" class="mr-2">
                                                        <input type="hidden" name="title" value="<?php echo htmlspecialchars($row['title']); ?>">
                                                        <button type="submit" class="btn btn-link p-0 text-muted" onclick="return confirm('Delete this discussion?');" title="Delete">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                <a href="view_post.php?title=<?php echo urlencode($row['title']); ?>" class="gen-button small">
                                                    <div class="gen-button-block">
                                                        <span class="gen-button-text">Join Case <i class="fas fa-arrow-right ml-1" style="font-size: 0.7rem;"></i></span>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    
                    <script>
                        function togglePostForm() {
                            const form = document.getElementById('postFormContainer');
                            if (form.style.display === 'block') {
                                form.style.display = 'none';
                            } else {
                                form.style.display = 'block';
                                form.scrollIntoView({ behavior: 'smooth' });
                            }
                        }
                    </script>
                </div>
            </div>
        </div>
    </section>
    <!-- Forum Section End -->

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
                                        <p>The ultimate entertainment platform for Movies, Books, and IPTV.
                                        </p>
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
                                        <li class="menu-item">
                                            <a href="../index.php" aria-current="page">Home</a>
                                        </li>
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
                            <span class="gen-copyright"><a target="_blank" href="#"> Copyright <?php echo date('Y'); ?> Streamtopia All Rights
                                    Reserved.</a></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- footer End -->

    <!-- Back-to-Top start -->
    <div id="back-to-top">
        <a class="top" id="top" href="#top"> <i class="ion-ios-arrow-up"></i> </a>
    </div>
    <!-- Back-to-Top end -->

    <!-- js-min -->
    <script src="../assets/js/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/asyncloader.min.js"></script>
    <!-- JS bootstrap -->
    <script src="../assets/js/bootstrap.min.js"></script>
    <!-- owl-carousel -->
    <script src="../assets/js/owl.carousel.min.js"></script>
    <!-- counter-js -->
    <script src="../assets/js/jquery.waypoints.min.js"></script>
    <script src="../assets/js/jquery.counterup.min.js"></script>
    <!-- popper-js -->
    <script src="../assets/js/popper.min.js"></script>
    <script src="../assets/js/swiper-bundle.min.js"></script>
    <!-- Iscotop -->
    <script src="../assets/js/isotope.pkgd.min.js"></script>
    <script src="../assets/js/jquery.magnific-popup.min.js"></script>
    <script src="../assets/js/slick.min.js"></script>
    <script src="../assets/js/streamlab-core.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>

