<?php
session_start();
include_once("config/iptv_config.php");
include_once 'core/CategoryController.php';
include_once "core/BooksController.php";
include_once "core/MovieController.php";
include_once "core/IPTVChannelController.php";

// Fetch Categories for Navbar
$categoryC = new categoryC();
$prod = $categoryC->affichercategory();

// Fetch Movies (Limit 4)
$movieC = new MovieC();
$allMovies = $movieC->Affichermovie();
$movies = [];
$count = 0;
foreach($allMovies as $m) {
    if($count >= 4) break;
    $movies[] = $m;
    $count++;
}

// Fetch Books (Limit 4)
$bookC = new BooksC();
$allBooks = $bookC->Afficherbook();
$books = [];
$count = 0;
foreach($allBooks as $b) {
    if($count >= 4) break;
    $books[] = $b;
    $count++;
}

// Fetch IPTV Channels (Limit 4)
$channelC = new channelC();
$allChannels = $channelC->afficherchannel();
$channels = [];
$count = 0;
foreach($allChannels as $c) {
    if($count >= 4) break;
    $channels[] = $c;
    $count++;
}

function getRatingStars($rating) {
    $stars = '';
    for ($i = 0; $i < 5; $i++) {
        if ($i < $rating) {
            $stars .= '<i class="fas fa-star text-warning"></i>';
        } else {
            $stars .= '<i class="far fa-star text-muted"></i>';
        }
    }
    return $stars;
}

// Fetch Recent Forum Discussions (Limit 4)
require "config/forum_db_connection.php";
$sqlForum = "SELECT * FROM forum ORDER BY id DESC LIMIT 4";
$stmtForum = $pdo->prepare($sqlForum);
$stmtForum->execute();
$forumPosts = $stmtForum->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="utf-8">
   <meta name="keywords" content="Streamtopia, Streaming, Movies, Books, IPTV" />
   <meta name="description" content="Streamtopia - Your Premium Entertainment Hub for Movies, Books, and IPTV." />
   <meta name="author" content="Streamtopia Team" />
   <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
   <title>Streamtopia - Premium Entertainment Hub</title>
   <!-- Favicon -->
   <link rel="shortcut icon" href="assets/images/favicon.png">
   <!-- CSS bootstrap-->
   <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
   <!--  Style -->
   <link rel="stylesheet" href="assets/css/style.css" />
   <!--  Responsive -->
   <link rel="stylesheet" href="assets/css/responsive.css" />
   <style>
       .gen-movie-img img {
           height: 300px; /* Fixed height for consistency */
           object-fit: cover;
           width: 100%;
       }
       .section-title-holder {
           margin-bottom: 30px;
           display: flex;
           justify-content: space-between;
           align-items: center;
       }
       .gen-section-padding-3 {
           padding-top: 60px;
           padding-bottom: 60px;
       }
   </style>
</head>

