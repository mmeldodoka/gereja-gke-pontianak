<?php
// Koneksi ke database
session_start();
require "../../db.php";
$admin=[""];
if (isset($_SESSION['super'])){
  $rubahadmin=true;

}

$id = $_GET['id'];
// Memeriksa apakah form unggah telah disubmit
if(isset($_POST['unggah'])){
    //db
    
    // Mengupload gambar 
    // $namafile = $_FILES['gambar']['name'];
    // $ukuranfile = $_FILES['gambar']['size'];
    // $error = $_FILES['gambar']['error'];
    // $tmpfile = $_FILES['gambar']['tmp_name'];

    // // Cek apakah tidak ada gambar yang diunggah
    // if ($error == 4){
    //     echo "<script>
    //     alert('Gambar Belum Dimasukkan!');
    //     window.location.href='tentanggereja.php';
    //     </script>";
    //     exit(); // Menghentikan eksekusi skrip
    // }

    // Cek ekstensi gambar
    // $exstensigambarvalid = ['jpg','jpeg','png'];
    // $exstensigambar= explode('.',$namafile);
    // $exstensigambar=strtolower( end($exstensigambar));

    // if(!in_array($exstensigambar,$exstensigambarvalid)){
    //     echo "<script>
    //     alert('Yang Anda Unggah bukan Gambar!');
    //     window.location.href='tentanggereja.php';
    //     </script>";
    //     exit(); // Menghentikan eksekusi skrip
    // }

    // Pindahkan gambar ke direktori tujuan
    // move_uploaded_file($tmpfile , 'imgbaru/'.$namafile);

    // Mendapatkan informasi tambahan dari form
    $tanggalnow = date('Y-m-d');
    $tanggal = mysqli_real_escape_string($db, $tanggalnow );
   //  $gambar = mysqli_real_escape_string($db, $namafile);
    $judul = mysqli_real_escape_string($db, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($db, $_POST['deskripsi']);
    // $tanggal = mysqli_real_escape_string($db, $_POST['tanggal']);
    $admin = mysqli_real_escape_string($db, $_POST['admin']);
    $admin = intval($_POST['admin']);

    

   

    // Menjalankan query untuk memasukkan data ke dalam tabel
    $query = mysqli_query($db, "UPDATE tbl_tentanggereja SET 
    judul_tentanggereja='$judul',
    isi_tentanggereja='$deskripsi',
    tanggal_tentanggereja='$tanggal',
    id_admin = $admin
    WHERE id_tentanggereja = $id
    ");

    if ($query) {
$berhasil =true;
    } else {
        $error_message = mysqli_error($db); // Mendapatkan pesan kesalahan MySQL
        echo "<script>
        alert('Gagal ditambahkan! Pesan kesalahan: $error_message');
        window.location.href='tentanggereja.php';
        </script>";
    }
}

// Koneksi ulang ke database untuk mengambil data publik

?>


<!doctype html>
<html lang="en">
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  
  <!-- Summernote CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.css" rel="stylesheet">

  <title>Halaman Admin</title>
</head>
<style>
  @media (min-width: 992px) { 
    #kodingnav a{
    display: none;
    
  }

  }
  
    .judul{
        width: 100%;
    }
    label{
      display: block;
    }
    body{
        height: auto;
    }
    .thimg{
    width: 50%;
}


header{
    background-color: #D6ECCD;
    width: 100%;
    height: 25vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    font-size: 0.7rem;
}
label{
    display: block;
    margin-top: 1rem;
}
section{
    width: 100%;
    height: auto;
   
    display: flex;
    flex-direction: column;
    justify-content: left;
    
}
li a{
    list-style: none;
    list-style-type: none;
    text-decoration: none;

}
li{
    text-decoration: none;
    list-style-type: none;
}
.thimg{
    width: 50%;
}
.trimg{
    display: flex;
    justify-content: center;
    align-items: center;
   
    width: 100%;
    text-transform: uppercase;
    font-weight: bold;
}

nav{
   position: fixed;
}
.tertua{
    background-color: #f5f0f0b2;
    /* background-color: #f5f0f0b2; */
    width: 100%;
    display: flex;
    justify-content: space-around;
    align-items: center;
    background-color: #f5f0f0b2;
    width: 100%;
    height: 6vh;
    padding: 1rem 2rem;
    gap: 29rem;
    box-shadow: 3px 10px 10px#f5f0f0b2;
}
.tertua1{
    width: 100%;
    display: flex;
    justify-content: left;
    align-items: center;
    background-color: #f5f0f0b2;
    width: 100%;
    height: 6vh;
    padding: 1rem 2rem;
    gap: 29rem;
    box-shadow: 3px 10px 10px#f5f0f0b2;

}
.tertua2{
    box-shadow: 3px 10px 10px#f5f0f0b2;
}
textarea{
    border-radius: 30px;
    border: none;
    padding: 1rem 2rem;
}
.judull{
    font-weight: bold;
    text-transform: uppercase;
}
.btn{
   
    display: flex;
    justify-content: right;
}
.button1{
    background-color: rgb(39, 143, 134);
    padding: 0.7rem 2rem;
    border-radius: 20px;
    color: white;
    border: none;

}
.button1:hover{
    background-color: rgba(39, 143, 134, 0.705);
    padding: 0.7rem 2rem;
    border-radius: 20px;
    color: white;
    border: none;

}
.aa{
    background-color: rgb(233, 233, 233);
    padding: 0.3rem 0.8rem;
    margin: 0.3rem 0.3rem;
    border-radius: 16px;
    color: black;
    text-decoration: none;
    list-style-type: none;

}
.hapus{
    background-color: rgb(233, 57, 57);
    color: white;
}
.tengah{
    display: flex;
    width: 100%;
    justify-content: space-around;
    align-items: center;
    background-color: rgba(253, 253, 253, 0.705);
    
}
.imgimage{
    width: 20rem;
    border-radius: 20px;
    box-shadow: 3px 10px 10px black;
    margin-right: 1.5rem;
}
.utamanya{
    padding: 1.6rem 7rem;
    border: 1px solid rgb(202, 202, 202);
    display: flex;
    background-color: #F7F8F3;
}
.abaru{
    padding: 1rem 1rem;
    font-style: italic;
    background-color: #D6ECCD;
}
.abaru:hover{
    padding: 1rem 1rem;
    font-style: italic;
    opacity: 80%;
}
.tertua2{
    width: 100%;
    display: flex;
    justify-content: space-around;
    align-items: center;
    background-color: #f5f0f0b2;
    width: 100%;
    height: 6vh;
    padding: 1rem 2rem;
    gap: 29rem;
}
.imgaindex{
    border-radius: 0;
    background-color: 0;
    list-style-type: none;
    text-decoration: none;
    background-color: #F7F8F3;
}
.kembalidetail{
    background-color: #D6ECCD;
    padding: 1rem 2rem;
}
.imgaindex:hover{
    opacity: 70%;
    border-radius: 0;
    background-color: 0;
    list-style-type: none;
    text-decoration: none;
    background-color: #F7F8F3;
}
.judul{
  border: 1px solid black;
 
}
.aksi{
    
    height: 20vh;
    width: 180px;
}
.yoop{
    display: none;
}

@import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
.navbar{
    font-family: "Poppins", sans-serif;
font-weight: 600;
font-style: normal;
}
.navbar-nav a:hover{
        transition: 0.4s;
        color: #26d46f;

        }
       .navbar{
        background: #616161ab;

        }

        .pembukus-aksi{
    display: flex;
    flex-direction: column;
    height: 20vh;
    justify-content: center;
    align-items: center;
    text-align: center;
    gap: -5rem;
    }
    .pembukus-aksi a{
    margin-top: -20px;
    padding: 6px 10px;
    background-color: saddlebrown;
    }
</style>

<body>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<?php if(isset($error)) : ?>
  <script>
    Swal.fire({
      icon: "error",
      title: "Oops...",
      text: "Pilihan Pengumuman Tersebut Sudah Ada!"
    }).then(function() {
      window.location.href = "index.php#tabel"; // Ganti dengan halaman tujuanmu
    });
  </script>
<?php endif; ?>


  <?php if(isset($berhasil)) : ?>
  <script>
Swal.fire({
title: "Yeeyy!",
text: "Data Berhasil ditambahkan!",
icon: "success"
}).then(function() {
      window.location.href = "../index.php"; // Ganti dengan halaman tujuanmu
    });

</script>
  <?php endif; ?>
   <!-- Navbar responsif -->
   <?php require "../pages/nav-mobile.php"; ?>
       

       <!-- nafbarrr beda -->
       <div class="container-fluid">
          <div class="row">
              <?php require "../pages/nav-destop.php"; ?>
       
       
             <main role="main" class="col-md-9 ml-sm-auto col-lg-10 pt-3 px-4">
               <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
                 <h1 class="h2">Halaman Tentang Gereja</h1>
               </div>
       


   <!-- awal akhir kopii -->
<div class="container">
<div class="container">


<nav class="navbar navbar-expand-lg navbar-light bg-light">
<a style="color:black" class="navbar-link" href="tentanggereja.php">Tentang Desa / Edit</a>
  
  </div>
</nav>
<div class="container">
    <div class="card">
      <div class="card-body">
 <?php
    //db
    $result = mysqli_query($db, "SELECT * FROM tbl_tentanggereja 
    INNER JOIN tbl_users ON tbl_tentanggereja.id_admin = tbl_users.id_admin
    WHERE tbl_tentanggereja.id_tentanggereja = $id
    ORDER BY tbl_tentanggereja.id_tentanggereja DESC");
?>

      <form action="" method="post" enctype="multipart/form-data">
          <div class="form-group">
          <?php while ($nilaipublik = mysqli_fetch_assoc($result)) :?>

            <!-- <label for="editor">Masukan Foto:</label>
            <input  type="file" name="gambar"> -->
            <label  for="tanggal">Masukan Pilihan Pengumuman :</label>
            <select style="height: 7vh;" name="judul"  class="form-control" required id="socialMediaSelect">
            <option value="<?php echo $nilaipublik['judul_tentanggereja'];?>"><?php echo $nilaipublik['judul_tentanggereja'];?></option>
        
        </select>
           
           
            <label for="editor">Masukan Deskripsi:</label>
            <textarea required class="form-control" id="editor" name="deskripsi" rows="3"><?php echo $nilaipublik['isi_tentanggereja'];?></textarea>
            <?php endwhile; ?>
            <label class="yoop" for="admin">Nama Pengedit Informasi:</label>
        
            <select style="height: 5vh;" name="admin" id="admin" class="form-control yoop " required>
                 <?php
                //db
                $admin = mysqli_query($db, "SELECT * FROM tbl_users");
                while ($nilaiadmin = mysqli_fetch_assoc($admin)) :
                echo '<option value="' . $nilaiadmin['id_admin'] . '">' . $nilaiadmin['nama_admin'] . '</option>';
                endwhile;
                ?>   
            </select>


           
            <li class="btn">
               <button class="button1" type ="submit" name="unggah">Simpan Perubahan</button>
               <a style="background-color: red; border-radius: 20px; margin-left:20px; width: 100px; color: white; align-items: center; justify-content: center; text-align: center; display: flex; " href="../index.php">Batal!</a>
           </li>
          </div>
        </form>
        
      </div>
    </div>
   </div>
<br>
<br>
<div class="container">

<?php
    //db
    $result = mysqli_query($db, "SELECT * FROM tbl_tentanggereja 
    INNER JOIN tbl_users ON tbl_tentanggereja.id_admin = tbl_users.id_admin
    ORDER BY tbl_tentanggereja.id_tentanggereja DESC");
?>

     
    <br>

</div>

   <br>

   </div>
   <!-- batas akhir kopii -->













<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>


 <!-- jQuery first, then Popper.js, then Bootstrap JS -->
 <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
<!-- Summernote JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.js"></script>

<!-- Initializing Summernote -->
<script>
  $(document).ready(function() {
    $('#editor').summernote({
      height: 300,                 // set editor height
      minHeight: null,             // set minimum height of editor
      maxHeight: null,             // set maximum height of editor
      focus: true                  // set focus to editable area after initializing summernote
    });
  });
</script>

</body>
</html>
