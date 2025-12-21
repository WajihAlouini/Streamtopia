<!DOCTYPE html>
<html lang="en">
<?php
session_start();
require '../config/forum_db_connection.php'; // Adjusted config path

$title = isset($_GET['title']) ? $_GET['title'] : '';

if (empty($title)) {
    header('Location: index.php'); // Redirect to updated index
    exit;
}

// Get forum post
$stmt = $pdo->prepare("SELECT * FROM forum WHERE title = :title");
$stmt->execute(['title' => $title]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    header('Location: index.php'); // Redirect to updated index
    exit;
}

$id_forum = $post['id'];

// Handle comment update
if (isset($_POST['update_comment'])) {
    $comment_id = $_POST['comment_id'];
    $new_comment = $_POST['new_comment'];
    
    $stmt = $pdo->prepare("UPDATE reponses SET rep = :new_comment WHERE id = :comment_id");
    $stmt->execute(['new_comment' => $new_comment, 'comment_id' => $comment_id]);
    header("Location: view_post.php?title=" . urlencode($title)); // Adjusted redirect
    exit;
}

// Handle comment delete
if (isset($_POST['delete_comment'])) {
    $comment_id = $_POST['comment_id'];
    
    $stmt = $pdo->prepare("DELETE FROM reponses WHERE id = :comment_id");
    $stmt->execute(['comment_id' => $comment_id]);
    header("Location: view_post.php?title=" . urlencode($title)); // Adjusted redirect
    exit;
}

