<?php
 require "db.php";
 require "tgl.php";
 
 $result_berita = mysqli_query($db, "SELECT * FROM tbl_berita ORDER BY tanggal_berita DESC LIMIT 2");
 $result_kegiatan =  mysqli_query($db, "SELECT * FROM tbl_kegiatan ORDER BY tanggal_kegiatan DESC LIMIT 1");

?>


<!DOCTYPE html>
<html lang="id">
<!-- head -->
<?php require "components/head.php" ?>
<!-- akhir head -->
<body>

<!-- Navbar -->
<?php require "components/navbar.php" ?>

<!-- Carousel -->
<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel" data-interval="5000">
    <!-- <ol class="carousel-indicators">
        <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
        <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
        <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
    </ol> -->
    <div class="carousel-inner">

     <!--<div class="carousel-item active" style="background-image: url('pages/img/55.jpg')">-->
     <!--   </div>-->
        
        
     <div class="carousel-item active custom-bg"  >
        <div class="overlay">

        </div>
     </div>
    </div>
    <!-- <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev"> -->
        <!-- <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
    </a> -->
</div>


<!-- Theme Section -->
<section class="theme-section">
    <div data-aos="fade-up" class="container">
       
        <h1>"Hiduplah Sebagai Anak Terang Yang Membuahkan Kebaikan, Keadilan dan  Kebenaran." <br><small>(Bdk.Ef.5:8b-9)</small></h1>
        
        <!-- <div style=" position: relative; z-index: 19981;" class="theme-verse">
            "Dengan tetap berpegang pada kebenaran di dalam kasih kita bertumbuh di dalam segala hal ke arah Dia, Kristus, yang adalah Kepala." - Efesus 4:15
        </div> -->
    </div>
    <div  id="cdefghijklmABCDEFGHIJKLMNOPQRSTUVWXYZabnopqrstuvwxyz0123456789!@#$%^">

</div>
</section>


<!-- Jadwal Gereja Section -->
<section class="jadwal-section py-5 ">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
            <script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs" type="module"></script>
            <h2 class="section-title">JADWAL RUTIN GEREJA</h2>
            <div style="display: flex; align-items:center; justify-content:center;" >
            <dotlottie-player src="https://lottie.host/6f76207b-398b-46f7-a233-568af03c4ae2/Syzr8mDA1R.lottie" background="transparent" speed="0.7" style="width: 300px; height: 300px" loop autoplay></dotlottie-player>
            </div>
                <div class="section-divider"></div>
            </div>
        </div>
        
        <div class="row">
            <!-- Ibadah Minggu -->
            <div data-aos="fade-down" class="col-md-4 mb-4">
                <div class="jadwal-card">
                    <div class="jadwal-icon">
                        <i class="fas fa-church"></i>
                    </div>
                    <h3> Minggu</h3>
                    <ul class="jadwal-list">
                        <li>
                            <span class="jadwal-time">07:30 WIB</span>
                            <span class="jadwal-desc">Ibadah</span>
                            <div class="jadwal-location mt-3">
                            <i class="fas fa-map-marker-alt"></i>Pos Pelayanan PKB Cahaya Baru Ampera
                           </div>
                        </li>
                        <li>
                            <span class="jadwal-time">09:00 WIB</span>
                            <span class="jadwal-desc">Ibadah Pagi </span>
                            <div class="jadwal-location mt-3">
                            <i class="fas fa-map-marker-alt"></i> Pintu Elok Pontianak
                           </div>
                        </li>
                        <li>
                        <span class="jadwal-time">17:00 WIB</span>
                        <span class="jadwal-desc">Ibadah Sore </span>
                        <div class="jadwal-location mt-3">
                            <i class="fas fa-map-marker-alt"></i> Pintu Elok Pontianak
                           </div>
                        </li>
                        <li>
                        <span class="jadwal-time">09:00 WIB</span>
                        <span class="jadwal-desc">Ibadah SPA (Seksi Pelayanan Anak)  </span>
                        <div class="jadwal-location mt-3">
                            <i class="fas fa-map-marker-alt"></i>Pintu Elok Pontianak
                           </div>
                        </li>
                        <li>
                        <span class="jadwal-time">11:00 WIB</span>
                        <span class="jadwal-desc">Katekisasi Sidi   </span>
                        <div class="jadwal-location mt-3">
                            <i class="fas fa-map-marker-alt"></i>Pintu Elok Pontianak
                           </div>
                        </li>
                    </ul>
                    <!-- <div class="jadwal-location">
                        <i class="fas fa-map-marker-alt"></i> Gedung Utama
                    </div> -->
                </div>
            </div>
            
            <!-- Sekolah Minggu -->
            <div data-aos="fade-down" class="col-md-4 mb-4">
                <div class="jadwal-card">
                    <div class="jadwal-icon">
                      <i class="fas fa-church"></i>
                    </div>
                    <h3> Jumat</h3>
                    <ul class="jadwal-list">
                        <li>
                            <span class="jadwal-time">19:00 WIB</span>
                            <span class="jadwal-desc">Ibadah jumat Seksi Pelayanan Pemuda </span>
                        </li>
                  
                    </ul>
                    <!-- <div class="jadwal-location">
                        <i class="fas fa-map-marker-alt"></i> Ruang Sekolah Minggu
                    </div> -->
                </div>
            </div>
            
            <!-- Kegiatan Mingguan -->
            <div data-aos="fade-down" class="col-md-4 mb-4">
                <div class="jadwal-card">
                    <div class="jadwal-icon">
                    <i class="fas fa-church"></i>
                    </div>
                    <h3>Kamis </h3>
                    <ul class="jadwal-list">
                        <li>
                            <span class="jadwal-time">18:00 WIB</span>
                            <span class="jadwal-desc">Ibadah SPPER (Seksi Pelayanan Perempuan) </span>
                         
                            <div class="jadwal-location mt-3">
                            <i class="fas fa-map-marker-alt"></i> Aula Antiokia GKE Pintu Elok
                           </div>
                        </li>
                        <li>
                            <span class="jadwal-time">18:00 WIB</span>
                            <span class="jadwal-desc">Ibadah SPB kamis (Seksi Pelayanan Bapak-bapak) </span>
                            <div class="jadwal-location mt-3">
                            <i class="fas fa-map-marker-alt"></i> Gereja GKE Pintu Elok
                           </div>
                        </li>

                    </ul>
                    <!-- <div class="jadwal-location">
                        <i class="fas fa-map-marker-alt"></i> Ruang Serbaguna
                    </div> -->
                </div>
            </div>
        </div>
        
  
    </div>
