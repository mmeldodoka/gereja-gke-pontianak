<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/vendor/autoload.php'; // Make sure this path matches your mPDF installation

// Start output buffering
ob_start();

$date = date('Y-m-d');
$bulanIndonesia = [
    'January' => 'Januari',
    'February' => 'Februari',
    'March' => 'Maret',
    'April' => 'April',
    'May' => 'Mei',
    'June' => 'Juni',
    'July' => 'Juli',
    'August' => 'Agustus',
    'September' => 'September',
    'October' => 'Oktober',
    'November' => 'November',
    'December' => 'Desember'
];

// Function to convert date to Indonesian format
function tanggalIndonesia($tanggal) {
    global $bulanIndonesia;
    $timestamp = strtotime($tanggal);
    $bulan = date('F', $timestamp); // Get month in English
    $bulan = $bulanIndonesia[$bulan]; // Replace with month in Indonesian
    return date('d', $timestamp) . ' ' . $bulan . ' ' . date('Y', $timestamp);
}

// Initialize variables with default empty values
$nama = '';
$jenis_kelamin = '';
$tempat_lahir = '';
$tanggal_lahir = '';
$nama_ayah = '';
$nama_ibu = '';
$alamat = '';
$alamat_lanjutan = '';
$telepon = '';
$saksi1 = '';
$saksi2 = '';
$tanggal_pelaksanaan = '';
$petugas = '';
$jabatan = '';
$nas_kotbah = '';

if (isset($_POST['cetakbaptisan'])) {
    // Sanitize and get form data
    $nama = htmlspecialchars($_POST['nama'], ENT_QUOTES, 'UTF-8');
    $jenis_kelamin = htmlspecialchars($_POST['jenis_kelamin'], ENT_QUOTES, 'UTF-8');
    $tempat_lahir = htmlspecialchars($_POST['tempat_lahir'], ENT_QUOTES, 'UTF-8');
    $tanggal_lahir = $_POST['tanggal_lahir'] ?? '1970-01-01';
    $tanggal_lahir_formatted = tanggalIndonesia($tanggal_lahir);
    $nama_ayah = htmlspecialchars($_POST['nama_ayah'], ENT_QUOTES, 'UTF-8');
    $nama_ibu = htmlspecialchars($_POST['nama_ibu'], ENT_QUOTES, 'UTF-8');
    $alamat = htmlspecialchars($_POST['alamat'], ENT_QUOTES, 'UTF-8');
    $alamat_lanjutan = htmlspecialchars($_POST['alamat_lanjutan'], ENT_QUOTES, 'UTF-8');
    $telepon = htmlspecialchars($_POST['telepon'], ENT_QUOTES, 'UTF-8');
    $saksi1 = htmlspecialchars($_POST['saksi1'], ENT_QUOTES, 'UTF-8');
    $saksi2 = htmlspecialchars($_POST['saksi2'], ENT_QUOTES, 'UTF-8');
    $tanggal_pelaksanaan = htmlspecialchars($_POST['tanggal_pelaksanaan'], ENT_QUOTES, 'UTF-8');
    $petugas = htmlspecialchars($_POST['petugas'], ENT_QUOTES, 'UTF-8');
    $jabatan = htmlspecialchars($_POST['jabatan'], ENT_QUOTES, 'UTF-8');
    $nas_kotbah = htmlspecialchars($_POST['nas_kotbah'], ENT_QUOTES, 'UTF-8');
    
    $current_date = tanggalIndonesia($date);
}

// Configure mPDF to support Georgia font
$mpdf = new \Mpdf\Mpdf([
    'default_font' => 'georgia'
]);

$html = '
<style>
    body {
        font-family: Georgia, serif;
        font-size: 14px;
        line-height: 1.5;
    }
    .header {
        text-align: center;
        margin-bottom: 20px;
    }
    .header h2, .header h3, .header h4, .header p {
        margin: 2px;
    }
    .content {
        margin-top: 10px;
    }
    .content p {
        line-height: 1.6;
        margin: 5px 0;
    }
    .table {
        width: 100%;
        border-collapse: collapse;
    }
    .table td {
        padding: 5px;
    }
    .center {
        text-align: center;
    }
    .right {
        text-align: right;
    }
    .bold {
        font-weight: bold;
    }
    .underline {
        text-decoration: underline;
    }
    .signature {
        margin-top: 20px;
    }
    .signature p {
        margin: 0;
    }
    .divider {
        border-bottom: 1px solid #000;
        margin: 5px 0;
    }
    .footnote {
        font-size: 10px;
        margin-top: 30px;
    }
    .table td {
        padding-left: 5px; /* Mengatur jarak antara kolom */
     }
     
     .table th {
        padding-right: 10px; /* Mengatur jarak antara label dan titik dua */
     }
         hr {
             height: 4px; /* Mengatur ketebalan garis */
             color: #000000; /* Mengatur warna garis */
             border: none; /* Menghilangkan border default */
             margin: 20px 0; /* Mengatur jarak atas dan bawah garis */
         }
         p {
             font-size: small;
         }
         .center {
             text-align: center;
         }
         .left {
             text-align: left;
         }
         .table {
             width: 100%;
             border-collapse: collapse;
         }
         .table td {
             padding: 5px;
         }
         .table th {
             text-align: left;
             padding-right: 10px;
         }
         .bold {
             font-weight: bold;
         }
         .underline {
             text-decoration: underline;
         }