// Retrieve comments
$stmt = $pdo->prepare("SELECT * FROM reponses WHERE id_forum = :id_forum ORDER BY id DESC");
$stmt->execute(['id_forum' => $id_forum]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<head>
    <meta charset="utf-8">
    <meta name="keywords" content="Streamtopia, Forum, Community" />
    <meta name="description" content="Streamtopia - Join the conversation on <?php echo htmlspecialchars($post['title']); ?>." />
    <meta name="author" content="Streamtopia Team" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo htmlspecialchars($post['title']); ?> - Streamtopia Forum</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="../assets/images/favicon.png">
    <!-- CSS bootstrap-->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <!--  Style -->
    <link rel="stylesheet" href="../assets/css/style.css" />
    <!--  Responsive -->
    <link rel="stylesheet" href="../assets/css/responsive.css" />
    <style>
        .post-card {
            background: linear-gradient(135deg, #1a1a1a 0%, #252525 100%);
            border: 1px solid #333;
            padding: 40px;
            margin-bottom: 40px;
            border-radius: 12px;
            position: relative;
            overflow: hidden;
        }
        
        .post-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: #e50914;
        }
        
        .post-title {
            color: #fff;
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
        }
        
        .post-meta-container {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #333;
        }
        
        .author-avatar {
            width: 50px;
            height: 50px;
            background: #e50914;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            margin-right: 15px;
            font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(229, 9, 20, 0.3);
        }
        
        .author-info h5 {
            margin: 0;
            color: #fff;
            font-size: 1rem;
        }
        
        .post-date {
            color: #777;
            font-size: 0.85rem;
        }
        
        .post-description {
            color: #ccc;
            font-size: 1.15rem;
            line-height: 1.8;
            background: rgba(255,255,255,0.03);
            padding: 25px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.05);
        }
        
        .comment-card {
            background-color: #1a1a1a;
            border: 1px solid #333;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 10px;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        
        .comment-card:hover {
            border-color: #e50914;
            box-shadow: 0 8px 16px rgba(0,0,0,0.4);
            transform: translateY(-3px);
        }
        
        .comment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .comment-author {
            display: flex;
            align-items: center;
            color: #e50914;
            font-weight: 700;
        }
        
        .comment-author i {
            font-size: 1.4rem;
            margin-right: 10px;
        }
        
        .comment-text {
            color: #b0b0b0;
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 0;
        }
        
        .comment-actions {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            opacity: 0.6;
            transition: opacity 0.3s ease;
        }
        
        .comment-card:hover .comment-actions {
            opacity: 1;
        }
        
        .btn-action {
            background: transparent;
            border: 1px solid #444;
            color: #888;
            padding: 5px 15px;
            border-radius: 4px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }
        
        .btn-action:hover {
            border-color: #e50914;
            color: #e50914;
        }
        
        .sidebar-card {
            background: #1a1a1a;
            border-radius: 12px;
            border: 1px solid #333;
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .sidebar-card h3 {
            color: #fff;
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #333;
        }

        .comment-textarea {
            background-color: #0f0f0f !important;
            border: 1px solid #333 !important;
            color: #fff !important;
            padding: 20px !important;
            border-radius: 8px !important;
        }
        
        .comment-textarea:focus {
            border-color: #e50914 !important;
            box-shadow: 0 0 10px rgba(229, 9, 20, 0.2) !important;
        }

        .section-title {
            color: #fff;
            font-size: 1.8rem;
            font-weight: 700;
            margin: 40px 0 25px;
            display: flex;
            align-items: center;
        }
        
        .section-title span {
            color: #e50914;
            margin-left: 10px;
            font-size: 1.2rem;
            font-weight: 400;
        }

        .edit-form {
            display: none;
            margin-top: 15px;
        }
        
        .edit-form input[type="text"] {
            background-color: #2a2a2a;
            border: 1px solid #444;
            color: #fff;
            padding: 10px;
            width: 100%;
            border-radius: 4px;
            margin-bottom: 10px;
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
                                            <a href="../iptv/channels.php?id=9">IPTV</a>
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
                            <h1>Forum Discussion</h1>
                        </div>
                        <div class="gen-breadcrumb-container">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="../index.php"><i class="fas fa-home mr-2"></i>Home</a></li>
                                <li class="breadcrumb-item"><a href="index.php">Forum</a></li>
                                <li class="breadcrumb-item active"><?php echo htmlspecialchars($post['title']); ?></li>
                            </ol>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->

    <!-- Post Section -->
    <section class="gen-section-padding-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Main Post -->
                    <div class="post-card">
                        <div class="post-meta-container">
                            <div class="author-avatar">
                                <?php echo strtoupper(substr($post['username'], 0, 1)); ?>
                            </div>
                            <div class="author-info">
                                <h5><?php echo htmlspecialchars($post['username']); ?></h5>
                                <span class="post-date">Community Member • Thread Author</span>
                            </div>
                        </div>
                        <h1 class="post-title"><?php echo htmlspecialchars($post['title']); ?></h1>
                        <div class="post-description">
                            <?php echo nl2br(htmlspecialchars($post['descrep'])); ?>
                        </div>
                    </div>

                    <!-- Comments Section -->
                    <h2 class="section-title">
                        Discussion <span>(<?php echo count($comments); ?> Replies)</span>
                    </h2>
                    
                    <?php if (empty($comments)): ?>
                        <div class="text-center py-5" style="border: 1px dashed #333; border-radius: 12px; background: #1a1a1a;">
                            <i class="far fa-comment-dots fa-3x mb-3 text-muted"></i>
                            <p class="text-muted">No replies yet. Start the conversation!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($comments as $comment): ?>
                        <div class="comment-card">
                            <div class="comment-header">
                                <div class="comment-author">
                                    <i class="fas fa-user-circle"></i>
                                    <?php echo htmlspecialchars($comment['username']); ?>
                                </div>
                                <span class="post-date">Posted on <?php echo date('M d, Y'); ?></span>
                            </div>
                            
                            <div class="comment-body">
                                <div class="comment-text" id="comment-text-<?php echo $comment['id']; ?>">
                                    <?php echo nl2br(htmlspecialchars($comment['rep'])); ?>
                                </div>
                                
                                <!-- Edit Form -->
                                <div class="edit-form" id="edit-form-<?php echo $comment['id']; ?>">
                                    <form method="POST">
                                        <input type="hidden" name="comment_id" value="<?php echo $comment['id']; ?>">
                                        <textarea name="new_comment" class="form-control comment-textarea mb-3"><?php echo htmlspecialchars($comment['rep']); ?></textarea>
                                        <div class="d-flex">
                                            <button type="submit" name="update_comment" class="gen-button small mr-2">
                                                <div class="gen-button-block">
                                                    <span class="gen-button-text">Save Changes</span>
                                                </div>
                                            </button>
                                            <button type="button" class="gen-button small" style="background: #333;" onclick="toggleEdit(<?php echo $comment['id']; ?>)">
                                                <div class="gen-button-block">
                                                    <span class="gen-button-text">Cancel</span>
                                                </div>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <?php if (isset($_SESSION['username']) && ($_SESSION['username'] == $comment['username'])): ?>
                                <div class="comment-actions">
                                    <button class="btn-action" onclick="toggleEdit(<?php echo $comment['id']; ?>)">
                                        <i class="fas fa-pencil-alt mr-1"></i> Edit
                                    </button>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Permanently delete this comment?');">
                                        <input type="hidden" name="comment_id" value="<?php echo $comment['id']; ?>">
                                        <button type="submit" name="delete_comment" class="btn-action">
                                            <i class="fas fa-trash-alt mr-1"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Sidebar - Add Comment Form -->
                <div class="col-lg-4">
                    <div class="sidebar-card">
                        <h3><i class="fas fa-reply-all mr-2" style="color: #e50914;"></i> Participation</h3>
                        <?php if(isset($_SESSION['username'])): ?>
                            <form action="add_reply.php" method="POST">
                                <input type="hidden" name="forum_id" value="<?php echo $id_forum; ?>">
                                <input type="hidden" name="title" value="<?php echo htmlspecialchars($title); ?>">
                                <textarea name="comment" class="form-control comment-textarea" placeholder="Share your thoughts on this topic..." required rows="5"></textarea>
                                <button type="submit" class="gen-button mt-4 w-100">
                                    <div class="gen-button-block">
                                        <span class="gen-button-line-left"></span>
                                        <span class="gen-button-text"><i class="fas fa-paper-plane mr-2"></i> Post Reply</span>
                                    </div>
                                </button>
                            </form>
                        <?php else: ?>
                            <div class="text-center p-4" style="background: rgba(229, 9, 20, 0.05); border: 1px solid rgba(229, 9, 20, 0.2); border-radius: 8px;">
                                <p class="mb-3">Join the community to participate in this discussion.</p>
                                <a href="../auth/login.html" class="gen-button small">Sign In</a>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="sidebar-card">
                        <h3><i class="fas fa-info-circle mr-2" style="color: #e50914;"></i> Thread Stats</h3>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Status:</span>
                            <span class="badge badge-success">Open</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Created:</span>
                            <span class="text-white"><?php echo date('M d, Y'); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-0">
                            <span class="text-muted">Replies:</span>
                            <span class="text-white"><?php echo count($comments); ?></span>
                        </div>
                    </div>

                    <div>
                        <a href="index.php" class="gen-button p-2 text-center w-100" style="background: #111; border: 1px solid #333;">
                            <i class="fas fa-chevron-left mr-2"></i> All Discussions
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Post Section End -->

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
                            <span class="gen-copyright"><a target="_blank" href="#">Copyright <?php echo date('Y'); ?> Streamtopia All Rights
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
    
    <script>
        function toggleEdit(commentId) {
            const editForm = document.getElementById('edit-form-' + commentId);
            const commentText = document.getElementById('comment-text-' + commentId);
            
            if (editForm.style.display === 'none' || editForm.style.display === '') {
                editForm.style.display = 'block';
                commentText.style.display = 'none';
            } else {
                editForm.style.display = 'none';
                commentText.style.display = 'block';
            }
        }
    </script>
</body>
</html>

