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
        
        <h1 class="hero-title">Layanan</h1>
        <h2 class="hero-description">Layanan Pendaftaran dan Pembuatan Surat GKE Pintu Elok.</h2>
      </div>
    </div>
    <br><br><br>
    <div>
      <h3 style="color:#1a3c6e;" ><b>Cetak Surat</b></h3>
      <p><a style="text-decoration: none;" href="index.php">Home>></a> <a style="text-decoration: none;" href="#">Layanan</a></p>
      <hr>
    </div>

    <!-- Filters -->

    
    <!-- News Section -->
    <div class="news-container">
      

      
<style>

.floating {
    margin-top: 20px !important;
}

.card-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    padding: 15px;
    max-width: 100%;
}

.card {
    width: 300px;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
    margin: 0;
}

/* Make cards more responsive on smaller screens */
@media (max-width: 768px) {
    .card-container {
        gap: 15px;
        padding: 10px;
    }
    
   
    
    .card-image {
        height: 100px;
    }
    
    .card-icon {
        font-size: 36px;
    }
    
    .card-content {
        padding: 15px;
    }
    
    .card-title {
        font-size: 16px;
        margin-bottom: 8px;
    }
    
    .card-content p {
        font-size: 14px;
        margin-bottom: 8px;
    }
    
    .card-footer {
        padding: 10px 15px;
    }
    
    .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
}

/* For very small mobile devices */


.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.card-image {
    height: 140px;
    background-color: #f8f9fa;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.card-image::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.05);
}