</section>
<!-- akhir jadal -->

<!-- Church berita dan kegitan Section -->
<section   class="berita-section py-5 bg-light">
    <div class="container">
        <hr>
        <div class="row">
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        
                        <h2 class="section-title">BERITA GEREJA</h2>
                        <!-- <button><a href="/dashboard/ubahpasswordadmin.php">login</a></button> -->
                        <div class="section-divider"></div>
                    </div>
                </div>
                
                <div data-aos="fade-right" class="row">
                    <!-- News Card 1 -->
                    <?php while($row_berita= mysqli_fetch_assoc($result_berita)) : ?>
                    <div class="col-md-6 mb-4">
                        <div class="news-card">
                            <div class="news-image-container">
                                <img 
                                src="imgbaru/<?= $row_berita['gambar_berita']; ?>"  alt="Perayaan Paskah" class="news-image">
                                <?php $tanggal_indo = !empty($row_berita['tanggal_berita']) ? tanggalIndonesia($row_berita['tanggal_berita']) : '';?>
                                <div class="news-date">
                                   
                                    <span class="month"><?=  $tanggal_indo; ?></span>
                                </div>
                            </div>
                            <div class="news-content">
                                <h3 class="news-title"><?= $row_berita['judul_berita']; ?></h3>
                                <p class="news-excerpt"><?= substr( $row_berita['isi_berita'], 0, 150) . '...'; ?></p>
                                <a  href="single-berita.php?id=<?= $row_berita['id_berita'];?>" class="news-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    
                    <?php endwhile; ?>
            
                </div>
                
                <div class="row mt-4">
                    <div class="col-12 text-center">
                        <a href="berita_gereja.php" class="btn btn-primary btn-lg">Lihat Semua Berita</a>
                    </div>
                </div>
            </div>
          
            <!-- Church Activities Section -->
            <div  class="col-lg-4 mt-5">
                
            <div class="activities-sidebarj mt-5 container">
                    <div class="sidebar-header">
                        <h2 class="sidebar-title">KEGIATAN GEREJA</h2>
                        <div class="sidebar-divider"></div>
                    </div>
                    <section data-aos="fade-up" >
                    <!-- Activity 1 -->
                    <?php while($row_kegiatan= mysqli_fetch_assoc($result_kegiatan)) : ?>
                    <div class="activity-card">
 
                        <div class="activity-content">
                            <h3 class="activity-title"> <?= substr( $row_kegiatan['judul_kegiatan'], 0, 30) . '...'; ?></h3>
                          
                            <div class="activity-location"><i class="fas fa-map-marker-alt"></i> <?= substr( $row_kegiatan['isi_kegiatan'], 0, 90) . '...'; ?></div>
                        </div>
                        <a style="text-decoration: none; list-style-type:none;" href="single-kegiatan.php?id=<?= $row_kegiatan['id_kegiatan']; ?>">
                        <div class="activity-date">
                  
                            <span class="activity-day">Lihat</span>
                            <span class="activity-month">Kegiatan</span>
                          
                        </div>
                        </a>
                    </div>
                    <?php endwhile; ?>
                    <div class="text-center ">
                        <a href="kegiatan.php" class="btn btn-outline-primary">Lihat Semua Kegiatan</a>
                    </div>
                   </section>
                </div>
                
                <div class="activities-sidebarj mt-5 container">
    <div class="sidebar-header">
        <h2 class="sidebar-title">LAYANAN SURAT</h2>
        <div class="sidebar-divider"></div>
    </div>
    <section data-aos="fade-up" >
    <!-- Activity 1 -->
    <div class="activity-card">
        <div class="activity-content">
            <h3 class="activity-title">Layanan pencetakan surat online untuk kemudahan umat dengan bantuan tim yang siap membantu.</h3>
            
           
            <div style="display:flex; margin-left: auto;" class="activity-location"> <a style="margin-left: auto;" class="mt-3 btn btn-outline-primary" href=""><b>Buat Surat</b></a></div>
        </div>
    </div>
    </section>
