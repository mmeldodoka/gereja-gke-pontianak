<?php
 require "db.php";
 require "tgl.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Jika ID tidak valid, tampilkan pesan 404
if ($id <= 0) {
    header("HTTP/1.1 404 Not Found");
    echo '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>404 - Halaman Tidak Ditemukan</title>
        <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
        <style>
            .error-container {
                margin-top: 10%;
                text-align: center;
            }
            .error-icon {
                font-size: 100px;
                color: #dc3545;
            }
            .btn-back-home {
                margin-top: 20px;
            }
        </style>
    </head>
    <body>
        <div class="container error-container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <i class="error-icon fas fa-exclamation-triangle"></i>
                    <h1 class="display-4 text-danger">404 - Halaman Tidak Ditemukan</h1>
                    <p class="lead">Halaman yang Anda cari tidak tersedia. Silakan periksa URL atau kembali ke beranda.</p>
                    <a href="index.php" class="btn btn-primary btn-back-home">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
        <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.4.4/dist/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    </body>
    </html>';
    exit;
          }
   
 $result =  mysqli_query($db, "SELECT * FROM tbl_kegiatan  WHERE id_kegiatan= $id ");
 $result2 =  mysqli_query($db, "SELECT * FROM tbl_kegiatan  WHERE id_kegiatan != $id  LIMIT 5 ");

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


    <!-- Single Sermon Post -->
    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
    <section class="kegiatan-single py-4">
      <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
          <div class="sermon-header mb-4">
            <h1 style="color:#1a3c6e;"><b><?= $row['judul_kegiatan'];?></b></h1>
            <div class="mt-4">
             <p><a style="text-decoration: none;" href="index.php">Home>></a> <a style="text-decoration: none;" href="kegiatan_gereja.php">kegiatan>></a> <a style="text-decoration: none;" href="#"><?= $row['judul_kegiatan'];?></a></p>
            <hr>
            </div>
            <div class="sermon-meta my-3">
             
              <?php $tanggal_indo = !empty($row['tanggal_kegiatan']) ? tanggalIndonesia($row['tanggal_kegiatan']) : '';?>
              <span class="sermon-date mr-3"><i class="far fa-calendar-alt"></i>  <?= $tanggal_indo;?></span>
   
            </div>
          </div>
          
          <div class="sermon-image-container mb-4">
            <img 
            src="imgbaru/<?= $row['gambar_kegiatan']; ?>"  
            alt="Kuasa Doa" class="img-fluid rounded">
          </div>
          
          <div class="sermon-content">
          <p>  <?= $row['isi_kegiatan'];?></p>
          <br>

          </div>
          
          <!-- Social Share Buttons -->

        </div>
        <?php endwhile; ?>
        
        <!-- Sidebar -->
        <div class="col-lg-4 mt-5 mt-lg-0">

          
          <!-- Related Sermons -->
          <div class="card mb-4">
         
            <div class="card-body">
            <?php while ($row2 = mysqli_fetch_assoc($result2)) : ?>
              <div class="related-sermon mb-3">
                <div class="row">
               
                  <div class="col-4">
                    <img 
                    style="border-radius: 10px;" 
                    src="imgbaru/<?= $row2['gambar_kegiatan']; ?>"  
                    alt="Related Sermon" 
                    class="img-fluid">
                  </div>
                  <div class="col-8">
                    <h6>
                      <a href="single-kegiatan.php?id=<?= $row2['id_kegiatan'];?>"> 
                        <?= $row2['judul_kegiatan'];?>
                 
                      <p style="color: black;" ><small><i><?= substr( $row2['isi_kegiatan'], 0, 70) . '...'; ?></i></small></p>      </a>
                    </h6>
                    <?php $tanggal_indo = !empty($row2['tanggal_kegiatan']) ? tanggalIndonesia($row2['tanggal_kegiatan']) : '';?>
                    <small> <?= $tanggal_indo;?> </small>

                
                  </div>
                </div>
              </div>
              
              <?php endwhile; ?>

            </div>
          </div>
          
          <!-- Categories -->

        </div>
      </div>
    </section>

    <!-- Previous/Next Navigation -->


    <blockquote class="blockquote">
             <small>   <footer class="blockquote-footer">by Admin Gereja</footer></small>
              </blockquote>
  </div>
  
  <br><br>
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