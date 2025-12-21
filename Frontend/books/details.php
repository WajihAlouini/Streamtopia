<?php
session_start();
include_once "../config/iptv_config.php"; // Adjusted config path
include_once '../core/CategoryController.php';
include_once "../entities/books.php";
include_once "../core/BooksController.php"; // Adjusted core path

// Fetch Categories for Navbar
$categoryC = new categoryC();
$prod = $categoryC->affichercategory();

$bookData = null;
$relatedBooks = [];

if (isset($_GET['id'])) {
    $bookC = new BooksC();
    $result = $bookC->recuperbook($_GET['id']);
    
    // Fetch result properly
    if ($result) {
        $bookData = $result->fetch(PDO::FETCH_ASSOC);
    }
    
    // Fetch related books if type is available
    if ($bookData && isset($bookData['types_id'])) {
        $relatedBooks = $bookC->recuperbooksBytypes($bookData['types_id']);
    } else if (isset($_GET['types_id'])) {
         $relatedBooks = $bookC->recuperbooksBytypes($_GET['types_id']);
    }

} else {
    // Redirect if no ID provided
    header('Location: index.php');
    exit;
}

if (!$bookData) {
    // Handle case where book is not found
    echo "<script>alert('Book not found'); window.location.href='index.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="keywords" content="Streamlab - Books" />
    <meta name="description" content="Streamlab - Books" />
    <meta name="author" content="StreamLab" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo htmlspecialchars($bookData['nomB']); ?> - Streamlab</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="../assets/images/favicon.png">
    <!-- CSS bootstrap-->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <!--  Style -->
    <link rel="stylesheet" href="../assets/css/style.css" />
    <!--  Responsive -->
    <link rel="stylesheet" href="../assets/css/responsive.css" />
    
    <style>
        .rating-widget {
            font-size: 24px;
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }
        .rating-widget .star {
            cursor: pointer;
            color: #ccc;
            padding: 0 5px;
            text-decoration: none;
        }
        .rating-widget .star:hover,
        .rating-widget .star:hover ~ .star {
            color: #ffcc00;
        }
        .rating-widget a.star.selected {
            color: #e50914; /* Theme red/orange */
        }
        .rating-widget a.star.disabled {
            pointer-events: none;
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
                                        <li class="menu-item active">
                                            <a href="index.php">Books</a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="#">IPTV</a>
                                            <i class="fa fa-chevron-down gen-submenu-icon"></i>
                                            <ul class="sub-menu">
                                                <?php foreach($prod as $caa): ?>
                                                <li class="menu-item">
                                                    <a href="../iptv/channels.php?id=<?php echo $caa['id_category']; ?>"><?php echo htmlspecialchars($caa['nom_category']); ?></a>
                                                </li>
                                                <?php endforeach; ?>
                                            </ul>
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

    <!-- Single movie Start -->
    <section class="gen-section-padding-3 gen-single-movie">
        <div class="container">
            <div class="row no-gutters">
                <div class="col-lg-12">
                    <div class="gen-single-movie-wrapper style-1">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="gen-video-holder">
                                    <iframe width="100%" height="550" src="https://www.youtube.com/embed/<?PHP echo $bookData['UrlB'] ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                </div>
                                <div class="gen-single-movie-info">
                                    <h2 class="gen-title"><?PHP echo $bookData['nomB'] ?></h2>
                                    <div class="gen-single-meta-holder">
                                        <ul>
                                            <li><span>Writer :</span> <?PHP echo $bookData['writer_name'] ?></li>
                                            <li><span>Type :</span> <a href="#"><?PHP echo $bookData['type_name'] ?></a></li>
                                            <li><span>Run Time :</span> <?PHP echo $bookData['duree'] ?> mins</li>
                                            <li><span>Release Date :</span> <?PHP echo $bookData['Released'] ?></li>
                                        </ul>
                                    </div>
                                    
                                    <div class="rating-widget mb-3">
                                        <a href="javascript:void(0)" onclick="submitRating(<?php echo $bookData['id']; ?>, 5, <?php echo $bookData['types_id']; ?>)" data-value="5" class="star">&#9733;</a>
                                        <a href="javascript:void(0)" onclick="submitRating(<?php echo $bookData['id']; ?>, 4, <?php echo $bookData['types_id']; ?>)" data-value="4" class="star">&#9733;</a>
                                        <a href="javascript:void(0)" onclick="submitRating(<?php echo $bookData['id']; ?>, 3, <?php echo $bookData['types_id']; ?>)" data-value="3" class="star">&#9733;</a>
                                        <a href="javascript:void(0)" onclick="submitRating(<?php echo $bookData['id']; ?>, 2, <?php echo $bookData['types_id']; ?>)" data-value="2" class="star">&#9733;</a>
                                        <a href="javascript:void(0)" onclick="submitRating(<?php echo $bookData['id']; ?>, 1, <?php echo $bookData['types_id']; ?>)" data-value="1" class="star">&#9733;</a>
                                    </div>

                                    <p class="mt-4 text-white">
                                        <?PHP echo nl2br(htmlspecialchars($bookData['DescB'])); ?>
                                    </p>
                                    
                                    <div class="gen-socail-share mt-4">
                                        <h4 class="align-self-center">Social Share :</h4>
                                        <ul class="social-inner">
                                            <li><a href="#" class="facebook"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="#" class="facebook"><i class="fab fa-instagram"></i></a></li>
                                            <li><a href="#" class="facebook"><i class="fab fa-twitter"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php if (!empty($relatedBooks)): ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="pm-inner">
                        <div class="gen-more-like">
                            <h5 class="gen-more-title">More Like This</h5>
                            <div class="row">
                                <?PHP foreach($relatedBooks as $related): 
                                    if($related['id'] == $bookData['id']) continue; // Skip current book
                                ?>
                                <div class="col-xl-3 col-lg-4 col-md-6">
                                    <div class="gen-carousel-movies-style-3 movie-grid style-3">
                                        <div class="gen-movie-contain">
                                            <div class="gen-movie-img">
                                                <img src="../../Admin/uploads/<?PHP echo $related['imgB'] ?>" alt="book-image">
                                                <div class="gen-movie-action">
                                                    <a href="details.php?id=<?PHP echo $related['id']?>&types_id=<?PHP echo $related['types_id']?>" class="gen-button">
                                                        <i class="fa fa-play"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="gen-info-contain">
                                                <div class="gen-movie-info">
                                                    <h3><a href="details.php?id=<?PHP echo $related['id']?>&types_id=<?PHP echo $related['types_id']?>"><?PHP echo $related['nomB']?></a></h3>
                                                </div>
                                                <div class="gen-movie-meta-holder">
                                                    <ul>
                                                        <li><?PHP echo $related['duree'] ?> mins</li>
                                                        <li><span><?PHP echo $related['types_name'] ?? ''; ?></span></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?PHP endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- Single movie End -->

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
                                        <li class="menu-item"><a href="index.php">Books</a></li>
                                        <li class="menu-item"><a href="../iptv/channels.php?id=9">IPTV</a></li>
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
    
    <script>
        // Load the saved rating from Local Storage
        var savedRating = localStorage.getItem("ratings_<?php echo $bookData['id']; ?>");
        if (savedRating) {
            var stars = document.querySelectorAll('.rating-widget a.star');
            stars.forEach(function(star) {
                var value = star.getAttribute('data-value');
                if (value <= savedRating) {
                    star.classList.add('selected');
                }
                if (value < savedRating) {
                    star.classList.add('disabled'); // Optional: disable lower stars
                    // star.removeAttribute('href'); // Commenting this out to avoid links disappearing essentially
                }
            });
        }

        function submitRating(booksId, rating, typesId) {
            var savedRating = localStorage.getItem("ratings_" + booksId);
            if (savedRating) {
                // Already rated
                return;
            }

            // Save visual state
            var stars = document.querySelectorAll('.rating-widget a.star');
            stars.forEach(function(star) {
                if (star.getAttribute('data-value') <= rating) {
                    star.classList.add('selected');
                }
            });

            localStorage.setItem("ratings_" + booksId, rating);
            
            // Redirect to submit
            var url = "rate.php?id=" + booksId + "&types_id=" + typesId + "&rating=" + rating;
            window.location.href = url;
        }
    </script>

</body>
</html>