</div>
                


                
       
            </div>
            

            
        </div>
    </div>
</section>
<!-- akhir berita dan kegiatan -->

<!-- Sermon kotbah Section -->
<section  class="khotbah-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">KHOTBAH </h2>
                <div class="section-divider"></div>
           
            </div>
        </div> 
        <style>
        .section-title {
            text-align: center;
            margin-bottom: 10px;
            font-size: 36px;
            font-weight: 700;
            color: #3b5998;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }
        
        .section-subtitle {
            text-align: center;
            margin-bottom: 40px;
            font-size: 18px;
            color: #666;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .sermon-card {
            position: relative;
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            margin-bottom: 30px; /* Space between cards */
        }
        
        .sermon-card:hover {
            transform: translateY(-5px);
        }
        
        .sermon-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 1; /* Place image behind content */
            transition: transform 0.3s;
        }
        

        .sermon-content {
    position: relative;
    z-index: 2; /* Place content above image */
    padding: 30px;
    color: white; /* Change text color for better contrast */
    text-align: center; /* Center align text */
    background-color: rgba(0, 0, 0, 0.397); /* Background hitam dengan transparansi */
    border-radius: 12px; /* Sudut yang halus */
}
        
        .sermon-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #fff;
        }
        
        .sermon-excerpt {
            font-size: 16px;
            color: #fff;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .read-more {
            
            padding: 12px 24px;
            background-color: #FFD700; /* Yellow color */
            color: #333; /* Dark text for contrast */
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: background-color 0.3s, transform 0.3s;
            margin-top: 10px; /* Space above button */
            text-align: right;
            justify-content: right;
            display: flex;
            width: auto;
            width: 200px;
            margin-left: auto;
            
        }
        
        .read-more:hover {
            background-color: #FFC300; /* Lighter yellow on hover */
            transform: scale(1.05);
        }
        

       </style>
                
        <div data-aos="fade-up" class="sermon-card">
            <img src="/pages/img/hom2.jpg" alt="Khotbah Terbaru" class="sermon-image">
            <div class="sermon-content">
                <h3 class="sermon-title"><b></b></h3>
                <p class="sermon-excerpt"> <b>Temukan inspirasi dan pelajaran rohani melalui khotbah-khotbah kami.</b></p>
                <a href="kotbah_gereja.php" class="read-more">Lihat Khotbah >></a>
            </div>
        </div>

    </div>
    <br> <br> <br><br><br> <br><br><br>
</section>
<!-- akhir kotbah -->

<!-- CSS Styles for Sermon Cards -->
<!-- footer -->


<?php require "components/footer.php" ?>
<!-- akhir foooter -->


<!-- CSS Styles for News and Activities -->



<!-- Bootstrap 4 JavaScript dan dependencies -->
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
    AOS.init();
  </script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.min.js"></script>

</body>
</html>