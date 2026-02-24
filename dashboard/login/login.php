<?php
session_start();

require "../../db.php";
require "head.php";
  if (isset($_POST["btn_login"])){

     $nama=htmlspecialchars($_POST['nama']) ;
     $password=htmlspecialchars($_POST['password']);
  
     $passworddb='';
    //  $id = rand(139,4181810);

    //  $password= password_hash($password, PASSWORD_DEFAULT);
    //  mysqli_query($db, "INSERT INTO tbl_users (id_admin, nama_user, password_user) VALUES ($id , '$nama', '$password')" );

    $rows =mysqli_query($db, "SELECT * FROM TBL_USERS WHERE NAMA_USER='$nama'");
    



   if (mysqli_num_rows($rows)!=0){
    $data=[];
    foreach ($rows as $data){
        $passworddb= $data['password_user'];
      
    }
    if (password_verify($password,$passworddb )){
        $berhasil=true;
     
        $_SESSION['admin'] = ucfirst($data['nama_user']);
        $_SESSION['id_admin'] = $data['id_admin'];

    }else{
        $error=true;
    }
  }else{
    $error=true;
  }
  
 
       
   }




    


?>
<!DOCTYPE html>
<html lang="id">
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  
  <!-- Summernote CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.css" rel="stylesheet">

  <title></title>
</head>
    <!-- halaman pages -->

    <!-- akhir halaman pages -->
    <style>
        .hero-section {
            background: url('../pages/img/home4 - Copy.jpeg') no-repeat center center;
            background-size: cover;
            width: 100%;
            min-height: 100vh; /* Changed from height to min-height */
            display: flex;
            align-items: center;
            color: white;
            padding: 40px 0; /* Added padding to ensure content doesn't touch edges */
        }
        .form-label{
            color: black;
        }
        .form-container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }
        .lottie-container {
            width: 300px;
            flex-shrink: 0;
        }
        .form-nya {
            padding: 1rem 2rem;
            width: 400px;
            flex-shrink: 0;
            width: 700px;
        }
        .form-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 460px;
            
        }
        @media (max-width: 668px) {
            .form-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 460px;
            
         }
            .hero-section {
                height: auto; /* Allow height to adjust to content */
                align-items: flex-start; /* Align to top on mobile */
                overflow-y: auto; /* Enable vertical scrolling */
            }
            .form-container {
                flex-direction: column;
                margin-top: 60px; /* Added margin to account for navbar */
            }
            .lottie-container {
                /* background-color: red; */
                margin-bottom: 20px;
                width: 100px; /* Make animation smaller on mobile */
            }
            .iconn{
                /* background-color: red; */
                width: 200px; 
                height: 300px;
                margin-left: -4rem;
                margin-bottom: -10rem;
                text-align: center;
                margin-top: -3rem;
            }
            .form-nya {
                width: 90%;
                margin-bottom: 30px; /* Add margin at bottom for spacing */
            }
        }
    
    </style>

<body>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<?php if(isset($error)) : ?>
  <script>
    Swal.fire({
      icon: "error",
      title: "Oops...",
      text: "Login Gagal!"
    }).then(function() {
      window.location.href = ""; // Ganti dengan halaman tujuanmu
    });
  </script>
<?php endif; ?>


  <?php if(isset($berhasil)) : ?>
  <script>
Swal.fire({
title: "Yeeyy!",
text: "Login Berhasil!",
icon: "success"
}).then(function() {
      window.location.href = "../index.php"; // Ganti dengan halaman tujuanmu
    });
</script>
  <?php endif; ?>
<script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs" type="module"></script>
    <!-- Navbar -->
    <!-- halaman navbar -->

    <!-- akhir halaman navbar -->

    <div class="hero-section">
        <div class="container">
            <div class="form-container">
                <!-- Lottie Animation Container -->
                <div data-aos="fade-right" class="lottie-container">

                <dotlottie-player class="iconn" src="https://lottie.host/ad897bc8-3b38-4a7c-b423-cb9de5f4e315/UluIdd7Ll0.lottie" background="transparent" speed="1" loop autoplay></dotlottie-player>
                </div>
                
                <!-- Login Form -->
                <div data-aos="fade" class="form-nya">
                    <div   class="form-box">
                        <h4 class="text-dark mb-4 text-center">Login</h4>
                        <form autocomplete="off" id="loginForm" action="" method="POST">
                            <div class="mb-3">
                                <label for="logintext" class="form-label">Nama</label>
                                <input autofocus require autocomplete="off" type="text" class="form-control" id="logintext" name="nama" placeholder="ketik di sini..." required>
                            </div>
                            <div class="mb-3">
                                <label for="loginPassword" class="form-label">Password</label>
                                <input require type="password" class="form-control" id="loginPassword" name="password" placeholder="ketik di sini..." required>
                            </div>
                            <div class="butunn">
                                <button type="submit" name="btn_login" class="btn btn-danger w-100 mb-2">Login</button>
                                <!-- <p class="form-label">Belum Punya Akun? <a href="/signup.php">Daftar!</a></p> -->
                            </div>
                        </form>
                    </div>a
                </div>
            </div>
        </div>
    </div>
    <!-- <div id="about"></div> -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
    AOS.init();
  </script>
    <!-- Bootstrap 4 JS Dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
    
    <!-- Lottie Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.9.6/lottie.min.js"></script>
    
    <!-- Load Lottie Animation -->

</body>
</html>