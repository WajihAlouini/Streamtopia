<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header('Location: auth/sign_in.html');
    exit();
}
?>
<?php
// Set database connection details
$host = 'localhost';
$dbname = 'topia';
$username = 'root';
$password = '';

// Connect to database using PDO
try {
    $db = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

// Define function to calculate rating mean
function calculateRatingMean()
{
    global $db;

    try {
        // Select the distinct product IDs and names from the rate and produit tables
        $sql = "SELECT DISTINCT r.movie_id, m.nom
                FROM rate r 
                INNER JOIN movie m ON r.movie_id = m.id";
        $movies = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        // Iterate through each product and calculate its average rating
        $averages = array();
        foreach ($movies as $movie) {
            $sql = "SELECT AVG(rating) AS average FROM rate WHERE movie_id = :movieId";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':movieId', $movie['movie_id'], PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $average = $result['average'];
            if ($average !== null) {
                $averages[] = array(
                    'movie_id' => $movie['movie_id'],
                    'movie_name' => $movie['nom'],
                    'rating_average' => $average
                );
            }
        }

        return $averages;
    } catch (Exception $e) {
        die('Erreur: ' . $e->getMessage());
    }
}


$averages = calculateRatingMean();

$chart_data = '';
foreach ($averages as $average) {
    $chart_data .= "{ movie_id:'".$average['movie_id']."', movie_name:'".$average['movie_name']."', rating_average:".$average['rating_average']."}, ";
}
$chart_data = substr($chart_data, 0, -2);


?>



<!doctype html>
<html lang="en">
<?php
// Session already started at the top of the file
?>
<!-- Mirrored from templates.iqonic.design/streamtopia/dashboard/html/theme/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 11 Apr 2023 15:49:23 GMT -->
<head>
   <!-- Required meta tags -->
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
   <title>Streamtopia - Admin Dashboard</title>
   <!-- Favicon -->
   <link rel="shortcut icon" href="https://templates.iqonic.design/streamtopia/dashboard/html/assets/images/favicon.ico" />
   <!-- Bootstrap CSS -->
   <link rel="stylesheet" href="assets/css/bootstrap.min.css">
   <!--datatable CSS -->
   <link rel="stylesheet" href="assets/css/dataTables.bootstrap4.min.css">
   <!-- Typography CSS -->
   <link rel="stylesheet" href="assets/css/typography.css">
   <!-- Style CSS -->
   <link rel="stylesheet" href="assets/css/style.css">
   <!-- Responsive CSS -->
   <link rel="stylesheet" href="assets/css/responsive.css">
   <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/c3/0.7.20/c3.min.css">
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.0/jquery.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/d3/5.9.2/d3.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/c3/0.7.20/c3.min.js"></script>
</head>
<body>
   <!-- loader Start -->
   <div id="loading">
      <div id="loading-center">
      </div>
   </div>
   <!-- loader END -->
   <!-- Wrapper Start -->
   <div class="wrapper">
      <!-- Sidebar  -->
      <?php include 'shared/sidebar.php'; ?>
      <!-- TOP Nav Bar -->
      <div class="iq-top-navbar">
         <div class="iq-navbar-custom">
            <nav class="navbar navbar-expand-lg navbar-light p-0">
               <div class="iq-menu-bt d-flex align-items-center">
                  <i class="ri-menu-line" style="font-size: 28px; color: var(--iq-primary); cursor: pointer;"></i>
                  <div class="iq-navbar-logo d-flex justify-content-between">
                     <a href="index.php" class="header-logo">
                        <img src="assets/images/logo.png" class="img-fluid rounded-normal" alt="">
                        <div class="logo-title">
                           <span class="text-primary text-uppercase">Streamtopia</span>
                        </div>
                     </a>
                  </div>
               </div>
               <div class="iq-search-bar ml-auto">
                  <form action="#" class="searchbox">
                     <input type="text" class="text search-input" placeholder="Search Here...">
                     <a class="search-link" href="#"><i class="ri-search-line"></i></a>
                  </form>
               </div>
               <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"  aria-label="Toggle navigation">
                  <i class="ri-menu-3-line"></i>
               </button>
               <div class="collapse navbar-collapse" id="navbarSupportedContent">
                  <ul class="navbar-nav ml-auto navbar-list">
                     <li class="nav-item nav-icon search-content">
                        <a href="#" class="search-toggle iq-waves-effect text-gray rounded">
                           <i class="ri-search-line"></i>
                        </a>
                        <form action="#" class="search-box p-0">
                           <input type="text" class="text search-input" placeholder="Type here to search...">
                           <a class="search-link" href="#"><i class="ri-search-line"></i></a>
                        </form>
                     </li>

                     <li class="line-height pt-3">
                        <a href="#" class="search-toggle iq-waves-effect d-flex align-items-center">
                           <i class="ri-user-3-line" style="font-size: 24px; color: var(--iq-white); transition: color 0.3s ease;"></i>
                        </a>
                        <div class="iq-sub-dropdown iq-user-dropdown">
                           <div class="iq-card shadow-none m-0">
                              <div class="iq-card-body p-0 ">
                                 <div class="bg-primary p-3">
                                    <h5 class="mb-0 text-white line-height">Hello, <?php echo isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'Admin'; ?></h5>
                                    <span class="text-white font-size-12">Administrator</span>
                                 </div>
                                 <a href="user/profile.html" class="iq-sub-card iq-bg-primary-hover">
                                    <div class="media align-items-center">
                                       <div class="rounded iq-card-icon iq-bg-primary">
                                          <i class="ri-file-user-line"></i>
                                       </div>
                                       <div class="media-body ml-3">
                                          <h6 class="mb-0 ">My Profile</h6>
                                          <p class="mb-0 font-size-12">View personal profile details.</p>
                                       </div>
                                    </div>
                                 </a>
                                 <a href="user/profile_edit.html" class="iq-sub-card iq-bg-primary-hover">
                                    <div class="media align-items-center">
                                       <div class="rounded iq-card-icon iq-bg-primary">
                                          <i class="ri-profile-line"></i>
                                       </div>
                                       <div class="media-body ml-3">
                                          <h6 class="mb-0 ">Edit Profile</h6>
                                          <p class="mb-0 font-size-12">Modify your personal details.</p>
                                       </div>
                                    </div>
                                 </a>
                                 <a href="user/account_setting.html" class="iq-sub-card iq-bg-primary-hover">
                                    <div class="media align-items-center">
                                       <div class="rounded iq-card-icon iq-bg-primary">
                                          <i class="ri-account-box-line"></i>
                                       </div>
                                       <div class="media-body ml-3">
                                          <h6 class="mb-0 ">Account settings</h6>
                                          <p class="mb-0 font-size-12">Manage your account parameters.</p>
                                       </div>
                                    </div>
                                 </a>
                                 <a href="user/privacy_setting.html" class="iq-sub-card iq-bg-primary-hover">
                                    <div class="media align-items-center">
                                       <div class="rounded iq-card-icon iq-bg-primary">
                                          <i class="ri-lock-line"></i>
                                       </div>
                                       <div class="media-body ml-3">
                                          <h6 class="mb-0 ">Privacy Settings</h6>
                                          <p class="mb-0 font-size-12">Control your privacy parameters.</p>
                                       </div>
                                    </div>
                                 </a>
                                 <div class="d-inline-block w-100 text-center p-3">
                                    <a class="bg-primary iq-sign-btn" href="auth/logout.php" role="button">Sign out<i
 class="ri-login-box-line ml-2"></i></a>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </li>
                  </ul>
               </div>
            </nav>
         </div>
      </div>
      <!-- TOP Nav Bar END -->
      <!-- Page Content  -->
      <div id="content-page" class="content-page">
         <div class="container-fluid">
            <div class="row">
               <div class="col-lg-8">
                  <div class="row">
                      <?php
                      // Get actual statistics from database
                      $totalUsers = $db->query("SELECT COUNT(*) FROM accounts")->fetchColumn();
                      $totalMovies = $db->query("SELECT COUNT(*) FROM movie")->fetchColumn();
                      $totalBooks = $db->query("SELECT COUNT(*) FROM books")->fetchColumn();
                      $totalChannels = $db->query("SELECT COUNT(*) FROM iptv_channel")->fetchColumn();
                      ?>
                      <div class="col-sm-6 col-lg-6 col-xl-3">
                         <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                            <div class="iq-card-body">
                               <div class="d-flex align-items-center justify-content-between">
                                  <div class="iq-cart-text text-capitalize">
                                     <p class="mb-0">
                                        Total Users
                                     </p>
                                  </div>
                                  <div class="icon iq-icon-box-top rounded-circle bg-primary">
                                     <i class="lar la-user"></i>
                                  </div>
                               </div>
                               <div class="d-flex align-items-center justify-content-between mt-3">
                                  <h4 class=" mb-0"><?php echo $totalUsers; ?></h4>
                                  <p class="mb-0 text-primary"><i class="las la-users"></i></p>
                               </div>
                            </div>
                         </div>
                      </div>
                      <div class="col-sm-6 col-lg-6 col-xl-3">
                         <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                            <div class="iq-card-body">
                               <div class="d-flex align-items-center justify-content-between">
                                  <div class="iq-cart-text text-capitalize">
                                     <p class="mb-0 font-size-14">
                                        Total Movies
                                     </p>
                                  </div>
                                  <div class="icon iq-icon-box-top rounded-circle bg-warning">
                                     <i class="las la-film"></i>
                                  </div>
                               </div>
                               <div class="d-flex align-items-center justify-content-between mt-3">
                                  <h4 class=" mb-0"><?php echo $totalMovies; ?></h4>
                                  <p class="mb-0 text-warning"><i class="las la-video"></i></p>
                               </div>
                            </div>
                         </div>
                      </div>
                      <div class="col-sm-6 col-lg-6 col-xl-3">
                         <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                            <div class="iq-card-body">
                               <div class="d-flex align-items-center justify-content-between">
                                  <div class="iq-cart-text text-capitalize">
                                     <p class="mb-0 font-size-14">
                                        Total Books
                                     </p>
                                  </div>
                                  <div class="icon iq-icon-box-top rounded-circle bg-info">
                                     <i class="las la-book"></i>
                                  </div>
                               </div>
                               <div class="d-flex align-items-center justify-content-between mt-3">
                                  <h4 class=" mb-0"><?php echo $totalBooks; ?></h4>
                                  <p class="mb-0 text-info"><i class="las la-book-open"></i></p>
                               </div>
                            </div>
                         </div>
                      </div>
                      <div class="col-sm-6 col-lg-6 col-xl-3">
                         <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                            <div class="iq-card-body">
                               <div class="d-flex align-items-center justify-content-between">
                                  <div class="iq-cart-text text-uppercase">
                                     <p class="mb-0 font-size-14">
                                        IPTV Channels
                                     </p>
                                  </div>
                                  <div class="icon iq-icon-box-top rounded-circle bg-success">
                                     <i class="las la-tv"></i>
                                  </div>
                               </div>
                               <div class="d-flex align-items-center justify-content-between mt-3">
                                  <h4 class=" mb-0"><?php echo $totalChannels; ?></h4>
                                  <p class="mb-0 text-success"><i class="las la-broadcast-tower"></i></p>
                               </div>
                            </div>
                         </div>
                      </div>
                   </div>
                   <div class="iq-card">
                      <div class="iq-card-header d-flex justify-content-between align-items-center">
                         <div class="iq-header-title">
                            <h4 class="card-title">Top Rated Movies</h4>
                         </div>
                         <div id="top-rated-item-slick-arrow" class="slick-aerrow-block  iq-rtl-direction"></div>
                      </div>
                      <div class="iq-card-body">
                         <ul class="list-unstyled row top-rated-item mb-0 iq-rtl-direction">
                            <?php
                            // Get top rated movies from database
                            $topMovies = $db->query("
                                SELECT m.*, COALESCE(AVG(r.rating), 0) as avg_rating, COUNT(r.id) as rating_count
                                FROM movie m
                                LEFT JOIN rate r ON m.id = r.movie_id
                                GROUP BY m.id
                                ORDER BY avg_rating DESC, rating_count DESC
                                LIMIT 6
                            ")->fetchAll(PDO::FETCH_ASSOC);
                            
                            foreach ($topMovies as $movie):
                            ?>
                            <li class="col-sm-6 col-lg-4 col-xl-3 iq-rated-box">
                               <div class="iq-card mb-0">
                                  <div class="iq-card-body p-0">
                                     <div class="iq-thumb">
                                        <a href="movies/movie_detail.php?id=<?php echo $movie['id']; ?>">
                                           <img src="uploads/<?php echo htmlspecialchars($movie['imgs']); ?>" class="img-fluid w-100 img-border-radius" alt="<?php echo htmlspecialchars($movie['nom']); ?>" style="height: 200px; object-fit: cover;">
                                        </a>
                                     </div>
                                     <div class="iq-feature-list">
                                        <h6 class="font-weight-600 mb-0"><?php echo htmlspecialchars($movie['nom']); ?></h6>
                                        <p class="mb-0 mt-2">Movie</p>
                                        <div class="d-flex align-items-center my-2 iq-ltr-direction">
                                           <p class="mb-0 mr-2"><i class="lar la-star mr-1"></i> <?php echo number_format($movie['avg_rating'], 1); ?></p>
                                           <p class="mb-0 "><i class="las la-vote-yea ml-2"></i> <?php echo $movie['rating_count']; ?> votes</p>
                                        </div>
                                     </div>
                                  </div>
                               </div>
                            </li>
                            <?php endforeach; ?>
                         </ul>
                      </div>
                   </div>
                </div>
         
                <div class="col-lg-4">
                   <div class="iq-card iq-card iq-card-block iq-card-stretch iq-card-height">
                     

                      <div class="container" style="width:260px;">
   <h2 align="center">Movie Rating</h2>
  
   <br /><br />
   <div id="chart"></div>


   <?php
$data = [];
foreach ($averages as $average) {
  $rating_average_formatted = number_format($average['rating_average'], 2);
  $data[] = [$average['movie_name'] . ' (' . $rating_average_formatted . ')', $average['rating_average']];
}
?>

<script>
var chart = c3.generate({
  bindto: '#chart',
  data: {
    columns: <?php echo json_encode($data); ?>,
    type: 'donut'
  },
  donut: {
    title: "Movies Rating",
    width: 50,
    class: 'donut-title'
  },
  tooltip: {
    format: {
      value: function(value, ratio, id, index) {
        return value.toFixed(2) + '%';
      }
    }
  },
  legend: {
    show: true,
    item: {
      style: {
        "fill": "#fff"
      }
    },
    style: {
      "color": "#fff"
    }
  },
  onrendered: function() {
    d3.selectAll('.c3-legend-item text')
      .style('fill', '#fff');
  }
});

// Add CSS to the donut title element
var donutTitle = document.querySelector('.c3-chart-arcs-title');
donutTitle.style.fill = "#fff";


</script>
                   
                   </div>
                </div>
             </div>
             <div class="row">
                <div class="col-sm-12  col-lg-4">
                   <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                   <?php
include 'books/book_stats.php';
?>
                   </div>
                </div>
                <div class="col-lg-8">
                   <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                      <div class="iq-card-header d-flex align-items-center justify-content-between">
                         <div class="iq-header-title">
                            <h4 class="card-title">Top IPTV Categories</h4>
                         </div>
                         <div class="iq-card-header-toolbar d-flex align-items-center seasons">
                            <div class="iq-custom-select d-inline-block sea-epi s-margin">
                               <select name="cars" class="form-control season-select">
                                  <option value="season1">All Time</option>
                                  <option value="season2">This Week</option>
                                  <option value="season2">This Month</option>
                               </select>
                            </div>
                         </div>
                      </div>
                      <div class="iq-card-body row align-items-center">
                         <div class="col-lg-12">
                            <div class="row list-unstyled mb-0 pb-0">
                               <?php
                               // Get IPTV category statistics
                               $categories = $db->query("
                                   SELECT c.nom_category, COUNT(ch.id_channel) as channel_count
                                   FROM iptv_category c
                                   LEFT JOIN iptv_channel ch ON c.id_category = ch.id_category
                                   GROUP BY c.id_category, c.nom_category
                                   ORDER BY channel_count DESC
                                   LIMIT 6
                               ")->fetchAll(PDO::FETCH_ASSOC);
                               
                               $colors = ['primary', 'secondary', 'info', 'warning', 'success', 'danger'];
                               $icons = ['las la-tv', 'las la-broadcast-tower', 'las la-satellite-dish', 'las la-signal', 'las la-wifi', 'las la-podcast'];
                               $maxCount = max(array_column($categories, 'channel_count'));
                               
                               foreach ($categories as $index => $category):
                                   $color = $colors[$index % count($colors)];
                                   $icon = $icons[$index % count($icons)];
                                   $percentage = $maxCount > 0 ? ($category['channel_count'] / $maxCount * 100) : 0;
                               ?>
                               <div class="col-sm-6 col-md-4 col-lg-4 mb-3">
                                  <div class="iq-progress-bar progress-bar-vertical iq-bg-<?php echo $color; ?>">
                                     <span class="bg-<?php echo $color; ?>" data-percent="100" style="transition: height 2s ease 0s; width: 100%; height: <?php echo $percentage; ?>%;"></span>
                                  </div>
                                  <div class="media align-items-center">
                                     <div class="iq-icon-box-view rounded mr-3 iq-bg-<?php echo $color; ?>"><i class="<?php echo $icon; ?> font-size-32"></i></div>
                                     <div class="media-body text-white">
                                        <h6 class="mb-0 font-size-14 line-height"><?php echo htmlspecialchars($category['nom_category']); ?></h6>
                                        <small class="text-<?php echo $color; ?> mb-0"><?php echo $category['channel_count']; ?> channels</small>
                                     </div>
                                  </div>
                               </div>
                               <?php endforeach; ?>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col-sm-12">
                   <div class="iq-card">
                      <div class="iq-card-header d-flex justify-content-between">
                         <div class="iq-header-title">
                            <h4 class="card-title">Recent Movies</h4>
                         </div>
                         <div class="iq-card-header-toolbar d-flex align-items-center seasons">
                            <div class="iq-custom-select d-inline-block sea-epi s-margin">
                               <select name="cars" class="form-control season-select">
                                  <option value="season1">Most Recent</option>
                                  <option value="season2">Top Rated</option>
                               </select>
                            </div>
                         </div>
                      </div>
                      <div class="iq-card-body">
                         <div class="table-responsive">
                            <table class="data-tables table movie_table" style="width:100%">
                               <thead>
                                  <tr>
                                     <th style="width:25%;">Content</th>
                                     <th style="width:10%;">Type</th>
                                     <th style="width:15%;">Rating</th>
                                     <th style="width:15%;">Year</th>
                                     <th style="width:20%;">Description</th>
                                     <th style="width:15%;">Actions</th>
                                  </tr>
                               </thead>
                               <tbody>
                                  <?php
                                  // Get recent content from database (movies and books)
                                  $recentMovies = $db->query("
                                      SELECT m.*, COALESCE(AVG(r.rating), 0) as avg_rating, 'Movie' as content_type
                                      FROM movie m
                                      LEFT JOIN rate r ON m.id = r.movie_id
                                      GROUP BY m.id
                                      ORDER BY m.id DESC
                                      LIMIT 5
                                  ")->fetchAll(PDO::FETCH_ASSOC);
                                  
                                  foreach ($recentMovies as $item):
                                  ?>
                                  <tr>
                                     <td>
                                        <div class="media align-items-center">
                                           <div class="iq-movie">
                                              <a href="movies/movie_detail.php?id=<?php echo $item['id']; ?>"><img src="uploads/<?php echo htmlspecialchars($item['imgs']); ?>" class="img-border-radius avatar-40 img-fluid" alt="" style="object-fit: cover;"></a>
                                           </div>
                                           <div class="media-body text-white text-left ml-3">
                                              <p class="mb-0"><?php echo htmlspecialchars($item['nom']); ?></p>
                                              <small><?php echo htmlspecialchars($item['duree']); ?> min</small>
                                           </div>
                                        </div>
                                     </td>
                                     <td><span class="badge badge-primary">Movie</span></td>
                                     <td><i class="lar la-star mr-2"></i> <?php echo number_format($item['avg_rating'], 1); ?></td>
                                     <td><?php echo htmlspecialchars($item['Released']); ?></td>
                                     <td><?php echo htmlspecialchars(substr($item['DescF'], 0, 50)) . '...'; ?></td>
                                     <td>
                                        <a href="movies/movie_detail.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-primary"><i class="lar la-eye"></i></a>
                                        <a href="movies/edit_movie.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-warning"><i class="las la-edit"></i></a>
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
   <!-- Wrapper END -->
   <div class="rtl-box">
   <button type="button" class="btn btn-light rtl-btn">
         <svg xmlns="http://www.w3.org/2000/svg" width="30px" height="30px" viewBox="0 0 20 20" fill="white">
         <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
         </svg>
   </button>
   <div class="rtl-panel">
      <ul class="modes">
         <li class="dir-btn" data-mode="rtl" data-active="false"   data-value="ltr"><a href="#">LTR</a></li>
         <li class="dir-btn" data-mode="rtl" data-active="true"   data-value="rtl"><a href="#">RTL</a></li>
      </ul>
   </div>
</div>
   <!-- Footer -->
   <footer class="iq-footer">
      <div class="container-fluid">
         <div class="row">
            <div class="col-lg-6">
               <ul class="list-inline mb-0">
                  <li class="list-inline-item"><a href="privacy_policy.html">Privacy Policy</a></li>
                  <li class="list-inline-item"><a href="terms_of_service.html">Terms of Use</a></li>
               </ul>
            </div>
            <div class="col-lg-6 text-right">
               Copyright 2020 <a href="#">Streamtopia</a> All Rights Reserved.
            </div>
         </div>
      </div>
   </footer>
   <!-- Footer END -->
   <!-- Optional JavaScript -->
   <!-- jQuery first, then Popper.js, then Bootstrap JS -->
   <script src="assets/js/jquery.min.js"></script>
   <script src="assets/js/popper.min.js"></script>
   <script src="assets/js/bootstrap.min.js"></script>
   <script src="assets/js/jquery.dataTables.min.js"></script>
   <script src="assets/js/dataTables.bootstrap4.min.js"></script>
   <!-- Appear JavaScript -->
   <script src="assets/js/jquery.appear.js"></script>
   <!-- Countdown JavaScript -->
   <script src="assets/js/countdown.min.js"></script>
   <!-- Select2 JavaScript -->
   <script src="assets/js/select2.min.js"></script>
   <!-- Counterup JavaScript -->
   <script src="assets/js/waypoints.min.js"></script>
   <script src="assets/js/jquery.counterup.min.js"></script>
   <!-- Wow JavaScript -->
   <script src="assets/js/wow.min.js"></script>
   <!-- Slick JavaScript -->
   <script src="assets/js/slick.min.js"></script>
   <!-- Owl Carousel JavaScript -->
   <script src="assets/js/owl.carousel.min.js"></script>
   <!-- Magnific Popup JavaScript -->
   <script src="assets/js/jquery.magnific-popup.min.js"></script>
   <!-- Smooth Scrollbar JavaScript -->
   <script src="assets/js/smooth-scrollbar.js"></script>
   <!-- apex Custom JavaScript -->
   <script src="assets/js/apexcharts.js"></script>
   <!-- Chart Custom JavaScript -->
   <script src="assets/js/chart-custom.js"></script>
   <!-- Custom JavaScript -->
   <script src="assets/js/custom.js"></script>
<script src="assets/js/rtl.js"></script>
</body>

<!-- Mirrored from templates.iqonic.design/streamtopia/dashboard/html/theme/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 11 Apr 2023 15:49:48 GMT -->
</html>



