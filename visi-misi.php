<?php
  require "db.php";
  require "tgl.php";
  $kosong=false;
  $isi=false;
  $result =  mysqli_query($db, "SELECT * FROM tbl_tentanggereja");
  $row =mysqli_num_rows($result);
  if($row==0){
    $kosong=true;
  }else{
    $isi =true;
  }

?>
<!DOCTYPE html>
<html lang="id">

<!-- head -->
<?php require "components/head.php" ?>
<!-- akhir head -->
<body>

<!-- Navbar -->
<?php require "components/navbar.php" ?>
  <div class="container">
    <!-- Breadcrumb -->
    <div class="mt-4">
      <p><a style="text-decoration: none;" href="index.php">Home>></a> <a style="text-decoration: none;" href="#">Visi & Misi</a></p>
      <hr>
    </div>

    <!-- Vision & Mission Section -->
    <section class="vision-mission py-4">
      <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
          <div class="page-header mb-4">
            <h1 style="color:#1a3c6e;"><b>Visi & Misi Gereja</b></h1>
          </div>
          
          <div class="featured-image mb-4">
            <img src="/pages/img/home4 - Copy.jpeg" 
            alt="Gereja Kami" class="img-fluid rounded">
          </div>
          <?php if($kosong): ?>
          <blockquote class="blockquote bg-light p-4 border-left border-primary" style="border-left-width: 5px !important;">
                <p class="mb-0">"Data Visi-Misi Belum Tersedia"</p>
          </blockquote>
          <?php endif; ?>


          <?php if($isi): ?>
          <blockquote class="blockquote bg-light p-4 border-left border-primary" style="border-left-width: 5px !important;">
          <?php foreach($result as $data): ?>
                <p class="mb-0"><?= $data['isi_tentanggereja'] ?></p>

           <?php endforeach; ?>
          </blockquote>
          <?php endif; ?>
        </div>
        
        <!-- Sidebar -->

      </div>
    </section>
  </div>
  <!-- footer -->
<?php require "components/footer.php" ?>
<!-- akhir foooter -->
</body>
<!-- Bootstrap 4 JavaScript dan dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.min.js"></script>
<!-- Font Awesome for icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</html>