<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
$basePath = ($currentDir !== 'Admin') ? '../' : '';
?>
<!-- Sidebar  -->
<div class="iq-sidebar">
   <div class="iq-sidebar-logo d-flex justify-content-between">
      <a href="<?php echo $basePath; ?>index.php" class="header-logo">
         <img src="<?php echo $basePath; ?>assets/images/logo.png" class="img-fluid rounded-normal" alt="">
         <div class="logo-title">
            <span class="text-primary text-uppercase">Streamtopia</span>
         </div>
      </a>
      <div class="iq-menu-bt-sidebar">
         <div class="iq-menu-bt align-self-center">
            <i class="ri-menu-line" style="font-size: 28px; color: var(--iq-primary); cursor: pointer;"></i>
         </div>
      </div>
   </div>
   <div id="sidebar-scrollbar">
      <nav class="iq-sidebar-menu">
         <ul id="iq-sidebar-toggle" class="iq-menu">
            <li>
                <a href="<?php echo $basePath; ?>../Frontend/index.php" class="text-primary">
                    <i class="ri-arrow-right-line"></i><span>Visit Public Site</span>
                </a>
            </li>
            <li class="<?php echo ($currentPage == 'index.php') ? 'active active-menu' : ''; ?>">
                <a href="<?php echo $basePath; ?>index.php" class="iq-waves-effect">
                    <i class="las la-home iq-arrow-left"></i><span>Dashboard</span>
                </a>
            </li>

            <li class="iq-menu-title"><i class="ri-subtract-line"></i><span>IPTV Management</span></li>
            <?php 
                $isIptvActive = (strpos($currentPage, 'category') !== false || strpos($currentPage, 'Channel') !== false);
            ?>
            <li class="<?php echo $isIptvActive ? 'active active-menu' : ''; ?>">
               <a href="#iptv-management" class="iq-waves-effect <?php echo $isIptvActive ? '' : 'collapsed'; ?>" data-toggle="collapse" aria-expanded="<?php echo $isIptvActive ? 'true' : 'false'; ?>">
                  <i class="las la-tv"></i><span>IPTV Content</span><i class="ri-arrow-right-s-line iq-arrow-right"></i>
               </a>
               <ul id="iptv-management" class="iq-submenu collapse <?php echo $isIptvActive ? 'show' : ''; ?>" data-parent="#iq-sidebar-toggle">
                  <li class="<?php echo (strpos($currentPage, 'category') !== false) ? 'active' : ''; ?>"><a href="<?php echo $basePath; ?>iptv/category_list.php"><i class="las la-list-ul"></i>Categories</a></li>
                  <li class="<?php echo (strpos($currentPage, 'Channel') !== false) ? 'active' : ''; ?>"><a href="<?php echo $basePath; ?>iptv/Channel_list.php"><i class="las la-broadcast-tower"></i>Channels</a></li>
               </ul>
            </li>

            <li class="iq-menu-title"><i class="ri-subtract-line"></i><span>Cinema</span></li>
            <?php 
                $isMovieActive = (strpos($currentPage, 'movie') !== false || strpos($currentPage, 'actor') !== false || strpos($currentPage, 'genre') !== false);
            ?>
            <li class="<?php echo $isMovieActive ? 'active active-menu' : ''; ?>">
               <a href="#movie-management" class="iq-waves-effect <?php echo $isMovieActive ? '' : 'collapsed'; ?>" data-toggle="collapse" aria-expanded="<?php echo $isMovieActive ? 'true' : 'false'; ?>">
                  <i class="las la-film"></i><span>Movies & Cast</span><i class="ri-arrow-right-s-line iq-arrow-right"></i>
               </a>
               <ul id="movie-management" class="iq-submenu collapse <?php echo $isMovieActive ? 'show' : ''; ?>" data-parent="#iq-sidebar-toggle">
                  <li class="<?php echo (strpos($currentPage, 'movie') !== false) ? 'active' : ''; ?>"><a href="<?php echo $basePath; ?>movies/movie_list.php"><i class="las la-video"></i>Movies List</a></li>
                  <li class="<?php echo (strpos($currentPage, 'actor') !== false) ? 'active' : ''; ?>"><a href="<?php echo $basePath; ?>movies/actor_list.php"><i class="las la-users"></i>Actors Cast</a></li>
                  <li class="<?php echo (strpos($currentPage, 'genre') !== false) ? 'active' : ''; ?>"><a href="<?php echo $basePath; ?>movies/genre_list.php"><i class="las la-tags"></i>Genres / Types</a></li>
               </ul>
            </li>

            <li class="iq-menu-title"><i class="ri-subtract-line"></i><span>Library</span></li>
            <?php 
                $isBookActive = (strpos($currentPage, 'book') !== false || strpos($currentPage, 'writer') !== false || strpos($currentPage, 'type') !== false);
            ?>
            <li class="<?php echo $isBookActive ? 'active active-menu' : ''; ?>">
               <a href="#book-management" class="iq-waves-effect <?php echo $isBookActive ? '' : 'collapsed'; ?>" data-toggle="collapse" aria-expanded="<?php echo $isBookActive ? 'true' : 'false'; ?>">
                  <i class="las la-book"></i><span>Audio Books</span><i class="ri-arrow-right-s-line iq-arrow-right"></i>
               </a>
               <ul id="book-management" class="iq-submenu collapse <?php echo $isBookActive ? 'show' : ''; ?>" data-parent="#iq-sidebar-toggle">
                  <li class="<?php echo (strpos($currentPage, 'book') !== false) ? 'active' : ''; ?>"><a href="<?php echo $basePath; ?>books/book_list.php"><i class="las la-book-open"></i>Books Library</a></li>
                  <li class="<?php echo (strpos($currentPage, 'writer') !== false) ? 'active' : ''; ?>"><a href="<?php echo $basePath; ?>books/writer_list.php"><i class="las la-feather-alt"></i>Writers/Authors</a></li>
                  <li class="<?php echo (strpos($currentPage, 'type') !== false) ? 'active' : ''; ?>"><a href="<?php echo $basePath; ?>books/type_list.php"><i class="las la-shapes"></i>Book Categories</a></li>
               </ul>
            </li>
            <li class="iq-menu-title"><i class="ri-subtract-line"></i><span>Users</span></li>
            <li class="<?php echo ($currentDir == 'user') ? 'active active-menu' : ''; ?>">
               <a href="<?php echo $basePath; ?>user/user_list.php" class="iq-waves-effect">
                  <i class="las la-users-cog"></i><span>User Management</span>
               </a>
            </li>
         </ul>
      </nav>
   </div>
</div>



