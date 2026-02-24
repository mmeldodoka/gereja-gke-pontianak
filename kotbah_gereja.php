<?php
 require "db.php";
 require "tgl.php";
 
 $result = mysqli_query($db, "SELECT * FROM tbl_khotbah ORDER BY tanggal_khotbah DESC");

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
       
        <h1 class="hero-title">Khotbah</h1>
        <p class="hero-description">Temukan inspirasi dan pelajaran rohani melalui khotbah-khotbah kami.</p>
      </div>
    </div>

    <!-- Filters -->
    <br><br><br>
    <div>
      <h3 style="color:#1a3c6e;" ><b>Lihat Khotbah</b></h3>
      <p><a style="text-decoration: none;" href="index.php">Home>></a> <a style="text-decoration: none;" href="#">Khotbah</a></p>
      <hr>
    </div>

    
    <!-- News Section -->
    <section  class="khotbah-sectionj py-5">
    <div class="container">
    
        
        <div   class="row ">
 <?php while($row= mysqli_fetch_assoc($result)) : ?>
            <!-- Sermon Card 1 -->
            <div class="col-lg-6 col-md-6 mb-4">
                <div class="sermon-card">
                    <div class="sermon-image-container">
                        <img 
                        src="imgbaru/<?= $row['gambar_khotbah']; ?>" 
                        alt="Kuasa Doa" class="sermon-image">
                        
                    </div>
                    <div class="sermon-content">
                        <div class="sermon-meta">
                            <span class="sermon-speaker"><i class="fas fa-user"></i> Pdt. <?= $row['nama_pdt'];?></span>
                            <?php $tanggal_indo = !empty($row['tanggal_khotbah']) ? tanggalIndonesia($row['tanggal_khotbah']) : '';?>
                            
                            <span class="sermon-date"><i class="far fa-calendar-alt"></i> <?= $tanggal_indo;?></span>
                        </div>
                        <h3 class="sermon-title"><?= $row['judul_khotbah'];?></h3>
                        <p class="sermon-excerpt"><?= substr( $row['isi_khotbah'], 0, 150) . '...'; ?> </p>
                        <div class="card-footer">
                            <a href="single-khotbah.php?id=<?= $row['id_khotbah'];?>" class="read-more">Baca selengkapnya <span>→</span></a>
                        </div>
                    </div>

                </div>
            </div>
    <?php endwhile;?>
            
  

        </div>
        
        <!-- <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="#" class="btn btn-primary btn-lg">Lihat Semua Khotbah</a>
            </div>
        </div> -->
    </div>
</section>

    <!-- akhir -->

  </div>
  <!-- footer -->
<?php require "components/footer.php" ?>
<!-- akhir foooter -->
</body>
<!-- Bootstrap 4 JavaScript dan dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.min.js"></script>
</html>