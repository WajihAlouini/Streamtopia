<!DOCTYPE html>
<html lang="en">
<?php
session_start (); 
include_once "../config/iptv_config.php"; // Assuming this is needed or other config
include_once "../core/MovieController.php";
include_once '../core/CategoryController.php';

// Fetch Categories for Navbar
$categoryC = new categoryC();
$prod_nav = $categoryC->affichercategory();

$movie1C=new MovieC();
$listemovie=$movie1C-> Afficheractors();
$listegenre=$movie1C-> Affichergenre();

if (isset($_GET['id']) and isset($_GET['genre_id'])){
    $MovieC = new MovieC();
    $result=$MovieC->recupermovie($_GET['id']);
    $liste = $MovieC->recuperMoviesBygenre($_GET['genre_id']);
    foreach($result as $row){
        $nom=$row['nom'];
        $DescF=$row['DescF'];
        $trailer=$row['trailer'];
        $UrlF=$row['UrlF'];
        $duree=$row['duree'];
        $Released=$row['Released'];
        $imgs=$row['imgs'];
        $genre_id=$row['genre_name'];
        $actor_id=$row['actor_name'];
        $genre=$row['genre_id'];
?>
<head>
    <meta charset="utf-8">
    <meta name="keywords" content="Streamtopia, <?PHP echo $nom ?>" />
    <meta name="description" content="Streamtopia - Watch <?PHP echo $nom ?> and more on our premier streaming platform." />
    <meta name="author" content="Streamtopia Team" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Streamtopia - <?PHP echo $nom ?></title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="../assets/images/favicon.png">
    <!-- CSS bootstrap-->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <!--  Style -->
    <link rel="stylesheet" href="../assets/css/style.css" />
    <!--  Responsive -->
    <link rel="stylesheet" href="../assets/css/responsive.css" />
    <style>
        /* Style for the popup box */
        .popup {
            display: none; /* Hide popup by default */
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent background */
            z-index: 999; /* Set a high z-index to ensure the popup appears on top of other content */
        }
        .popup-content {
            background-color: #f9f9f9;
            width: 500px;
            height:400px;
            margin: 100px auto; /* Center the popup vertically and horizontally */
            text-align: center;
            border-radius: 5px;
        }
        .close {
            cursor: pointer;
            position: absolute;
            top: 10px;
            right: 10px;
        }
    </style>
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
}

.rating-widget .star:hover,
.rating-widget .star:hover ~ .star {
  color: #ffcc00;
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
                                        <li class="menu-item active">
                                            <a href="index.php">Movies</a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="../books/index.php">Books</a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="#">IPTV</a>
                                            <i class="fa fa-chevron-down gen-submenu-icon"></i>
                                            <ul class="sub-menu">
                                                <?php foreach($prod_nav as $caa): ?>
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

    <!-- Single movie Start -->
    <section class="gen-section-padding-3 gen-single-movie">
        <div class="container">
            <div class="row no-gutters">
                <div class="col-lg-12">
                    <div class="gen-single-movie-wrapper style-1">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="gen-video-holder">
                                <iframe width="560" height="315" src="https://www.youtube.com/embed/<?PHP echo $UrlF ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                </div>
                                <div class="gen-single-movie-info">
                                    <h2 class="gen-title"><?PHP echo $nom ?></h2>
                                    <div class="gen-single-meta-holder">
                                        <ul>
                                            <li class="gen-sen-rating">TV-PG</li>
                                           
                                        </ul>
                                    </div>
                                    <div class="rating-widget">
  <a href="#" onclick="submitRating(<?php echo $row['id']; ?>, 5 ,<?php echo $row['genre_id']; ?>)" data-value="5" class="star">&#9733;</a>
  <a href="#" onclick="submitRating(<?php echo $row['id']; ?>, 4,<?php echo $row['genre_id']; ?>)" data-value="4" class="star">&#9733;</a>
  <a href="#" onclick="submitRating(<?php echo $row['id']; ?>, 3,<?php echo $row['genre_id']; ?>)" data-value="3" class="star">&#9733;</a>
  <a href="#" onclick="submitRating(<?php echo $row['id']; ?>, 2,<?php echo $row['genre_id']; ?>)" data-value="2" class="star">&#9733;</a>
  <a href="#" onclick="submitRating(<?php echo $row['id']; ?>, 1,<?php echo $row['genre_id']; ?>)" data-value="1" class="star">&#9733;</a>
</div>

<script>
// Load the saved rating from Local Storage
var savedRating = localStorage.getItem("rating_<?php echo $row['id']; ?>");
if (savedRating) {
  var stars = document.querySelectorAll('.rating-widget a.star');
  stars.forEach(function(star) {
    if (star.getAttribute('data-value') <= savedRating) {
      star.classList.add('selected');
    }
    if (star.getAttribute('data-value') < savedRating) {
      star.classList.add('disabled');
      star.removeAttribute('href');
    }
  });
}

function submitRating(movieId, rating ,genreId) {
  var savedRating = localStorage.getItem("rating_<?php echo $row['id']; ?>");
  if (savedRating) {
    return;
  }
  

  var url = "rate.php?id=" + movieId + "&genre_id=" + genreId + "&rating=" + rating;
  var stars = document.querySelectorAll('.rating-widget a.star');
  stars.forEach(function(star) {
    if (star.getAttribute('data-value') <= rating) {
      star.classList.add('selected');
    }
    if (star.getAttribute('data-value') < rating) {
      star.classList.add('disabled');
      star.removeAttribute('href');
    }
  });
  localStorage.setItem("rating_<?php echo $row['id']; ?>", rating);
  stars.forEach(function(star) {
    star.removeAttribute('onclick');
  });
  window.location.href = url; // redirect to the URL
}
</script>

<style>
.rating-widget a.star.selected {
  color: orange;
}
</style>

                        
                                    <p style ="width:1200px; margin-top:30px ; margin-right:200px">
                                    <?PHP echo $row['DescF']; ?>
                                    </p>
                                    <div class="gen-after-excerpt">
                                        <div class="gen-extra-data">
                                            <ul>
                                            

<li>
                                                    <span>Trailer :</span>
                                                    
                                                    <button id="myButton">Trailer</button>

<div id="myPopup" class="popup">
    <div class="popup-content">
        <span class="close">&times;</span>
        <iframe id="videoFrame" width="500" height="400" src="https://www.youtube.com/embed/<?php echo $trailer ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
    </div>
</div>

<script>
    var originalSrc = document.getElementById("videoFrame").src; // Store the original video src

    // JavaScript code to show and hide the popup
    document.getElementById("myButton").addEventListener("click", function() {
        document.getElementById("myPopup").style.display = "block";
        document.getElementById("videoFrame").src = originalSrc; // Set the src back to the original URL
    });

    document.getElementById("myPopup").addEventListener("click", function(event) {
        if (event.target === this || event.target.classList.contains("close")) {
            // Stop the video by setting the src to an empty string
            document.getElementById("videoFrame").src = "";
            document.getElementById("myPopup").style.display = "none";
        }
    });
</script>


    </span>
                                                </li>





                                                <li>
                                                    <span>Actor :</span>
                                                    <span><?PHP echo $actor_id ?></span>
                                                </li>
                                                <li><span>Genre :</span>
                                                    <span>
                                                        <a href="#">
                                                        <?PHP echo $genre_id ?>,</a>
                                                    </span>
                                                   
                                                </li>
                                                <li><span>Run Time :</span>
                                                    <span><?PHP echo $duree ?> mins</span>
                                                </li>
                                                <li>
                                                    <span>Release Date :</span>
                                                    <span><?PHP echo $Released ?></span>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="gen-socail-share">
                                            <h4 class="align-self-center">Social Share :</h4>
                                            <ul class="social-inner">
                                                <li><a href="#" class="facebook"><i class="fab fa-facebook-f"></i></a>
                                                </li>
                                                <li><a href="#" class="facebook"><i class="fab fa-instagram"></i></a>
                                                </li>
                                                <li><a href="#" class="facebook"><i class="fab fa-twitter"></i></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?PHP
    }
   
   
}


