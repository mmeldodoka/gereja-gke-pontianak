
<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav id="navsatu" class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">


  
<a class="navbar-brand" href="#">Halaman Admin Gereja </a>

<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
  <span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="navbarNav">
  <ul id="kodingnav" class="navbar-nav mr-auto ">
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
    <?php if(isset($rubahadmin)):?>
      <li style="display: none;" class="nav-item">
          <a style="color: #FF7F3E;" class="nav-link" href="ubahpasswordadmin.php">
            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            Ganti Password
          </a>
        </li>
      <?php else:?>
        <li class="nav-item">
          <a style="color: #FF7F3E;" class="nav-link" href="ubahpasswordadmin.php">
            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            Ganti Password
          </a>
        </li>
        <?php endif;?>
   
  </ul>
  <ul class="navbar-nav">
  <li class="nav-item">
      <button type="button" class="btn btn-danger mt-3 mb-3 keluar"><a style="text-decoration: none; list-style-type: none; color: white; " href="hapusdestroy.php">Logout</a></button>
    </li>
  </ul>
</div>
</nav>
  
<script>
      document.addEventListener("DOMContentLoaded", function() {
        let tombolHapus = document.querySelectorAll('.keluar');

        tombolHapus.forEach(function(tombol) {
          tombol.addEventListener("click", function(event) {
            event.preventDefault(); // Mencegah aksi default link

            Swal.fire({
              title: "Yakin Ingin Keluar?",
              text: "Proses Keluar Dari Dashboard Admin!",
              icon: "warning",
              showCancelButton: true,
              confirmButtonColor: "#3085d6",
              cancelButtonColor: "#d33",
              confirmButtonText: "Ya!"
            }).then((result) => {
              if (result.isConfirmed) {
                // Mengarahkan ke URL setelah konfirmasi
                window.location.href = "../dashboard/hapusdestroy.php";
              }
            });
          });
        });
      });
    </script>
       