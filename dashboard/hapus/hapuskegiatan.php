<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
   <?php
   $id = $_GET['id'];
   require "../../db.php";
   mysqli_query($db, "DELETE FROM tbl_kegiatan WHERE id_kegiatan= $id");

   // Mengoutputkan JavaScript untuk menampilkan alert dan melakukan redirect
   echo '<script>
     document.addEventListener("DOMContentLoaded", function() {
       Swal.fire({
         title: "Hapus Berhasil!",
         text: "Data Terhapus!",
         icon: "success",
         confirmButtonText: "OK"
       }).then((result) => {
         if (result.isConfirmed) {
           window.location.href = "../kegiatan.php";
         }
       });
     });
   </script>';
   ?>
</body>
</html>
