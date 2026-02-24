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
$telepon = '';
$tempat_lahir = '';
$tanggal_lahir = '';
$jenis_kelamin = '';
$pekerjaan = '';
$nama_ayah = '';
$nama_ibu = '';
$nasperingatan = '';
$nasperingatan_lanjutan = '';
$telepon_pontianak = '';
$alamat_asal = '';
$alamat_asal_lanjutan = '';
$asal_jemaat = '';

if (isset($_POST['cetakpeneguhan'])) {
    // Sanitize and get form data
    $nama = htmlspecialchars($_POST['nama'], ENT_QUOTES, 'UTF-8');
    $telepon = htmlspecialchars($_POST['telepon'], ENT_QUOTES, 'UTF-8');
    $tempat_lahir = htmlspecialchars($_POST['tempat_lahir'], ENT_QUOTES, 'UTF-8');
    $tanggal_lahir = $_POST['tanggal_lahir'] ?? '1970-01-01';
    $tanggal_lahir_formatted = tanggalIndonesia($tanggal_lahir);
    $jenis_kelamin = htmlspecialchars($_POST['jenis_kelamin'], ENT_QUOTES, 'UTF-8');
    $pekerjaan = htmlspecialchars($_POST['pekerjaan'], ENT_QUOTES, 'UTF-8');
    $nama_ayah = htmlspecialchars($_POST['nama_ayah'], ENT_QUOTES, 'UTF-8');
    $nama_ibu = htmlspecialchars($_POST['nama_ibu'], ENT_QUOTES, 'UTF-8');
    $nasperingatan = htmlspecialchars($_POST['nasperingatan'], ENT_QUOTES, 'UTF-8');
    $yangmeneguhkan = htmlspecialchars($_POST['yangmeneguhkan'], ENT_QUOTES, 'UTF-8');
    $telepon_pontianak = htmlspecialchars($_POST['telepon_pontianak'], ENT_QUOTES, 'UTF-8');
    $alamat_asal = htmlspecialchars($_POST['alamat_asal'], ENT_QUOTES, 'UTF-8');
    $tglpelaksana = htmlspecialchars($_POST['tglpelaksana'], ENT_QUOTES, 'UTF-8');
    $tanggal_lahir_formatted_laksana = tanggalIndonesia($tglpelaksana);
    $naskotbah = htmlspecialchars($_POST['naskotbah'], ENT_QUOTES, 'UTF-8');
    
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
        vertical-align: top;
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
    .divider {
        border-bottom: 1px solid #000;
        margin: 5px 0;
    }
    .footnote {
        font-size: 10px;
        margin-top: 30px;
    }
    .signatures {
        width: 100%;
        margin-top: 30px;
    }
    .signature-left {
        float: left;
        width: 45%;
        text-align: center;
    }
    .signature-right {
        float: right;
        width: 45%;
        text-align: center;
    }
    .clearfix {
        clear: both;
    }
</style>

<table style="width: 100%; border-collapse: collapse;">
    <tr>
        <td style="width: 100px; vertical-align: top; margin-top: -20rem;" >
            <img src="pages/img/LOGO_GKE.png" style="width: 150px; height: auto; margin-top: -2.5rem;" />
        </td>
        <td style="text-align: center;">
            <h1>BIODATA</h1>
            <h1>PENEGUHAN SIDI</h1>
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
        <td>Tempat, Tgl. Lahir</td>
        <td>:</td>
        <td>'. ($tempat_lahir ? $tempat_lahir : '………………………………………') .', '. ($tanggal_lahir_formatted ?? '………………………………………') .'</td>
    </tr>
    <tr>
        <td>3.</td>
        <td>Jenis Kelamin</td>
        <td>:</td>
        <td>'. ($jenis_kelamin ?: '………………………………………………………………………') .'</td>
    </tr>
    <tr>
        <td>4.</td>
        <td>Pekerjaan</td>
        <td>:</td>
        <td>'. ($pekerjaan ?: '………………………………………………………………………') .'</td>
        <tr>
        <td>5.</td>
        <td>Alamat</td>
        <td>:</td>
        <td>'. ($alamat_asal ?: '. ……………………………………………………………………') .'</td>
    </tr>
    </tr>
    <tr>
    <td></td>
    <td></td>
    <td></td>
    <td>No. Telepon/HP : '. ($telepon ?: '………………………………………………………………………') .'</td>
  
</tr>
    <tr>
        <td>6.</td>
        <td>Nama Orang Tua :</td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td>1. A y a h</td>
        <td>:</td>
        <td>'. ($nama_ayah ?: '………………………………………………………………………') .'</td>
    </tr>
    <tr>
        <td></td>
        <td>2. I b u</td>
        <td>:</td>
        <td>'. ($nama_ibu ?: '……………...………………………………………………………') .'</td>
    </tr>
    <tr>
        <td>7.</td>
        <td>Nas Peringatan</td>
        <td>:</td>
        <td>'. ($nasperingatan ?: '…………………………………………………...…………………') .'</td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
     
    </tr>

    <tr>
        <td>8.</td>
        <td>Nas Kotbah</td>
        <td>:</td>
        <td>'. ($naskotbah ?: '. ……………………………………………………………………') .'</td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        
    </tr>

    <tr>
    <td>9.</td>
    <td>Yang Meneguhkan</td>
    <td>:</td>
    <td>'. ($yangmeneguhkan ?: '………………………………………………………………...……') .'</td>
</tr>
<tr>
<td>10.</td>
<td>Tgl. Pelaksana</td>
<td>:</td>
<td>'. ($tanggal_lahir_formatted_laksana ?: '………………………………………………………………...……') .'</td>
</tr>
</table>
<br><br>
<div class="signatures">
    <div class="signature-left">
        <p>Mengetahui ;</p>
        <p>Orang Tua / Wali</p>
        <br><br>
        <p class="underline">. . . . . . . . . . . . . . . . . . . . . . . .</p>
        <p>N a m a</p>
    </div>
    
    <div class="signature-right">
        <p>Pontianak, '. ($current_date ?? '.........................................') .'</p>
        <p>Hormat saya,</P>
        <br><br><br>
        <p class="underline">'. ($nama ?? '.........................................') .'</p>
 
    </div>
    
    <div class="clearfix"></div>
</div>

<div class="footnote">
    <p><strong>Catatan :</strong></p>
    <p>1. Biodata diisi dengan huruf cetak</p>
    <p>2. Pas foto ukuran 2 x 3 = (2 lbr)</p>
    <p>3. Biaya administrasi Sidi sebesar Rp. 50.000</p>
</div>
';

// Clear all output buffer before sending PDF
ob_end_clean();

$mpdf->WriteHTML($html);
$mpdf->Output('biodata_katekisasi_sidi.pdf', 'I');
?>