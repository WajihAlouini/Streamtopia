<?php
include_once '../config/iptv_config.php'; // Adjusted config path
include_once '../core/IPTVChannelController.php'; // Adjusted core path

$categoryC=new  channelC();
$prod=$categoryC->recherche($_GET['id']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="keywords" content="Hostingo HTML5 Template" />
    <meta name="description" content="Hostingo Html5 template" />
    <meta name="author" content="Hostingo" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Streamlab - IPTV Category</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="../assets/images/favicon.png">
    <!-- CSS bootstrap-->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <!--  Style -->
    <link rel="stylesheet" href="../assets/css/style.css" />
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
                                            <a href="channels.php?id=9">IPTV</a>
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
                            <!-- Search removed or needs adjustment -->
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
                            <h1>
                                Category Channels
                            </h1>
                        </div>
                        <div class="gen-breadcrumb-container">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="../index.php"><i
                                            class="fas fa-home mr-2"></i>Home</a></li>
                                <li class="breadcrumb-item"><a href="channels.php">IPTV</a></li>
                                <li class="breadcrumb-item active">Category</li>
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
                        <div class="row">
                            <?php foreach($prod as $pro){ ?>
                            <div class="col-xl-3 col-lg-4 col-md-6">
                                <div class="gen-carousel-movies-style-1 movie-grid style-1">
                                    <div class="gen-movie-contain">
                                        <div class="gen-movie-img">
                                            <?php 
                                            // Image path adjustment
                                            $img_path = "../../Admin/uploads/".$pro['image'];
                                            echo "<img src='".$img_path."' alt='streamlab-image'>"; 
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
                                                                <a class="login-link" href="<?php echo $pro['url'] ?>">Sign in to add this movie to a playlist.</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="gen-info-contain">
                                            <div class="gen-movie-info">
                                                <h3><a href="<?php echo $pro['url'] ?>"><?php echo $pro['nom_channel'] ?></a></h3>
                                            </div>
                                            <div class="gen-movie-meta-holder">
                                                <ul>
                                                    <li><a href="<?php echo $pro['url'] ?>"> </a><?php echo $pro['url'] ?></li>
                                                </ul>
                                            </div>
                                            <form action="rate_channel.php" method="POST">
                                                <div>
                                                    <input type="hidden"  name="id" value="<?php echo $pro['id_channel'] ?>">
                                                    <input type="radio" id="star-5-<?php echo $pro['id_channel'] ?>" name="rating" value="1">
                                                    <label for="star-5-<?php echo $pro['id_channel'] ?>">&#9733;</label>
                                                    <input type="radio" id="star-4-<?php echo $pro['id_channel'] ?>" name="rating" value="2">
                                                    <label for="star-4-<?php echo $pro['id_channel'] ?>">&#9733;</label>
                                                    <input type="radio" id="star-3-<?php echo $pro['id_channel'] ?>" name="rating" value="3">
                                                    <label for="star-3-<?php echo $pro['id_channel'] ?>">&#9733;</label>
                                                    <input type="radio" id="star-2-<?php echo $pro['id_channel'] ?>" name="rating" value="4">
                                                    <label for="star-2-<?php echo $pro['id_channel'] ?>">&#9733;</label>
                                                    <input type="radio" id="star-1-<?php echo $pro['id_channel'] ?>" name="rating" value="5">
                                                    <label for="star-1-<?php echo $pro['id_channel'] ?>">&#9733;</label>
                                                </div> 
                                                <button type="submit" class="btn btn-link">Rating</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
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
                                        <li class="menu-item"><a href="channels.php">IPTV</a></li>
                                        <li class="menu-item"><a href="../forum/index.php">Forum</a></li>
                                        <li class="menu-item"><a href="../contact/index.php">Reclamation</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="widget">
                                <h4 class="footer-title">Company</h4>
                                <div class="menu-about-container">
                                    <ul class="menu">
                                        <li class="menu-item"><a href="../contact/index.php">Company</a></li>
                                        <li class="menu-item"><a href="../contact/index.php">Privacy Policy</a></li>
                                        <li class="menu-item"><a href="../contact/index.php">Terms Of Use</a></li>
                                        <li class="menu-item"><a href="../contact/index.php">Help Center</a></li>
                                        <li class="menu-item"><a href="../contact/index.php">Contact us</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3  col-md-6">
                            <div class="widget">
                                <h4 class="footer-title">Download App</h4>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <p>Get the app for the best experience.
                                        </p>
                                        <a href="#">
                                            <img src="../assets/images/asset-35.png" class="gen-playstore-logo" alt="playstore">
                                        </a>
                                        <a href="#">
                                            <img src="../assets/images/asset-36.png" class="gen-appstore-logo" alt="appstore">
                                        </a>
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
                            <span class="gen-copyright"><a target="_blank" href="#"> Copyright 2021 streamlab All Rights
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



