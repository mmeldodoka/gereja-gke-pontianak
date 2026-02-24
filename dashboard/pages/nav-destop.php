<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
 <style>


 </style>

<nav class="col-md-2 d-none d-md-block bg-light sidebar">
  <div class="sidebar-sticky">
    <br>
    <ul class="nav flex-column">
      <li class="nav-item">
        <a class="nav-link <?php if($current_page == 'index.php') echo 'active text-success '; ?>" href="index.php">Kelola Tentang Gereja</a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?php if($current_page == 'berita.php') echo 'active text-success'; ?>" href="berita.php">Kelola Berita Gereja</a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?php if($current_page == 'khotbah.php') echo 'active text-success'; ?>" href="khotbah.php">Kelola Khotbah Gereja</a>
       
      </li>
      <li class="nav-item">
              <a class="nav-link <?php if($current_page == 'kegiatan.php') echo 'active text-success'; ?>" href="kegiatan.php">Kelola Kegiatan Gereja</a>
              
            </li>
          </ul>
          <?php if(isset($rubahadmin)):?>
          <ul style="display: none;" class="nav flex-column mb-2">
          <li class="nav-item">
              <a style="color: #FF7F3E;" class="nav-link" href="ubahpasswordadmin.php">
                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                Ganti Password
              </a>
            </li>
          </ul>
          <?php else:?>
            <ul class="nav flex-column mb-2">
          <li class="nav-item">
              <a style="color: #FF7F3E;" class="nav-link" href="ubahpasswordadmin.php">
                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                Ganti Password
              </a>
            </li>
          </ul>
            <?php endif;?>

        </div>
      </nav>