.card-success .card-image { background-color: #d4edda; }
.card-danger .card-image { background-color: #f8d7da; }
.card-primary .card-image { background-color: #cfe2ff; }
.card-secondary .card-image { background-color: #e2e3e5; }
.card-dark .card-image { background-color: #d3d3d4; }
.card-warning .card-image { background-color: #fff3cd; }
.card-info .card-image { background-color: #d1ecf1; }

.card-icon {
    font-size: 48px;
    color: rgba(0,0,0,0.5);
}

.card-content {
    padding: 20px;
}

.card-title {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 10px;
    color: #333;
}

.card-footer {
    padding: 15px 20px;
    border-top: 1px solid #eee;
    text-align: right;
}

.card-success { border-top: 4px solid #28a745; }
.card-danger { border-top: 4px solid #dc3545; }
.card-primary { border-top: 4px solid #007bff; }
.card-secondary { border-top: 4px solid #6c757d; }
.card-dark { border-top: 4px solid #343a40; }
.card-warning { border-top: 4px solid #ffc107; }
.card-info { border-top: 4px solid #17a2b8; }
</style>

<div style="text-align: center; margin-top: -60px; margin-bottom: 30px;" class="container mt-5 floating">
<div class="row justify-content-center">
    <div class="card-container">
        <!-- Card 1 -->
        <div style="display: none;" class="card card-success">
            <div class="card-image">
                <div class="card-icon">📄</div>
            </div>
            <div class="card-content">
                <h2 class="card-title">Buat Surat Pindah Domisili</h2>
                <p>Layanan pembuatan surat keterangan pindah domisili untuk anggota jemaat</p>
            </div>
            <div class="card-footer">
                <a id="domisilibtn" class="btn btn-outline-success" href="#domisilicon">Akses Layanan</a>
            </div>
        </div>
        
        <!-- Card 2 -->
        <div class="card card-danger">
            <div class="card-image">
                <div class="card-icon">✝️</div>
            </div>
            <div class="card-content">
                <h2 class="card-title">Babtisan Kudus</h2>
                <p>Pendaftaran dan informasi untuk pelaksanaan babtisan kudus</p>
            </div>
            <div class="card-footer">
                <a id="babtisanbtn" class="btn btn-outline-danger" href="#babtisancon">Akses Layanan</a>
            </div>
        </div>
        
        <!-- Card 3 -->
        <div class="card card-primary">
            <div class="card-image">
                <div class="card-icon">📝</div>
            </div>
            <div class="card-content">
                <h2 class="card-title">Katekisasi Sidi</h2>
                <p>Proses pengajaran iman Kristen yang dilakukan oleh gereja untuk membimbing calon warga sidi</p>
            </div>
            <div class="card-footer">
                <a id="sidibtn" class="btn btn-outline-dark" href="#sidicon">Akses Layanan</a>
            </div>
        </div>
        
        <!-- Card 4 -->
        <div class="card card-secondary">
            <div class="card-image">
                <div class="card-icon">🙏</div>
            </div>
            <div class="card-content">
                <h2 class="card-title">Peneguhan Sidi</h2>
                <p>Pendaftaran dan informasi untuk pelaksanaan peneguhan sidi</p>
            </div>
            <div class="card-footer">
                <a id="peneguhanbtn" class="btn btn-outline-secondary" href="#peneguhancon">Akses Layanan</a>
            </div>
        </div>
        
        <!-- Card 5 -->
        <div class="card card-dark">
            <div class="card-image">
                <div class="card-icon">📋</div>
            </div>
            <div class="card-content">
                <h2 class="card-title">Surat Pernyataan</h2>
                <p>Layanan pembuatan surat pernyataan untuk berbagai keperluan</p>
            </div>
            <div class="card-footer">
                <a id="peryataanbtn" class="btn btn-outline-dark" href="#peryataancon">Akses Layanan</a>
            </div>
        </div>
        
        <!-- Card 6 -->
        <div  style="display: none;" class="card card-warning">
            <div class="card-image">
                <div class="card-icon">📜</div>
            </div>
            <div class="card-content">
                <h2 class="card-title">Buat Surat Kronologis Peneguhan</h2>
                <p>Layanan pembuatan surat kronologis untuk peneguhan</p>
            </div>
            <div class="card-footer">
                <a id="kronologisbtn" class="btn btn-outline-warning" href="#kronologiscon">Akses Layanan</a>
            </div>
        </div>
        
        <!-- Card 7 -->
        <div class="card card-info">
            <div class="card-image">
                <div class="card-icon">🏠</div>
            </div>
            <div class="card-content">
                <h2 class="card-title">Permohonan Menjadi Warga Jemaat</h2>
                <p>Formulir permohonan untuk menjadi anggota warga jemaat</p>
            </div>
            <div class="card-footer">
                <a id="permohonanbtn" class="btn btn-outline-info" href="#permohonancon">Akses Layanan</a>
            </div>
        </div>
        
        <!-- Card 8 -->
        <div  style="display: none;" class="card card-danger">
            <div class="card-image">
                <div class="card-icon">📑</div>
            </div>
            <div class="card-content">
                <h2 class="card-title">Buat Surat Keterangan Ahli Waris</h2>
                <p>Layanan pembuatan surat keterangan ahli waris</p>
            </div>
            <div class="card-footer">
                <a id="ahlibtn" class="btn btn-outline-danger" href="#ahlicon">Akses Layanan</a>
            </div>
        </div>
        
        <!-- Card 9 -->
        <div class="card card-dark">
            <div class="card-image">
                <div class="card-icon">💍</div>
            </div>
            <div class="card-content">
                <h2 class="card-title">Permohonan Pemberkatan Pernikahan</h2>
                <p>Formulir permohonan untuk pemberkatan pernikahan</p>
            </div>
            <div class="card-footer">
                <a id="pernikahanbtn" class="btn btn-outline-dark" href="#pernikahancon">Akses Layanan</a>
            </div>
        </div>
    </div>
</div>
</div>


<br>












        
</section>
 <!-- awal dari produk -->
          </div>
          <br>
          <br>
          <section style="width: 100%; overflow-x: hidden;  " class="col-lg-13 " >
          <!-- surat pindah domisili -->
         <div  style="width: auto; display:none;" id="domisilicon" class="">
            <h3 class="mt-4 mb-2" style="text-align: center;" >Pembuatan Surat Pindah Domisili</h3>
            <form autocomplete="off" action="cetakpdf.php" method="post" >
              <small class="text-danger" style="font-style: italic;  " >* Isilah Data sesuai KTP</small>
              <br>
              <div  class="   ">
              <table class="table">
                <thead class="thead-dark">
                  <tr style="text-align: center;" >
                  <th colspan="2" scope="col">Masukan Data Anda</th>
                </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">Nama Anda</th>
      <td><input class="form-control" placeholder="Ketik disini" required name="nama" type="text"></td>
    </tr>
    <tr>
    <th scope="row">NIK</th>
      <td><input class="form-control" placeholder="61060168...." required name="NIK" type="number"></td>
    </tr>
    <tr>
    <th scope="row">Tanggal Lahir</th>
      <td><input class="form-control" required  name="Tanggal_lahir" type="date"></td>
    </tr>
    <tr>
    <th scope="row">Tempat Lahir</th>
      <td><input class="form-control" placeholder="Ketik disini"  required name="Tempat_lahir" type="text"></td>
    </tr>
    <tr>
    <th scope="row">Jenis Kelamin</th>
      <td><select class="form-control" name="Jenis_Kelamin" id="Jenis_Kelamin">
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
      </select></td>
    </tr>
    <tr>
    <th scope="row">Agama</th>
      <td>     <select  id="agama" required  name="agama" class="form-control" required >
                <option value="Islam">Islam</option>
                <option value="Katolik">Katolik</option>
                <option value="Protestan">Protestan</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
                <option value="Konghucu">Konghucu</option>
            
               
                
            </select></td>
    </tr>
    <tr>
      <td>Masukan Alamat Asal</td>
      <td><input  placeholder="Jln.Lintas...." class="p-2 form-control "required name="alamatAsal" id="alamatAsal" type="text"></td>
    </tr>
    <tr>
      <td>Pekerjaan</td>
      <td><input class="p-2 form-control"placeholder="Ketik disini" required name="Pekerjaan" id="Pekerjaan" type="text"></td>
    </tr>
    <tr>
      <td>Status Pendidikan</td>
      <td><input class="p-2 form-control" placeholder="SMA/Sederajat..." required name="Status_Pekerjaan" id="Status Pekerjaan" type="text"></td>
    </tr>
    <tr>
      <td>Status Perkawinan</td>
      <td><input class="p-2 form-control" required placeholder="Ketik disini" name="Perkawinan" id="Perkawinan" type="text"></td>
    </tr>
    <tr style="text-align: center;" >
      <th style="background-color: #343a40; color: white; " colspan="2" scope="col">Data Kepindahan</th>
    
    </tr>
    <tr>
      <td>Masukan Alamat Baru</td>
      <td><input class="p-2 form-control" required placeholder="Jln. Lintas Barat.." name="alamatBaru" id="alamatBaru" type="text"></td>
    </tr>
    <tr>
      <td>Nama Desa Pindahan</td>
      <td><input class="form-control" placeholder="Ketik disini" name="desapindahan" required type="text"></td>
    </tr>
    <tr>
      <td>RT</td>
      <td><input class="form-control" placeholder="001" name="rt" required type="number"></td>
    </tr>
    <tr>
      <td>RW</td>
      <td><input class="form-control" placeholder="001" name="rw" required type="number"></td>
    </tr>
    <tr>
      <td>Hubungan Keluarga Sebagai </td>
      <td><input class="form-control" placeholder="Cucu" name="hubkeluarga" required type="text"></td>
    </tr>
    <tr>
      <td>Kecamatan</td>
      <td><input class="form-control" placeholder="Ketik disini" name="Kecamatan" required type="text"></td>
    </tr>
    <tr>
      <td>Kabupaten</td>
      <td><input class="form-control" placeholder="Ketik disini" name="Kabupaten" required type="text"></td>
    </tr>
    <tr>
      <td>Provinsi</td>
      <td><input class="form-control" placeholder="Ketik disini" name="Provinsi" required type="text"></td>
    </tr>
  
    <tr >
      <td>Alasan Pindah</td>
      <td><textarea class="form-control" placeholder="Meneruskan Pendidikan..." required name="Alasan Pindah" id="Alasan Pindah" cols="30" rows="10"></textarea></td>
    </tr>
   
  </tbody>
</table>

              </div>

             
<li  style=" display: flex; " >
  <button name="cetaksuratdomisili" type="submit" class="btn btn-primary mr-3" >Simpan Dan Cetak</button>

  <button type="reset" class="btn btn-danger" >Reset</button>
</li>
<li>
 
</li>


    
            </form>
          </div>
           <!-- akhir surat pindah domisili -->

            <!-- surat peneguhan -->
          <div style="display: none;" id="peneguhancon" class="">
            <h3 class="mt-4 mb-2" style="text-align: center;" >Peneguhan Sidi</h3>
            <form autocomplete="off" action="cetakpdfpeneguhan.php" method="post" >
              <small class="text-danger" style="font-style: italic;  " >* Isilah Data sesuai KTP</small>
              <br>
              <div class="colum   ">
              <table class="table">
  <thead class="thead-dark">
    <tr style="text-align: center;" >
      <th colspan="2" scope="col">Masukan Data </th>
    
    </tr>
  </thead>
  <tbody>
  <tr>
  <th scope="row">Nama Lengkap</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="nama" type="text"></td>
</tr>
<tr>
  <th scope="row">No.Telpon/HP/WA</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="telepon" type="number"></td>
</tr>
<tr>
  <th scope="row">Tempat Lahir</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="tempat_lahir" type="text"></td>
</tr>
<tr>
  <th scope="row">Tanggal Lahir</th>
  <td><input class="form-control" required name="tanggal_lahir" type="date"></td>
</tr>
<tr>
  <th scope="row">Jenis Kelamin</th>
  <td>
    <select class="form-control" required name="jenis_kelamin">
      <option value="">Pilih</option>
      <option value="Laki-laki">Laki-laki</option>
      <option value="Perempuan">Perempuan</option>
    </select>
  </td>
</tr>
<tr>
  <th scope="row">Pekerjaan</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="pekerjaan" type="text"></td>
</tr>

<tr>
  <th scope="row">Alamat</th>
 
  <td><textarea class="form-control" name="alamat_asal"  placeholder="Ketik disini" type="text"  id="" cols="30" rows="10"></textarea></td>
 </tr>

<tr>
  <th scope="row">Nama Ayah</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="nama_ayah" type="text"></td>
</tr>
<tr>
  <th scope="row">Nama Ibu</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="nama_ibu" type="text"></td>
</tr>
<tr>
  <th scope="row">Nas Peringatan</th>

  <td><textarea class="form-control" name="nasperingatan"  placeholder="Ketik disini" type="text"  id="" cols="30" rows="10"></textarea></td>
</tr>
<tr>
  <th scope="row">Nas Kotbah</th>

  <td><textarea class="form-control" name="naskotbah"  placeholder="Ketik disini" type="text"  id="" cols="30" rows="10"></textarea></td>
</tr>
<tr>
  <th scope="row">Yang Meneguhkan</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="yangmeneguhkan" type="text"></td>
</tr>

<tr>
  <th scope="row">Tanggal Pelaksana</th>
  <td><input class="form-control" required name="tglpelaksana" type="date"></td>
</tr>


  </tbody>
</table>

              </div>

             
<li  style=" display: flex; " >
  <button name="cetakpeneguhan" type="submit" class="btn btn-primary mr-3" >Simpan Dan Cetak</button>

  <button type="reset" class="btn btn-danger" >Reset</button>
</li>



    
            </form>
          </div>
          <!-- akhir surat peneguhan -->
                      <!-- surat Kronologis peneguhan -->
          <div style="display: none;" id="kronologiscon" class="">
            <h3 class="mt-4 mb-2" style="text-align: center;" >Pembuatan Surat Kronologis peneguhan</h3>
            <form autocomplete="off" action="cetakkronologis.php" method="post" >
              <small class="text-danger" style="font-style: italic;  " >* Isilah Data sesuai KTP</small>
              <br>
              <div class="colum   ">
              <table class="table">
  <thead class="thead-dark">
    <tr style="text-align: center;" >
      <th colspan="2" scope="col">Masukan Data peneguhan</th>
    
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">Nama</th>
      <td><input class="form-control" style="width: 100%;" placeholder="Ketik disini" required name="nama" type="text"></td>
    </tr>
    <tr>
    <th scope="row">NIK</th>
      <td><input class="form-control" style="width: 100%;" placeholder="61060168...." required name="NIK" type="number"></td>
    </tr>
    <tr>
    <th scope="row">Tanggal Lahir</th>
      <td><input class="form-control" required  style="width: 100%;" name="Tanggal_lahir" type="date"></td>
    </tr>
    <tr>
    <th scope="row">Tempat Lahir</th>
      <td><input class="form-control" style="width: 100%;"  placeholder="Nanga Awin"  required name="Tempat_lahir" type="text"></td>
    </tr>
    <tr>
    <th scope="row">Jenis Kelamin</th>
      <td><select class="form-control" style="width: 100%;"  name="Jenis_Kelamin" id="Jenis_Kelamin">
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
      </select></td>
    </tr>
    <tr>
    <th scope="row">Agama</th>
      <td>     <select class="form-control" id="agama" required  name="agama" class="form-control" required >
                <option value="Islam">Islam</option>
                <option value="Katolik">Katolik</option>
                <option value="Protestan">Protestan</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
                <option value="Konghucu">Konghucu</option>
            
               
                
            </select></td>
    </tr>
    <tr>
      <th>Dusun</th>
      <td><input class="form-control"  style="width: 100%;" placeholder="Ketik disini" name="Dusun" required type="text"></td>
    </tr>
    <tr>
      <th>RT</th>
      <td><input class="form-control" style="width: 100%;" placeholder="001" name="rt" required type="number"></td>
    </tr>
    <tr>
      <th>RW</th>
      <td><input class="form-control" style="width: 100%;" placeholder="001" name="rw" required type="number"></td>
    </tr>
    <tr>
      <th>Desa</th>
      <td><input class="form-control"  style="width: 100%;" placeholder="Nanga Awin" name="desa" required type="text"></td>
    </tr>
    
    

    <tr>
      <td>Pekerjaan</td>
      <td><input class="form-control" style="width: 100%;" class="p-2"placeholder="Ketik disini" required name="Pekerjaan" id="Pekerjaan" type="text"></td>
    </tr>

    <tr>
      <td>Status Perkawinan</td>
      <td>     <select class="form-control" id="Perkawinan" required  name="Perkawinan" class="form-control" required >
                <option value="Kawin">Kawin</option>
                <option value="Belum Kawin">Belum Kawin</option>     
            </select></td>
    </tr>
    <tr>
      <td>Hari peneguhan</td>
      <td>
        <select class="form-control"  class="form-control" required name="Hari_peneguhan" id="Hari_peneguhan">
          <option value="Minggu">Minggu</option>
          <option value="Senin">Senin</option>
          <option value="Selasa">Selasa</option>
          <option value="Rabu">Rabu</option>
          <option value="Kamis">Kamis</option>
          <option value="Jumat">Jumat</option>
          <option value="Sabtu">Sabtu</option>

        </select>
      </td>
    </tr>
    <tr>
      <td>Tanggal peneguhan</td>
      <td><input class="form-control"  style="width: 100%;" class="p-2" required name="Tanggal_peneguhan" id="Tanggal_peneguhan" type="date"></td>
    </tr>
    <tr>
      <td>Kronologis peneguhan</td>
      <td><textarea class="form-control" placeholder="Ketik disini....." name="Kronologis_peneguhan" id="" cols="30" rows="10"></textarea> </td>
    </tr>
    <tr style="text-align: center;" >
      <th style="background-color: #343a40; color: white; " colspan="2" scope="col">Data Pelapor</th>
    
    </tr>
    <tr>
      <th scope="row">Nama Pelapor</th>
      <td><input class="form-control" style="width: 100%;" placeholder="Ketik disini" required name="nama_Pelapor" type="text"></td>
    </tr>
    <tr>
    <th scope="row">NIK</th>
      <td><input class="form-control" style="width: 100%;" placeholder="61060168...." required name="NIK_Pelapor" type="number"></td>
    </tr>
    <tr>
    <th scope="row">Tanggal Lahir</th>
      <td><input class="form-control" required  style="width: 100%;" name="Tanggal_lahir_Pelapor" type="date"></td>
    </tr>
    <tr>
    <th scope="row">Tempat Lahir</th>
      <td><input class="form-control" style="width: 100%;"  placeholder="Nanga Awin"  required name="Tempat_lahir_Pelapor" type="text"></td>
    </tr>
    <tr>
    <th scope="row">Jenis Kelamin</th>
      <td><select class="form-control"  style="width: 100%;"  name="Jenis_Kelamin_Pelapor" id="Jenis_Kelamin">
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
      </select></td>
    </tr>
    <tr>
    <th scope="row">Agama</th>
      <td>     <select class="form-control"  id="agama_Pelapor" required  name="agama_Pelapor" class="form-control" required >
                <option value="Islam">Islam</option>
                <option value="Katolik">Katolik</option>
                <option value="Protestan">Protestan</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
                <option value="Konghucu">Konghucu</option>
            
               
                
            </select></td>
    </tr>
    <tr>
      <th>Dusun</th>
      <td><input class="form-control" style="width: 100%;" placeholder="Ketik disini" name="Dusun_Pelapor" required type="text"></td>
    </tr>
    <tr>
      <th>RT</th>
      <td><input  class="form-control" style="width: 100%;" placeholder="001" name="rt_Pelapor" required type="number"></td>
    </tr>
    <tr>
      <th>RW</th>
      <td><input class="form-control" style="width: 100%;" placeholder="001" name="rw_Pelapor" required type="number"></td>
    </tr>
    <tr>
      <th>Desa</th>
      <td><input class="form-control" style="width: 100%;" placeholder="Nanga Awin" name="desa_Pelapor" required type="text"></td>
    </tr>
    <tr>
      <td>Pekerjaan</td>
      <td><input class="form-control"  style="width: 100%;" class="p-2"placeholder="Ketik disini" required name="Pekerjaan_Pelapor" id="Pekerjaan" type="text"></td>
    </tr>
    
    <tr>
      <td>Status Perkawinan</td>
      <td>     <select class="form-control"  id="Perkawinan_Pelapor" required  name="Perkawinan_Pelapor" class="form-control" required >
                <option value="Kawin">Kawin</option>
                <option value="Belum Kawin">Belum Kawin</option>     
            </select></td>
    </tr>
    <tr>
      <td>Hubungan Keluarga</td>
      <td><input class="form-control" style="width: 100%;" class="p-2" required placeholder="Suami" name="hubkeluarga" id="hubkeluarga" type="text"></td>
    </tr>
   
   
  </tbody>
</table>

              </div>

             
<li  style=" display: flex; " >
  <button name="cetaksuratdomisili" type="submit" class="btn btn-primary mr-3" >Simpan Dan Cetak</button>

  <button type="reset" class="btn btn-danger" >Reset</button>
</li>
<li>
 
</li>


    
            </form>
          </div>
          <!-- akhir surat Kronologis peneguhan -->
    
            <!-- surat berdomisili -->
            <div style="display: none;" id="babtisancon" class="">
              <h3 class="mt-4 mb-2" style="text-align: center;" >Babtisan Kudus</h3>
              <form autocomplete="off" action="cetakbabtisan.php" method="post" >
                <small class="text-danger" style="font-style: italic;" >! Isilah Data sesuai KTP</small>
                <br>
                <div  class="colum">
<table class="table">
    <thead class="thead-dark">
      <tr style="text-align: center;" >
        <th colspan="2" scope="col">Masukan Data Anda</th>
      
      </tr>







    </thead>
    <tbody>
    <tr>
  <th scope="row">Nama Lengkap</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="nama" type="text"></td>
  </tr>
  <tr>
  <th scope="row">Jenis Kelamin</th>
  <td>
    <select class="form-control" required name="jenis_kelamin">
      <option value="Laki-laki">Laki-laki</option>
      <option value="Perempuan">Perempuan</option>
    </select>
  </td>
  </tr>
 <tr>
  <th scope="row">Tempat Lahir</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="tempat_lahir" type="text"></td>
  </tr>
  <tr>
  <th scope="row">Tanggal Lahir</th>
  <td><input class="form-control" required name="tanggal_lahir" type="date"></td>
 </tr>
 <tr>
  <th scope="row">Nama Ayah</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="nama_ayah" type="text"></td>
 </tr>
 <tr>
  <th scope="row">Nama Ibu</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="nama_ibu" type="text"></td>
 </tr>
 <tr>
  <th scope="row">Alamat</th>
 
  <td><textarea class="form-control" name="alamat"  placeholder="Ketik disini" type="text"  id="" cols="30" rows="10"></textarea></td>
 </tr>

 <tr>
  <th scope="row">No. Telepon/HP</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="telepon" type="number"></td>
 </tr>
 <tr>
  <th scope="row">Nama Saksi 1</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="saksi1" type="text"></td>
 </tr>
 <tr>
  <th scope="row">Nama Saksi 2</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="saksi2" type="text"></td>
 </tr>

     
    </tbody>
</table>

  
                </div>
     <li  style=" display: flex; " >
    <button name="cetakbaptisan" type="submit" class="btn btn-primary mr-3" >Simpan Dan Cetak</button>
   
  
    <button type="reset" class="btn btn-danger" >Reset</button>
  </li>
              </form>
            </div>
           <!-- akhir surat berdomisili -->
           <!-- surat blum nikah -->
           <div style="display: none;" id="sidicon" class="container">
             <h3 class="mt-4 mb-2" style="text-align: center;" >Katekisasi Sidi</h3>
             <form autocomplete="off" action="cetakpdfsidi.php" method="POST">
               <small class="text-danger" style="font-style: italic; " >! Isilah Data sesuai KTP</small>
               <br>
               <div class="colum container  ">
               <table class="table">
    <thead class="thead-dark">
      <tr style="text-align: center;" >
        <th colspan="2" scope="col">Masukan Data Anda</th>
      
      </tr>
    </thead>
    <tbody>
    <tr>
  <th scope="row">Nama Lengkap</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="nama" type="text"></td>
</tr>
<tr>
  <th scope="row">No.Telpon/HP/WA</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="telepon" type="number"></td>
</tr>
<tr>
  <th scope="row">Tempat Lahir</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="tempat_lahir" type="text"></td>
</tr>
<tr>
  <th scope="row">Tanggal Lahir</th>
  <td><input class="form-control" required name="tanggal_lahir" type="date"></td>
</tr>
<tr>
  <th scope="row">Jenis Kelamin</th>
  <td>
    <select class="form-control" required name="jenis_kelamin">
      <option value="">Pilih</option>
      <option value="Laki-laki">Laki-laki</option>
      <option value="Perempuan">Perempuan</option>
    </select>
  </td>
</tr>
<tr>
  <th scope="row">Pekerjaan</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="pekerjaan" type="text"></td>
</tr>
<tr>
  <th scope="row">Nama Ayah</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="nama_ayah" type="text"></td>
</tr>
<tr>
  <th scope="row">Nama Ibu</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="nama_ibu" type="text"></td>
</tr>

<!-- <tr>
  <th scope="row">Alamat Di Pontianak</th>
 
  <td><textarea class="form-control" name="alamat_pontianak"  placeholder="Ketik disini" type="text"  id="" cols="30" rows="10"></textarea></td>
 </tr> -->

<tr>
  <th scope="row">No. Telepon/HP Pontianak</th>
  <td><input class="form-control" placeholder="Ketik disini" name="telepon_pontianak" type="text"></td>
</tr>
<tr>
  <th scope="row">Alamat Dipontiank</th>
 
  <td><textarea class="form-control" name="alamat_asal"  placeholder="Ketik disini" type="text"  id="" cols="30" rows="10"></textarea></td>
 </tr>

<tr>
  <th scope="row">Asal Jemaat & Resort</th>
  <td><input class="form-control" placeholder="Ketik disini" required name="asal_jemaat" type="text"></td>
</tr>

     
    </tbody>
</table>
              
 <li  style=" display: flex; " >
   <button name="cetaksidi" type="submit" class="btn btn-primary mr-3" >Simpan Dan Cetak</button>
   <button type="reset" class="btn btn-danger" >Reset</button>
 </li>
 
               </div>
             </form>
           </div>
           <!-- akhir surat blom nikah -->






          <!-- surat peryataan -->
          <div style="display: none;" id="peryataancon" class="">
              <h3 class="mt-4 mb-2" style="text-align: center;" >Surat Peryataan </h3>
              <form autocomplete="off" action="cetakperyataan.php" method="post" >
                <small class="text-danger" style="font-style: italic;" >! Isilah Data sesuai KTP</small>
                <br>
                <div  class="colum">
                <table class="table">
    <thead class="thead-dark">
      <tr style="text-align: center;" >
        <th colspan="2" scope="col">Masukan Data Anda</th>
      
      </tr>
    </thead>
    <tbody>
      <tr>
        <th scope="row">Nama Anda</th>
        <td><input class="form-control" style="width: 100%;" placeholder="Ketik disini" required name="nama" type="text"></td>
      </tr>
      <tr>
        <th scope="row">Nama Orang tua</th>
        <td><input class="form-control" style="width: 100%;" placeholder="Ketik disini" required name="nama_orang_tua" type="text"></td>

      </tr>
      <tr>
      <th scope="row">Tanggal Lahir</th>
        <td><input class="form-control" style="width: 100%;" required  name="tanggal_lahir" type="date"></td>
      </tr>
      <tr>
      <th scope="row">Tempat Lahir</th>
        <td><input class="form-control" style="width: 100%;" placeholder="Ketik disini"  required name="tempat_lahir" type="text"></td>
      </tr>
      <tr>
      <th scope="row">Jenis Kelamin</th>
        <td><select class="form-control" style="width: 100%;" name="Jenis_Kelamin" id="Jenis_Kelamin">
          <option value="L">Laki-laki</option>
          <option value="P">Perempuan</option>
        </select></td>
      </tr>
      <tr>
      <th scope="row">Agama Asal</th>
        <td>     <select  style="width: 100%;" id="agama_asal" required  name="agama_asal" class="form-control" required >
                  <option value="Islam">Islam</option>
                  <option value="Katolik">Katolik</option>
                  <option value="Protestan">Protestan</option>
                  <option value="Hindu">Hindu</option>
                  <option value="Buddha">Buddha</option>
                  <option value="Konghucu">Konghucu</option>
              
                 
                  
              </select></td>
      </tr>
      <tr>
        <td>Masukan Alamat</td>
        <td><input  style="height: 10vh; width: 100%; " placeholder="Jl....." class="p-2 form-control"required name="alamat" id="alamat" type="text"></td>
      </tr>
      <tr>
            <td>No. Telpon/HP</td>
            <td><input  style="height: 10vh; width: 100%; " placeholder="Ketik disini..." class="p-2 form-control" required name="telepon" id="telepon" type="number"></td>
          </tr>

      

  
      
     
    </tbody>
  </table>

  
                </div>
     <li  style=" display: flex; " >
    <button name="cetaksuratdomisili" type="submit" class="btn btn-primary mr-3" >Simpan Dan Cetak</button>
   
  
    <button type="reset" class="btn btn-danger" >Reset</button>
  </li>
              </form>
          </div>
           <!-- akhir surat peryataan -->










           <!-- surat permohonan -->
             <div style="display: none;" id="permohonancon" class="">
                  <h3 class="mt-4 mb-2" style="text-align: center;" >Permohonan Menjadi Warga Jemaat</h3>
                  <form autocomplete="off" action="cetakpdfpermohonan.php" method="post" >
                    <small class="text-danger" style="font-style: italic;" >! Isilah Data sesuai KTP</small>
                    <br>
                    <div  class="colum">
                    <table class="table">
        <thead class="thead-dark">
          <tr style="text-align: center;" >
            <th colspan="2" scope="col">Masukan Data Anda</th>
          
          </tr>
        </thead>
        <tbody>
          <tr>
            <th scope="row">Nama Anda</th>
            <td><input class="form-control" style="width: 100%;" placeholder="Ketik disini" required name="nama" type="text"></td>
          </tr>
          <tr>
          <th scope="row">Tanggal Lahir</th>
            <td><input class="form-control" style="width: 100%;" required  name="tanggal_lahir" type="date"></td>
          </tr>
          <tr>
          <th scope="row">Tempat Lahir</th>
            <td><input class="form-control" style="width: 100%;" placeholder="Ketik disini"  required name="tempat_lahir" type="text"></td>
          </tr>
          <tr>
       <td>Alamat</td>
       <td><textarea class="form-control"  style="width: 100%;" placeholder="Ketik disini..." required name="alamat" id="alamat" cols="30" rows="10"></textarea></td>
     </tr>

          <tr>
            <td>Asal Gereja</td>
            <td><input style="height: 10vh; width: 100%; " placeholder="Ketik disini..." class="p-2 form-control"required name="asal_gereja" id="asal_gereja" type="text"></td>
          </tr>
          <tr>
            <td>No. Telpon/HP</td>
            <td><input  style="height: 10vh; width: 100%; " placeholder="Ketik disini..." class="p-2 form-control" required name="telepon" id="telepon" type="number"></td>
          </tr>
         
        </tbody>
      </table>
    
      
                    </div>
         <li  style=" display: flex; " >
        <button name="cetaksuratdomisili" type="submit" class="btn btn-primary mr-3" >Simpan Dan Cetak</button>
       
      
        <button type="reset" class="btn btn-danger" >Reset</button>
      </li>
                  </form>
              </div>     
           <!-- akhir surat permohonan -->





















           <!-- awal surat ahli waris -->
           <div style="display: none;" id="ahlicon" class="">
            <h3 class="mt-4 mb-2" style="text-align: center;" >Pembuatan Surat Ahli Waris</h3>
            <form autocomplete="off" action="cetakpdfahli.php" method="post" >
              <small class="text-danger" style="font-style: italic;  " >* Isilah Data sesuai KTP</small>
              <br>
              <div class="colum   ">
              <table class="table">
  <thead class="thead-dark">
    <tr style="text-align: center;" >
      <th colspan="2" scope="col">Masukan Data Peneriama Ahli Waris</th>
    
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">Nama</th>
      <td><input class="form-control" style="width: 100%;" placeholder="Ketik disini" required name="nama" type="text"></td>
    </tr>
    <tr>
    <th scope="row">NIK</th>
      <td><input class="form-control" style="width: 100%;" placeholder="61060168...." required name="NIK" type="number"></td>
    </tr>
    <tr>
    <th scope="row">Tanggal Lahir</th>
      <td><input class="form-control" required  style="width: 100%;" name="Tanggal_lahir" type="date"></td>
    </tr>
    <tr>
    <th scope="row">Tempat Lahir</th>
      <td><input class="form-control" style="width: 100%;"  placeholder="Nanga Awin"  required name="Tempat_lahir" type="text"></td>
    </tr>
    <tr>
    <th scope="row">Jenis Kelamin</th>
      <td><select  class="form-control" style="width: 100%;"  name="Jenis_Kelamin" id="Jenis_Kelamin">
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
      </select></td>
    </tr>
    <tr>
    <th scope="row">Agama</th>
      <td>     <select   id="agama" required  name="agama" class="form-control" required >
                <option value="Islam">Islam</option>
                <option value="Katolik">Katolik</option>
                <option value="Protestan">Protestan</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
                <option value="Konghucu">Konghucu</option>
            
               
                
            </select></td>
    </tr>

    <tr>
      <td>Pekerjaan</td>
      <td><input class="form-control" style="width: 100%;" class="p-2"placeholder="Ketik disini" required name="Pekerjaan" id="Pekerjaan" type="text"></td>
    </tr>

    <tr>
      <td>Status Perkawinan</td>
      <td><input class="form-control" style="width: 100%;" class="p-2" required placeholder="Ketik disini" name="Perkawinan" id="Perkawinan" type="text"></td>
    </tr>
    <tr>
      <td>Alamat</td>
      <td><input class="form-control" style="width: 100%;" class="p-2" required placeholder="Jl. Prof. M. Yamin, Gg. Baru, No. 26" name="alamatahli" id="alamatahli" type="text"></td>
    </tr>

    <tr style="text-align: center;" >
      <th style="background-color: #343a40; color: white; " colspan="2" scope="col">Data Pewaris</th>
    
    </tr>
    <tr>
      <th scope="row">Nama Pewaris</th>
      <td><input class="form-control" style="width: 100%;" placeholder="Ketik disini" required name="nama_Pelapor" type="text"></td>
    </tr>
    <tr>
    <th scope="row">NIK</th>
      <td><input class="form-control" style="width: 100%;" placeholder="61060168...." required name="NIK_Pelapor" type="number"></td>
    </tr>
    <tr>
    <th scope="row">Tanggal Lahir</th>
      <td><input class="form-control" required  style="width: 100%;" name="Tanggal_lahir_Pelapor" type="date"></td>
    </tr>
    <tr>
    <th scope="row">Tempat Lahir</th>
      <td><input class="form-control" style="width: 100%;"  placeholder="Nanga Awin"  required name="Tempat_lahir_Pelapor" type="text"></td>
    </tr>
    <tr>
    <th scope="row">Jenis Kelamin</th>
      <td><select class="form-control" style="width: 100%;"  name="Jenis_Kelamin_Pelapor" id="Jenis_Kelamin">
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
      </select></td>
    </tr>
    <tr>
    <th scope="row">Agama</th>
      <td>     <select class="form-control" id="agama_Pelapor" required  name="agama_Pelapor" class="form-control" required >
                <option value="Islam">Islam</option>
                <option value="Katolik">Katolik</option>
                <option value="Protestan">Protestan</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
                <option value="Konghucu">Konghucu</option>
            
               
                
            </select></td>
    </tr>
   
    <tr>
      <td>Pekerjaan</td>
      <td><input class="form-control"  style="width: 100%;" class="p-2"placeholder="Ketik disini" required name="Pekerjaan_Pelapor" id="Pekerjaan" type="text"></td>
    </tr>
    
    <tr>
      <td>Status Perkawinan</td>
      <td><input class="form-control" style="width: 100%;" class="p-2" required placeholder="Ketik disini" name="Perkawinan_Pelapor" id="Perkawinan" type="text"></td>
    </tr>
    <tr>
      <td>Alamat</td>
      <td><input class="form-control" style="width: 100%;" class="p-2" required placeholder="Jl. Prof. M. Yamin, Gg. Baru, No. 26" name="alamatpewaris" id="alamatpewaris" type="text"></td>
    </tr>
   
   
  </tbody>
</table>

              </div>

             
<li  style=" display: flex; " >
  <button name="cetaksuratdomisili" type="submit" class="btn btn-primary mr-3" >Simpan Dan Cetak</button>

  <button type="reset" class="btn btn-danger" >Reset</button>
</li>
<li>
 
</li>


    
            </form>
          </div>
           <!-- akhir surat ahli waris -->
           <!-- surat pernikahan -->
           <div style="display: none;" id="pernikahancon" class="">
                  <h3 class="mt-4 mb-2" style="text-align: center;" >Permohomonan Pemberkatan Pernikahan</h3>
                  <form autocomplete="off" action="cetakpdfpernikahan.php" method="post" >
                    <small class="text-danger" style="font-style: italic;" >! Isilah Data sesuai KTP</small>
                    <br>
                    <div  class="colum">
                    <table class="table">
        <thead class="thead-dark">
          <tr style="text-align: center;" >
            <th colspan="2" scope="col">Masukan Data Anda</th>
          
          </tr>
        </thead>
        <tbody>
        <th scope="row">Hari Pernikahan</th>
        <td>     <select  style="width: 100%;" id="hari_nikah" required  name="hari_nikah" class="form-control" required >
                  <option value="Senin">Senin</option>
                  <option value="Selasa">Selasa</option>
                  <option value="Rabu">Rabu</option>
                  <option value="Kamis">Kamis</option>
                  <option value="Jumat">Jumat</option>
                  <option value="Sabtu">Sabtu</option>
                  <option value="Minggu">Minggu</option>  
              </select></td>
      </tr>
      <tr>
    <th scope="row">Tanggal Nikah</th>
      <td><input class="form-control" required  style="width: 100%;" name="tanggal_nikah" type="date"></td>
    </tr>
         <tr>
          <th scope="row">Jam Nikah</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="jam_nikah" type="text"></td>
          </tr>
         <tr>
          <th scope="row">Tempat Nikah</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="tempat_nikah" type="text"></td>
          </tr>

          <thead class="thead-dark">
    <tr style="text-align: center;" >
      <th colspan="2" scope="col"> Data Mempelai Laki-laki</th>
    
    </tr>
  </thead>

          <!-- mempelai laki laki -->
          <th scope="row">Nama</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="nama_l" type="text"></td>
          </tr>
          <th scope="row">Tempat Lahir</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="tempat_lahir_l" type="text"></td>
          </tr>
          <th scope="row">Tanggal Lahir</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="tanggal_lahir_l" type="date"></td>
          </tr>
          <th scope="row">Tempat Babtis</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="tempat_baptis_l" type="text"></td>
          </tr>
          <th scope="row">Tanggal Babtis</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="tanggal_baptis_l" type="date"></td>
          </tr>
          <th scope="row">Tempat Sidi</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="tempat_sidi_l" type="text"></td>
          </tr>
          <th scope="row">Tanggal Sidi</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="tanggal_sidi_l" type="date"></td>
          </tr>
          <th scope="row">Warga Negara </th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="warga_negara_l" type="text"></td>
          </tr>
          <th scope="row">Suku</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="suku_1" type="text"></td>
          </tr>
          <th scope="row">Pendidikan Terakhir</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="pendidikan_l" type="text"></td>
          </tr>
          <th scope="row">Pekerjaan</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="pekerjaan_l" type="text"></td>
          </tr>
          <th scope="row">Alamat (sesuai KTP)</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="alamat_l" type="text"></td>
          </tr>
          <th scope="row">Nomor HP/WA</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="kontak_l" type="number"></td>
          </tr>
          <th scope="row">Nama Ayah</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="nama_ayah_l" type="text"></td>
          </tr>
          <th scope="row">Nama Ibu</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="nama_ibu_l" type="text"></td>
          </tr>
          <th scope="row">Pekerjaan Ayah</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="pekerjaan_ayah_l" type="text"></td>
          </tr>
          <th scope="row">Pekerjaan Ibu</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="pekerjaan_ibu_l" type="text"></td>
          </tr>
          <th scope="row">Alamat Ayah/Ibu</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="alamat_ortu_l" type="text"></td>
          </tr>



          <thead class="thead-dark">
    <tr style="text-align: center;" >
      <th colspan="2" scope="col"> Data Mempelai Perempuan</th>
    
    </tr>
  </thead>


             <!-- mempelai laki laki -->
             <th scope="row">Nama</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="nama_p" type="text"></td>
          </tr>
          <th scope="row">Tempat Lahir</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="tempat_pahir_p" type="text"></td>
          </tr>
          <th scope="row">Tanggal Lahir</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="tanggal_pahir_p" type="date"></td>
          </tr>
          <th scope="row">Tempat Babtis</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="tempat_baptis_p" type="text"></td>
          </tr>
          <th scope="row">Tanggal Babtis</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="tanggal_baptis_p" type="date"></td>
          </tr>
          <th scope="row">Tempat Sidi</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="tempat_sidi_p" type="text"></td>
          </tr>
          <th scope="row">Tanggal Sidi</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="tanggal_sidi_p" type="date"></td>
          </tr>
          <th scope="row">Warga Negara </th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="warga_negara_p" type="text"></td>
          </tr>
          <th scope="row">Suku</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="suku_1" type="text"></td>
          </tr>
          <th scope="row">Pendidikan Terakhir</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="pendidikan_p" type="text"></td>
          </tr>
          <th scope="row">Pekerjaan</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="pekerjaan_p" type="text"></td>
          </tr>
          <th scope="row">Alamat (sesuai KTP)</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="alamat_p" type="text"></td>
          </tr>
          <th scope="row">Nomor HP/WA</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="kontak_p" type="number"></td>
          </tr>
          <th scope="row">Nama Ayah</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="nama_ayah_p" type="text"></td>
          </tr>
          <th scope="row">Nama Ibu</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="nama_ibu_p" type="text"></td>
          </tr>
          <th scope="row">Pekerjaan Ayah</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="pekerjaan_ayah_p" type="text"></td>
          </tr>
          <th scope="row">Pekerjaan Ibu</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="pekerjaan_ibu_p" type="text"></td>
          </tr>
          <th scope="row">Alamat Ayah/Ibu</th>
            <td><input class="form-control" style="width: 100%; height: 10vh;  " placeholder="...."  required name="alamat_ortu_p" type="text"></td>
          </tr>













      
         
        </tbody>
      </table>
    
      
                    </div>
         <li  style=" display: flex; " >
        <button name="cetaksuratdomisili" type="submit" class="btn btn-primary mr-3" >Simpan Dan Cetak</button>
       
      
        <button type="reset" class="btn btn-danger" >Reset</button>
      </li>
                  </form>
              </div> 
           <!-- akhir surat pernikahan -->
         </div>
        </section>

  
        <!-- batas foto 1 -->
        
<script>
  document.addEventListener('DOMContentLoaded', (event) => {
    const btndomisili = document.querySelector('#domisilibtn');
    const condomisili = document.querySelector('#domisilicon');
    const btntmampu = document.querySelector('#babtisanbtn');
    const contmampu = document.querySelector('#babtisancon');
    const sidibtn = document.querySelector('#sidibtn');
    const sidicon = document.querySelector('#sidicon');
    const peneguhanbtn = document.querySelector('#peneguhanbtn');
    const peneguhancon = document.querySelector('#peneguhancon');
    const peryataanbtn = document.querySelector('#peryataanbtn');
    const peryataancon = document.querySelector('#peryataancon');
    const kronologisbtn = document.querySelector('#kronologisbtn');
    const kronologiscon = document.querySelector('#kronologiscon');
    const permohonanbtn = document.querySelector('#permohonanbtn');
    const permohonancon = document.querySelector('#permohonancon');
    const ahlibtn = document.querySelector('#ahlibtn');
    const ahlicon = document.querySelector('#ahlicon');
    const pernikahanbtn = document.querySelector('#pernikahanbtn');
    const pernikahancon = document.querySelector('#pernikahancon');

    pernikahanbtn.addEventListener('click', function(){
     pernikahancon.style.display = 'block';
     ahlicon.style.display = 'none';
     permohonancon.style.display = 'none';
     kronologiscon.style.display = 'none';
     peryataancon.style.display = 'none';
     condomisili.style.display = 'none';
     contmampu.style.display = 'none';
     sidicon.style.display = 'none';
     peneguhancon.style.display = 'none';
    
   });

     ahlibtn.addEventListener('click', function(){
      pernikahancon.style.display = 'none';
     ahlicon.style.display = 'block';
     permohonancon.style.display = 'none';
     kronologiscon.style.display = 'none';
     peryataancon.style.display = 'none';
     condomisili.style.display = 'none';
     contmampu.style.display = 'none';
     sidicon.style.display = 'none';
     peneguhancon.style.display = 'none';
    
   });

     permohonanbtn.addEventListener('click', function(){
      pernikahancon.style.display = 'none';
     permohonancon.style.display = 'block';
     kronologiscon.style.display = 'none';
     peryataancon.style.display = 'none';
     condomisili.style.display = 'none';
     contmampu.style.display = 'none';
     sidicon.style.display = 'none';
     peneguhancon.style.display = 'none';
     ahlicon.style.display = 'none';
    
   });


    kronologisbtn.addEventListener('click', function(){

     kronologiscon.style.display = 'block';
     peryataancon.style.display = 'none';
     condomisili.style.display = 'none';
     contmampu.style.display = 'none';
     sidicon.style.display = 'none';
     peneguhancon.style.display = 'none';
     permohonancon.style.display = 'none';
     ahlicon.style.display = 'none';
     pernikahancon.style.display = 'none';
    
   });

    peryataanbtn.addEventListener('click', function(){
      
     peryataancon.style.display = 'block';
     condomisili.style.display = 'none';
     contmampu.style.display = 'none';
     sidicon.style.display = 'none';
     peneguhancon.style.display = 'none';
     kronologiscon.style.display = 'none';
     permohonancon.style.display = 'none';
     ahlicon.style.display = 'none';
     pernikahancon.style.display = 'none';
    
   });



    btndomisili.addEventListener('click', function(){
     
      condomisili.style.display = 'block';
      contmampu.style.display = 'none';
      sidicon.style.display = 'none';
      peneguhancon.style.display = 'none';
      peryataancon.style.display = 'none';
      kronologiscon.style.display = 'none';
      permohonancon.style.display = 'none';
      ahlicon.style.display = 'none';
      pernikahancon.style.display = 'none';
     
    });

    btntmampu.addEventListener('click', function(){
     
      contmampu.style.display = 'block';
      condomisili.style.display = 'none';
      sidicon.style.display = 'none';
      peneguhancon.style.display = 'none';
      peryataancon.style.display = 'none';
      kronologiscon.style.display = 'none';
      permohonancon.style.display = 'none';
      ahlicon.style.display = 'none';
      pernikahancon.style.display = 'none';
    });
    sidibtn.addEventListener('click', function(){
      
      contmampu.style.display = 'none';
      condomisili.style.display = 'none';
      sidicon.style.display = 'block';
      peneguhancon.style.display = 'none';
      peryataancon.style.display = 'none';
      kronologiscon.style.display = 'none';
      permohonancon.style.display = 'none';
      ahlicon.style.display = 'none';
      pernikahancon.style.display = 'none';
    });
    peneguhanbtn.addEventListener('click', function(){
      
      contmampu.style.display = 'none';
      condomisili.style.display = 'none';
      sidicon.style.display = 'none';
      peneguhancon.style.display = 'block';
      peryataancon.style.display = 'none';
      kronologiscon.style.display = 'none';
      permohonancon.style.display = 'none';
      ahlicon.style.display = 'none';
      pernikahancon.style.display = 'none';
    });
  });
</script>
    
       
      <!-- batas foto2 -->
     
       
        <!-- yang isi banget terkini -->
       
       
      

        <!-- yang isi akhir -->




        </div>
        
        </div>




<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
































    </div>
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