<?php
session_start();
include_once("../config/iptv_config.php");
include_once '../core/CategoryController.php';
include_once '../core/IPTVChannelController.php';

$categoryC = new categoryC();
$allCategories = $categoryC->affichercategory();
$channelC = new channelC();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="keywords" content="Streamtopia, Streaming, IPTV" />
    <meta name="description" content="Streamtopia - Watch your favorite IPTV channels in high quality." />
    <meta name="author" content="Streamtopia Team" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Streamtopia - IPTV</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="../assets/images/favicon.png">
    <!-- CSS bootstrap-->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <!--  Style -->
    <link rel="stylesheet" href="../assets/css/style.css" />
    <!--  Star Rating -->
    <link rel="stylesheet" href="../assets/css/star-rating.css" />
    <!--  Responsive -->
    <link rel="stylesheet" href="../assets/css/responsive.css" />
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
                                        <li class="menu-item active">
                                            <a href="index.php">IPTV</a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="../forum/index.php">Forum</a>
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
                            <h1>
                                IPTV Channels
                            </h1>
                        </div>
                        <div class="gen-breadcrumb-container">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="../index.php"><i
                                            class="fas fa-home mr-2"></i>Home</a></li>
                                <li class="breadcrumb-item active">IPTV</li>
                            </ol>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->

    <!-- Section-1 Start -->
    <section class="gen-section-padding-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="gen-style-1">

                        <?php foreach($allCategories as $cat): ?>
                            <?php 
                                $catId = $cat['id_category'];
                                $catName = $cat['nom_category'];
                                $channels = $channelC->afficheriptv_channelparcategory($catId);
                                
                                // Convert PDOStatement to array if needed, or check if it's empty
                                // $channels is likely a PDOStatement from previous code analysis
                                $channelsArray = $channels->fetchAll();
                                
                                if (!empty($channelsArray)):
                            ?>
                            <div class="row">
                                <div class="col-lg-12">
                                    <h4 class="gen-heading-title" style="margin-top: 30px; margin-bottom: 20px; border-left: 4px solid #e50914; padding-left: 15px;"><?php echo htmlspecialchars($catName); ?></h4>
                                </div>
                            </div>
                            
                            <div class="row">
                                <?php foreach($channelsArray as $pro): ?>
                                    <div class="col-xl-3 col-lg-4 col-md-6">
                                        <div class="gen-carousel-movies-style-1 movie-grid style-1">
                                            <div class="gen-movie-contain">
                                                <div class="gen-movie-img">
                                                    <?php 
                                                    // Fix image path and sanitize
                                                    $imagePath = '../../Admin/uploads/' . htmlspecialchars($pro['image']);
                                                    echo "<img src='" . $imagePath . "' alt='streamlab-image'>"; 
                                                    ?>
                                                    <div class="gen-movie-add">
                                                        <div class="wpulike wpulike-heart">
                                                            <div class="wp_ulike_general_class wp_ulike_is_not_liked">
                                                                <button type="button" class="wp_ulike_btn wp_ulike_put_image"></button>
                                                            </div>
                                                        </div>
                                                        <ul class="menu bottomRight">
                                                            <li class="share top">
                                                                <i class="fa fa-share-alt"></i>
                                                                <ul class="submenu">
                                                                    <li><a href="#" class="facebook"><i class="fab fa-facebook-f"></i></a></li>
                                                                    <li><a href="#" class="facebook"><i class="fab fa-instagram"></i></a></li>
                                                                    <li><a href="#" class="facebook"><i class="fab fa-twitter"></i></a></li>
                                                                </ul>
                                                            </li>
                                                        </ul>
                                                        <div class="movie-actions--link_add-to-playlist dropdown">
                                                            <a class="dropdown-toggle" href="#" data-toggle="dropdown"><i class="fa fa-plus"></i></a>
                                                            <div class="dropdown-menu mCustomScrollbar">
                                                                <div class="mCustomScrollBox">
                                                                    <div class="mCSB_container">
                                                                        <a class="login-link" href="<?php echo htmlspecialchars($pro['url']); ?>">Sign in to add this movie to a playlist.</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="gen-info-contain">
                                                    <div class="gen-movie-info">
                                                        <h3><a href="<?php echo htmlspecialchars($pro['url']); ?>"><?php echo htmlspecialchars($pro['nom_channel']); ?></a></h3>
                                                    </div>
                                                    <div class="gen-movie-meta-holder">
                                                        <ul>
                                                            <!-- Display Current Rating -->
                                                            <li>
                                                                <?php
                                                                    $currentRatingSum = (int)$pro['raiting'];
                                                                    $voteCount = (int)$pro['vote_count']; // Assumes database update
                                                                    $averageRating = ($voteCount > 0) ? round($currentRatingSum / $voteCount, 1) : 0;
                                                                ?>
                                                                <span>Rating: <?php echo $averageRating; ?>/5 (<?php echo $voteCount; ?> votes)</span>
                                                                <span style="color: #ffc107;">
                                                                    <?php
                                                                    for ($i = 1; $i <= 5; $i++) {
                                                                        if ($i <= round($averageRating)) {
                                                                            echo '&#9733;'; // Full star
                                                                        } else {
                                                                            echo '&#9734;'; // Empty star
                                                                        }
                                                                    }
                                                                    ?>
                                                                </span>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <form action="rate_channel.php" method="POST">
                                                        <div>
                                                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($pro['id_channel']); ?>">
                                                            <!-- Simple star rating input - Values fixed -->
                                                            <div class="star-rating">
                                                                <?php for($i=5; $i>=1; $i--): ?>
                                                                    <input type="radio" id="star-<?php echo $i; ?>-<?php echo $pro['id_channel']; ?>" name="rating" value="<?php echo $i; ?>">
                                                                    <label for="star-<?php echo $i; ?>-<?php echo $pro['id_channel']; ?>">&#9733;</label>
                                                                <?php endfor; ?>
                                                            </div>
                                                        </div>
                                                        <button type="submit" class="btn btn-link">Rate</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        <?php endforeach; ?>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Section-1 End -->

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
                                        <li class="menu-item"><a href="index.php">IPTV</a></li>
                                        <li class="menu-item"><a href="../forum/index.php">Forum</a></li>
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