?>



                            <div class="col-lg-12">
                                <div class="pm-inner">
                                    <div class="gen-more-like">
                                        <h5 class="gen-more-title">More Like This</h5>
                                        <div class="row">
                             
                                        <?PHP
                                        
                                        foreach($liste as $row){
                                            $id=$row['id'];
                                            $nom=$row['nom'];
                                            $DescF=$row['DescF'];
                                            $trailer=$row['trailer'];
                                            $UrlF=$row['UrlF'];
                                            $duree=$row['duree'];
                                            $Released=$row['Released'];
                                            $imgs=$row['imgs'];
                                            $genre_id=$row['genre_name'];
                                            $actor_id=$row['actor_name'];
                                            $genre=$row['genre_id'];
                                           
                                           
                                    
                                            
                                        
                                    ?>
                                            <div class="col-xl-3 col-lg-4 col-md-6">
                                                <div class="gen-carousel-movies-style-3 movie-grid style-3">
                                                    <div class="gen-movie-contain">
                                                        <div class="gen-movie-img">
                                                        <img src="../../Admin/uploads/<?PHP echo $imgs ?>" alt="streamlab-image">
                                                            <div class="gen-movie-add">
                                                                <div class="wpulike wpulike-heart">
                                                                    <div
                                                                        class="wp_ulike_general_class wp_ulike_is_not_liked">
                                                                        <button type="button"
                                                                            class="wp_ulike_btn wp_ulike_put_image"></button>
                                                                    </div>
                                                                </div>
                                                                <ul class="menu bottomRight">
                                                                    <li class="share top">
                                                                        <i class="fa fa-share-alt"></i>
                                                                        <ul class="submenu">
                                                                            <li><a href="#" class="facebook"><i
                                                                                        class="fab fa-facebook-f"></i></a>
                                                                            </li>
                                                                            <li><a href="#" class="facebook"><i
                                                                                        class="fab fa-instagram"></i></a>
                                                                            </li>
                                                                            <li><a href="#" class="facebook"><i
                                                                                        class="fab fa-twitter"></i></a>
                                                                            </li>
                                                                        </ul>
                                                                    </li>
                                                                </ul>
                                                                <div
                                                                    class="movie-actions--link_add-to-playlist dropdown">
                                                                    <a class="dropdown-toggle" href="#"
                                                                        data-toggle="dropdown"><i
                                                                            class="fa fa-plus"></i></a>
                                                                    <div class="dropdown-menu mCustomScrollbar">
                                                                        <div class="mCustomScrollBox">
                                                                            <div class="mCSB_container">
                                                                                <a class="login-link" href="#">Sign in
                                                                                    to add this movie to
                                                                                    a
                                                                                    playlist.</a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="gen-movie-action">
                                                                <a href="details.php?id=<?PHP echo $id?>&genre_id=<?PHP echo $genre?>" class="gen-button">
                                                                    <i class="fa fa-play"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <div class="gen-info-contain">
                                                            <div class="gen-movie-info">
                                                            <h3><a href="details.php?id=<?PHP echo $id?>&genre_id=<?PHP echo $genre?>"><?PHP echo $nom?></a></h3>
                                                            </div>
                                                            <div class="gen-movie-meta-holder">
                                                                <ul>
                                                                    <li><?PHP echo $duree ?> mins</li>
                                                                    <li>
                                                                        <a href="#"><span><?PHP echo $genre_id ?></span></a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <?PHP
    }
   




?>
                                         
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
                                        <li class="menu-item"><a href="index.php">Movies</a></li>
                                        <li class="menu-item"><a href="../books/index.php">Books</a></li>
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



