<?php
 require "db.php";
 require "tgl.php";
 
 $result =  mysqli_query($db, "SELECT * FROM tbl_kegiatan ");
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
    <!-- Hero Section -->
    <div class="hero-section">
      <div class="hero-content">

        <h1 class="hero-title">Kegiatan Gereja</h1>
        <p class="hero-description">Informasi terkini tentang kegiatan, perayaan, dan pelayanan Gereja. Temukan inspirasi dan tetap terhubung dengan komunitas iman kita.</p>
      </div>
    </div>

    <!-- Filters -->

      <!-- Filters -->
      <br><br><br>
    <div>
      <h3 style="color:#1a3c6e;" ><b>Lihat kegiatan</b></h3>
      <p><a style="text-decoration: none;" href="index.php">Home>></a> <a style="text-decoration: none;" href="#">kegiatan Gereja</a></p>
      <hr>
    </div>
    <br>

    <!-- News Section -->
    <div class="container">
      <div   class="row ">
      <?php while($row= mysqli_fetch_assoc($result)) : ?>
        <div class="col-lg-6 col-md-6 mb-4">
                <div class="sermon-card">
                    <div class="sermon-image-container">
                        <img 
                        src="imgbaru/<?= $row['gambar_kegiatan']; ?>" 
                        alt="Kuasa Doa" 
                        class="sermon-image">
                        
                    </div>
                    <div class="sermon-content">
                        <div class="sermon-meta">
                        <?php $tanggal_indo = !empty($row['tanggal_kegiatan']) ? tanggalIndonesia($row['tanggal_kegiatan']) : '';?>
                            <span class="sermon-date"><i class="far fa-calendar-alt"></i> <?= $tanggal_indo;?></span>
                        </div>
                        <h3 class="sermon-title"><?= $row['judul_kegiatan']; ?></h3>
                        <p class="sermon-excerpt"><?= substr( $row['isi_kegiatan'], 0, 150) . '...'; ?></p>
                        <div class="card-footer">
                            <a href="single-kegiatan.php?id=<?= $row['id_kegiatan'];?>" class="read-more">Baca selengkapnya <span>→</span></a>
                        </div>
                    </div>
                </div>
            </div>
            
        <?php endwhile; ?>

       
    </div>
  </div>
  </div>
  <br><br><br>
  <!-- footer -->
<?php require "components/footer.php" ?>
<!-- akhir foooter -->
</body>
<!-- Bootstrap 4 JavaScript dan dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.min.js"></script>
</html>