<body>

   <!--=========== Loader =============-->
   <div id="gen-loading">
      <div id="gen-loading-center">
         <img src="assets/images/logo-1.png" alt="loading">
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
                     <a class="navbar-brand" href="index.php">
                        <img class="img-fluid logo" src="assets/images/logo-1.png" alt="streamlab-image">
                     </a>
                     <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <div id="gen-menu-contain" class="gen-menu-contain">
                           <ul id="gen-main-menu" class="navbar-nav ml-auto">
                              <li class="menu-item active">
                                 <a href="index.php">Home</a>
                              </li>
                              <li class="menu-item">
                                 <a href="movies/index.php">Movies</a>
                              </li>
                              <li class="menu-item">
                                 <a href="books/index.php">Books</a>
                              </li>
                              <li class="menu-item">
                                 <a href="iptv/index.php">IPTV</a>
                              </li>
                              <li class="menu-item">
                                 <a href="forum/index.php">Forum</a>
                              </li>
                              <li class="menu-item">
                                 <a href="contact/index.php">Reclamation</a>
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
                                                <a href="auth/profile.php"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['username']; ?></a>
                                            </li>
                                            <li>
                                                <a href="auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <?php else: ?>
                                <a href="auth/login.html" class="gen-button" id="gen-login-btn">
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

   <!-- Hero Section Start -->
   <?php
   $heroMovie = !empty($movies) ? $movies[0] : null;
   $heroBg = $heroMovie ? '../Admin/uploads/' . $heroMovie['imgs'] : 'assets/images/background/asset-25.jpeg';
   $heroTitle = $heroMovie ? $heroMovie['nom'] : 'Unlimited Entertainment';
   $heroDesc = $heroMovie ? (isset($heroMovie['descrep']) ? substr($heroMovie['descrep'], 0, 180) . '...' : 'Your one-stop destination for Movies, Books, IPTV Channels, and Community Discussions.') : 'Your one-stop destination for Movies, Books, IPTV Channels, and Community Discussions.';
   ?>
   <section class="p-0">
      <div class="gen-banner-main" style="position: relative; height: 85vh; min-height: 600px; background: url('<?php echo $heroBg; ?>') center center / cover no-repeat; overflow: hidden;">
         <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(90deg, rgba(8,12,21,1) 0%, rgba(8,12,21,0.8) 35%, rgba(8,12,21,0.1) 100%); z-index: 1;"></div>
         <div class="container h-100" style="position: relative; z-index: 2;">
            <div class="row align-items-center h-100">
               <div class="col-xl-6 col-lg-8">
                  <div class="gen-banner-content">
                     <div class="gen-tag-line mb-3" style="display: inline-block; background: #e50914; color: #fff; padding: 6px 14px; border-radius: 4px; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1.5px;">
                        <i class="fas fa-play mr-2"></i> Featured Today
                     </div>
                     <h1 class="mb-3" style="font-size: clamp(2.5rem, 6vw, 4.5rem); font-weight: 900; line-height: 1.1; color: #fff; text-shadow: 0 10px 30px rgba(0,0,0,0.5);">
                        <?php echo htmlspecialchars($heroTitle); ?>
                     </h1>
                     <p class="mb-5" style="font-size: 1.25rem; color: #d1d1d1; line-height: 1.6; max-width: 550px;">
                        <?php echo htmlspecialchars($heroDesc); ?>
                     </p>
                     <div class="d-flex align-items-center">
                        <?php if($heroMovie): ?>
                        <a href="movies/details.php?id=<?php echo $heroMovie['id']; ?>&genre_id=<?php echo $heroMovie['genre_id']; ?>" class="gen-button mr-4" style="padding: 16px 45px; border-radius: 6px; box-shadow: 0 10px 20px rgba(229, 9, 20, 0.3);">
                           <div class="gen-button-block">
                              <span class="gen-button-text">Watch Now</span>
                           </div>
                        </a>
                        <?php endif; ?>
                        <a href="movies/index.php" class="gen-button gen-button-flat p-0" style="padding: 16px 45px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 6px; backdrop-filter: blur(12px);">
                           <div class="gen-button-block">
                              <span class="gen-button-text">View Catalog</span>
                           </div>
                        </a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- Bottom fade to content -->
         <div style="position: absolute; bottom: 0; left: 0; width: 100%; height: 200px; background: linear-gradient(to top, #0a0e17, transparent); z-index: 1;"></div>
      </div>
   </section>
   <!-- Hero Section End -->

   <!-- Featured Movies -->
   <section id="featured-section" class="gen-section-padding-3" style="background: #0a0e17;">
      <div class="container">
         <div class="section-title-holder">
             <h4 class="gen-heading-title">Featured Movies</h4>
             <a href="movies/index.php" class="gen-button gen-button-flat small">See All Movies</a>
         </div>
         <div class="row">
            <?php foreach($movies as $row): ?>
            <div class="col-xl-3 col-lg-4 col-md-6">
               <div class="gen-carousel-movies-style-3 movie-grid style-3">
                  <div class="gen-movie-contain">
                     <div class="gen-movie-img">
                        <img src="../Admin/uploads/<?PHP echo $row['imgs']; ?>" alt="streamlab-image">
                        <div class="gen-movie-action">
                           <a href="movies/details.php?id=<?PHP echo $row['id']; ?>&genre_id=<?php echo $row['genre_id']?>" class="gen-button">
                              <i class="fa fa-play"></i>
                           </a>
                        </div>
                     </div>
                     <div class="gen-info-contain">
                        <div class="gen-movie-info">
                           <h3><a href="movies/details.php?id=<?PHP echo $row['id']; ?>&genre_id=<?php echo $row['genre_id']?>"><?PHP echo $row['nom']; ?></a></h3>
                        </div>
                        <div class="gen-movie-meta-holder">
                           <ul>
                              <li><?PHP echo $row['duree']; ?> mins</li>
                              <li><span><?PHP echo $row['genre_name']; ?></span></li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <?php endforeach; ?>
         </div>
      </div>
   </section>

   <!-- Featured Books -->
   <section class="gen-section-padding-3" style="background: #080c12;">
      <div class="container">
         <div class="section-title-holder">
             <h4 class="gen-heading-title">Popular Books</h4>
             <a href="books/index.php" class="gen-button gen-button-flat small">See All Books</a>
         </div>
         <div class="row">
            <?php foreach($books as $row): ?>
            <div class="col-xl-3 col-lg-4 col-md-6">
               <div class="gen-carousel-movies-style-3 movie-grid style-3">
                  <div class="gen-movie-contain">
                     <div class="gen-movie-img">
                        <img src="../Admin/uploads/<?php echo $row['imgB']; ?>" alt="book-image">
                        <div class="gen-movie-action">
                           <a href="books/details.php?id=<?PHP echo $row['id']; ?>&types_id=<?php echo $row['types_id']?>" class="gen-button">
                              <i class="fa fa-eye"></i>
                           </a>
                        </div>
                     </div>
                     <div class="gen-info-contain">
                        <div class="gen-movie-info">
                           <h3><a href="books/details.php?id=<?PHP echo $row['id']; ?>&types_id=<?php echo $row['types_id']?>"><?PHP echo $row['nomB']; ?></a></h3>
                        </div>
                        <div class="gen-movie-meta-holder">
                           <ul>
                              <li><?PHP echo $row['type_name']; ?></li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <?php endforeach; ?>
         </div>
      </div>
   </section>

   <!-- Featured IPTV Channels -->
   <section class="gen-section-padding-3" style="background: #0a0e17;">
      <div class="container">
         <div class="section-title-holder">
             <h4 class="gen-heading-title">Top IPTV Channels</h4>
             <a href="iptv/index.php" class="gen-button gen-button-flat small">See All Channels</a>
         </div>
         <div class="row">
            <?php foreach($channels as $row): 
                $vote_count = isset($row['vote_count']) ? $row['vote_count'] : 0;
                $rating = isset($row['raiting']) ? $row['raiting'] : 0;
                $avg_rating = 0;
                if ($vote_count > 0) {
                    $avg_rating = round($rating / $vote_count);
                }
            ?>
            <div class="col-xl-3 col-lg-4 col-md-6">
               <div class="gen-carousel-movies-style-3 movie-grid style-3">
                  <div class="gen-movie-contain">
                     <div class="gen-movie-img">
                        <a href="<?php echo htmlspecialchars($row['url']); ?>" class="popup-youtube">
                            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="channel-image" style="height: 200px; object-fit: contain; background: #000;">
                            <div class="gen-movie-action">
                                <i class="fa fa-play-circle fa-3x text-danger"></i>
                            </div>
                        </a>
                     </div>
                     <div class="gen-info-contain">
                        <div class="gen-movie-info">
                           <h3><a href="<?php echo htmlspecialchars($row['url']); ?>" class="popup-youtube"><?php echo htmlspecialchars($row['nom_channel']); ?></a></h3>
                        </div>
                        <div class="gen-movie-meta-holder">
                            <ul>
                                <li><?php echo getRatingStars($avg_rating); ?></li>
                            </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <?php endforeach; ?>
         </div>
      </div>
   </section>

   <!-- Recent Forum Discussions -->
   <section class="gen-section-padding-3" style="background: #080c12;">
      <div class="container">
         <div class="section-title-holder">
             <h4 class="gen-heading-title">Recent Community Discussions</h4>
             <a href="forum/index.php" class="gen-button gen-button-flat small">Join Discussion</a>
         </div>
         <div class="row">
             <?php if(empty($forumPosts)): ?>
             <div class="col-12"><p>No active discussions yet.</p></div>
             <?php else: ?>
             <?php foreach($forumPosts as $post): ?>
             <div class="col-lg-6 col-md-12 mb-4">
                 <div class="gen-blog-post">
                     <div class="gen-blog-contain">
                         <div class="gen-post-meta">
                             <ul>
                                 <li class="gen-post-author"><i class="fa fa-user"></i><?php echo htmlspecialchars($post['username']); ?></li>
                                 <li class="gen-post-meta"><a href="forum/view_post.php?id=<?php echo $post['id']; ?>"><i class="fa fa-comments"></i> View</a></li>
                             </ul>
                         </div>
                         <h5 class="gen-blog-title"><a href="forum/view_post.php?id=<?php echo $post['id']; ?>"><?php echo htmlspecialchars($post['title']); ?></a></h5>
                         <p><?php echo substr(htmlspecialchars($post['descrep']), 0, 100) . '...'; ?></p>
                         <div class="gen-btn-container">
                             <a href="forum/view_post.php?id=<?php echo $post['id']; ?>" class="gen-button">Read More</a>
                         </div>
                     </div>
                 </div>
             </div>
             <?PHP endforeach; ?>
             <?php endif; ?>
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
                              <img src="assets/images/logo-1.png" class="gen-footer-logo" alt="gen-footer-logo">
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
                              <li class="menu-item">
                                 <a href="index.php" aria-current="page">Home</a>
                              </li>
                              <li class="menu-item"><a href="movies/index.php">Movies</a></li>
                              <li class="menu-item"><a href="books/index.php">Books</a></li>
                              <li class="menu-item"><a href="iptv/index.php">IPTV</a></li>
                              <li class="menu-item"><a href="forum/index.php">Forum</a></li>
                              <li class="menu-item"><a href="contact/index.php">Reclamation</a></li>
                           </ul>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-3 col-md-6">
                     <div class="widget">
                        <h4 class="footer-title">Support</h4>
                        <div class="menu-about-container">
                           <ul class="menu">
                              <li class="menu-item"><a href="contact/index.php">Help Center</a></li>
                              <li class="menu-item"><a href="contact/index.php">Privacy Policy</a></li>
                              <li class="menu-item"><a href="contact/index.php">Terms Of Use</a></li>
                              <li class="menu-item"><a href="contact/index.php">Contact Us</a></li>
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
                     <span class="gen-copyright"><a target="_blank" href="#">Copyright <?php echo date('Y'); ?> Streamtopia All Rights Reserved.</a></span>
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
   <script src="assets/js/jquery-3.6.0.min.js"></script>
   <script src="assets/js/asyncloader.min.js"></script>
   <!-- JS bootstrap -->
   <script src="assets/js/bootstrap.min.js"></script>
   <!-- owl-carousel -->
   <script src="assets/js/owl.carousel.min.js"></script>
   <!-- counter-js -->
   <script src="assets/js/jquery.waypoints.min.js"></script>
   <script src="assets/js/jquery.counterup.min.js"></script>
   <!-- popper-js -->
   <script src="assets/js/popper.min.js"></script>
   <script src="assets/js/swiper-bundle.min.js"></script>
   <!-- Iscotop -->
   <script src="assets/js/isotope.pkgd.min.js"></script>
   <script src="assets/js/jquery.magnific-popup.min.js"></script>
   <script src="assets/js/slick.min.js"></script>
   <script src="assets/js/streamlab-core.js"></script>
   <script src="assets/js/script.js"></script>
</body>
</html>