</style>


<table style="width: 100%; border-collapse: collapse;">
    <tr>
        <td style="width: 100px; vertical-align: top; margin-top: -20rem;" >
            <img src="pages/img/LOGO_GKE.png" style="width: 150px; height: auto; margin-top: -2.5rem;" />
        </td>
        <td style="text-align: center;">
            <h1>BIODATA</h1>
            <h1>BAPTISAN KUDUS</h1>
            <h2>Jemaat GKE "Pintu Elok" Pontianak </h2>
           <br>
            ========================================================
        </td>
    </tr>
</table>



<br><br>

<table class="table">
    <tr>
        <td width="40">1.</td>
        <td width="200">Nama lengkap</td>
        <td width="10">:</td>
        <td>'. ($nama ?: '………………………………………………………………………') .'</td>
    </tr>
    <tr>
        <td>2.</td>
        <td>Jenis Kelamin</td>
        <td>:</td>
        <td>'. ($jenis_kelamin ?: '………………………………………………………………………') .'</td>
    </tr>
    <tr>
        <td>3.</td>
        <td>Tempat, Tgl. Lahir</td>
        <td>:</td>
        <td>'. ($tempat_lahir ? $tempat_lahir : '………………………………………') .', '. ($tanggal_lahir_formatted ?? '………………………………………') .'</td>
    </tr>
    <tr>
        <td>4.</td>
        <td>Nama Orang Tua :</td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td>- A y a h</td>
        <td>:</td>
        <td>'. ($nama_ayah ?: '………………………………………………………………………') .'</td>
    </tr>
    <tr>
        <td></td>
        <td>- I b u</td>
        <td>:</td>
        <td>'. ($nama_ibu ?: '……………...………………………………………………………') .'</td>
    </tr>
    <tr>
        <td>5.</td>
        <td>A l a m a t</td>
        <td>:</td>
        <td>'. ($alamat ?: '…………………………………………………...…………………') .'</td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
       
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td>No. Telepon/HP : '. ($telepon ?: '…………………………………......................…') .'</td>
    </tr>
    <tr>
        <td>6.</td>
        <td>Nama Saksi</td>
        <td>:</td>
        <td>1. '. ($saksi1 ?: '……………………………………………………………………') .'</td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td>2. '. ($saksi2 ?: '………………………………………………………..…………') .'</td>
    </tr>
    <tr>
        <td>7.</td>
        <td>Tanggal Pelaksanaan</td>
        <td>:</td>
        <td>'. ($tanggal_pelaksanaan ?: '………………………………………………………………...……') .'</td>
    </tr>
    <tr>
        <td>8.</td>
        <td>Petugas Yang Melaksanakan</td>
        <td>:</td>
        <td>'. ($petugas ?: '…………………………………………………………..…………') .'</td>
    </tr>
    <tr>
        <td>9.</td>
        <td>Jabatan</td>
        <td>:</td>
        <td>'. ($jabatan ?: '……………………………………………..………………………') .'</td>
    </tr>
    <tr>
        <td>10.</td>
        <td>Nas Kotbah</td>
        <td>:</td>
        <td>'. ($nas_kotbah ?: '……………………………..………………………………………') .'</td>
    </tr>
</table>

<br>
<br>
<br>
<br>
<br>

<div class="signature" style="float: right; width: 50%; text-align: center;">
    <p>Pontianak, '. ($current_date ?? '. . . . . . . .  . . . . . . . . .  . . . . .') .'</p>
    <br><br><br><br>
    <p>. . . . . . . . . . . . . . . . . . . . . . . . . . . . . . . . ..</p>
    <p>Nama & tanda tangan orang tua/wali</p>
</div>
<br>
<br>
<br>
<br>
<br>
<br>


<div class="footnote">
    <p><strong>Catatan :</strong></p>
    <p>1. Poin 7 – 10 diisi oleh Majelis</p>
    <p>2. Daftar isian ditulis dengan huruf cetak</p>
    <p>3. Administrasi Kartu Baptis Rp. 50.000,-</p>
</div>
';

// Clear all output buffer before sending PDF
ob_end_clean();

$mpdf->WriteHTML($html);
$mpdf->Output('biodata_baptisan_kudus.pdf', 'I');
?>