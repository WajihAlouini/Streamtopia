
<!DOCTYPE html>
<html lang="en">
    <?php
    session_start (); 
    include_once '../core/CategoryController.php';
    
    $categoryC = new categoryC();
    $prod = $categoryC->affichercategory();
    ?>
<head>
    <meta charset="utf-8">
    <meta name="keywords" content="Streamtopia, Contact, Support" />
    <meta name="description" content="Streamtopia - Contact our support team for help with your account or content." />
    <meta name="author" content="Streamtopia Team" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Streamtopia - Contact & Support</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="../assets/images/favicon.png">
    <!-- CSS bootstrap-->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <!--  Style -->
    <link rel="stylesheet" href="../assets/css/style.css" />
    <!--  Responsive -->
    <link rel="stylesheet" href="../assets/css/responsive.css" />
    <link rel="stylesheet" href="../assets/css/star-rating.css" />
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
                                        <li class="menu-item">
                                            <a href="../forum/index.php">Forum</a>
                                        </li>
                                        <li class="menu-item active">
                                            <a href="index.php">Reclamation</a>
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
                                Reclamation
                            </h1>
                        </div>
                        <div class="gen-breadcrumb-container">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="../index.php"><i
                                            class="fas fa-home mr-2"></i>Home</a></li>
                                <li class="breadcrumb-item active">Reclamation</li>
                            </ol>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->



    <!-- Map Start -->
    <Section class="gen-section-padding-3 gen-top-border">
        <div class="container container-2">
            <div class="row">
                <div class="col-xl-6">
                    <h2 class="mb-5">Submit a Reclamation</h2>
                    <form action="claims.php" method="post">
                        <div class="row gt-form">
                            <?php if (!isset($_SESSION['user_id'])): ?>
                                <div class="col-md-12 mb-4">
                                    <div class="alert alert-warning">You must be logged in to submit a reclamation.</div>
                                </div>
                            <?php else: ?>
                                <div class="col-md-12 mb-4"><input type="text" name="titrerec" id="titrerec"
                                        placeholder="Title of Reclamation" required>
                                </div>
                                <div class="col-md-12 mb-4"><textarea name="description" id="description" rows="6"
                                        placeholder="Description" required></textarea><br>
                                    <input type="submit" value="Send" class="mt-4">
                                </div>
                            <?php endif; ?>
                    </form>
                </div>
                <div class="col-xl-6">
                    <div class="gen-contact-info p-5" style="border: 1px solid #333; border-radius: 10px; background: rgba(0,0,0,0.5); height: 100%;">
                        <h2 class="mb-4">Need Help?</h2>
                        <p class="mb-4">Our support team is available 24/7 to assist you with any issues or questions you may have regarding our services.</p>
                        <ul class="list-unstyled">
                            <li class="mb-3"><i class="fas fa-envelope mr-3 text-primary"></i> support@streamtopia.com</li>
                            <li class="mb-3"><i class="fas fa-phone-alt mr-3 text-primary"></i> +1 (234) 567-890</li>
                            <li class="mb-3"><i class="fas fa-map-marker-alt mr-3 text-primary"></i> Virtual Headquarters</li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-12 mt-5">
                    <div class="gen-style-1 p-5" style="border: 1px solid #333; border-radius: 10px; background: rgba(0,0,0,0.5);">
                        <h2 class="text-center mb-4">Rate Support</h2>
                        <?php if (isset($_SESSION['success_rating'])): ?>
                            <div class="alert alert-success text-center mb-4">
                                <?php echo $_SESSION['success_rating']; unset($_SESSION['success_rating']); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="rating-widget text-center">
                            <form action="rate_support.php" method="POST">
                                <div class="star-rating d-inline-flex flex-row-reverse justify-content-center">
                                    <?php for($i=5; $i>=1; $i--): ?>
                                        <input type="radio" id="star-<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>">
                                        <label for="star-<?php echo $i; ?>" style="font-size: 3rem; margin: 0 5px;">&#9733;</label>
                                    <?php endfor; ?>
                                </div>
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">Submit Rating</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Section>
    <!-- Map End -->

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
                                        <li class="menu-item"><a href="../iptv/index.php">Tv Shows</a></li>
                                        <li class="menu-item"><a href="../books/index.php">Books</a></li>
                                        <li class="menu-item"><a href="../auth/login.html">Login</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="widget">
                                <h4 class="footer-title">Support</h4>
                                <div class="menu-about-container">
                                    <ul class="menu">
                                        <li class="menu-item"><a href="index.php">Help Center</a></li>
                                        <li class="menu-item"><a href="index.php">Privacy Policy</a></li>
                                        <li class="menu-item"><a href="index.php">Terms Of Use</a></li>
                                        <li class="menu-item"><a href="index.php">Contact Us</a></li>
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
