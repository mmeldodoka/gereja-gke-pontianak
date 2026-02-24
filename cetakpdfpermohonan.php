<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/vendor/autoload.php'; // Pastikan path ini sesuai dengan instalasi mPDF kamu

// Memulai output buffering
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

// Fungsi untuk mengubah tanggal menjadi format Indonesia
function tanggalIndonesia($tanggal) {
    global $bulanIndonesia;
    $timestamp = strtotime($tanggal);
    $bulan = date('F', $timestamp); // Ambil bulan dalam bahasa Inggris
    $bulan = $bulanIndonesia[$bulan]; // Ganti dengan bulan dalam bahasa Indonesia
    return date('d', $timestamp) . ' ' . $bulan . ' ' . date('Y', $timestamp);
}

if (isset($_POST['cetaksuratdomisili'])) {
    $nama = htmlspecialchars($_POST['nama'], ENT_QUOTES, 'UTF-8');
    $tempat_lahir = htmlspecialchars($_POST['tempat_lahir'], ENT_QUOTES, 'UTF-8');
    $tanggal_lahir = $_POST['tanggal_lahir'] ?? '1970-01-01';
    $tempat_lahir_l = htmlspecialchars($_POST['tempat_lahir_l'] ?? '', ENT_QUOTES, 'UTF-8');
    $tanggal_lahir = tanggalIndonesia($tanggal_lahir);
    $alamat = htmlspecialchars($_POST['alamat'], ENT_QUOTES, 'UTF-8');
    $alamat_lanjutan = htmlspecialchars($_POST['alamat_lanjutan'], ENT_QUOTES, 'UTF-8');
    $telepon = htmlspecialchars($_POST['telepon'], ENT_QUOTES, 'UTF-8');
    $asal_gereja = htmlspecialchars($_POST['asal_gereja'], ENT_QUOTES, 'UTF-8');
    $date = tanggalIndonesia($date);
    
    // Untuk surat pernyataan
    $jenis_kelamin = htmlspecialchars($_POST['jenis_kelamin'], ENT_QUOTES, 'UTF-8');
    $agama_asal = htmlspecialchars($_POST['agama_asal'], ENT_QUOTES, 'UTF-8');
    $nama_orang_tua = htmlspecialchars($_POST['nama_orang_tua'], ENT_QUOTES, 'UTF-8');
}

// Konfigurasi mPDF untuk mendukung font Georgia
$mpdf = new \Mpdf\Mpdf([
    'default_font' => 'georgia'
]);

$html = '
<style>
.nomornnnya{
    padding-left:10px;
}
    body {
        font-family: Georgia, serif;
        font-size: 12px;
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
    .page-break {
        page-break-after: always;
    }
</style>

<!-- Halaman 1: Surat Permohonan -->
<div class="header center">
    <h2 class="bold">PERMOHONAN MENJADI WARGA JEMAAT</h2>
    <h2 class="bold">GKE "PINTU ELOK" PONTIANAK</h2>
</div>

<br><br>

<p>
Kepada Yth :<br>
<span class="bold">Majelis Jemaat GKE "Pintu Elok" Pontianak</span><br>
Di –<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pontianak
</p>

<br>

<p>Dengan hormat,</p>

<p>Yang bertandatangan dibawah ini :</p>

<table class="table">
    <tr>
        <td width="200">N a m a</td>
        <td width="10">:</td>
        <td>' . ($nama ?? '..........................................................') . '</td>
    </tr>
    <tr>
        <td>Tempat Tanggal Lahir</td>
        <td>:</td>
        <td>' . ($tempat_lahir ?? '............................') . ', ' . ($tanggal_lahir ?? '............................') . '</td>
    </tr>
    <tr>
        <td>Alamat</td>
        <td>:</td>
        <td>' . ($alamat ?? '..........................................................') . '</td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td>' . ($alamat_lanjutan ?? '..........................................................') . '</td>
    </tr>
    <tr>
        <td>No. Telpon/HP</td>
        <td>:</td>
        <td>' . ($telepon ?? '..........................................................') . '</td>
    </tr>
    <tr>
        <td>Asal Gereja</td>
        <td>:</td>
        <td>' . ($asal_gereja ?? '..........................................................') . '</td>
    </tr>
</table>

<br>

<p>Dengan ini mengajukan permohonan untuk menjadi Warga Gereja Jemaat GKE "Pintu Elok" Pontianak di Jl. A. Yani No. 52 Pontianak, bersama ini juga dilampirkan :</p>

<p class="nomornnnya">
1. Surat Atestasi / Surat Pindah dari gereja asal<br>
2. Fotocopy Kartu Keluarga (KK)<br>
3. Blangko Kartu Keanggotaan Jemaat
</p>

<p>Demikian surat permohonan ini disampaikan, atas perhatiannya diucapkan terimakasih.</p>

<div class="signature right">
    <p>Pontianak, ' . ($date ?? '............................') . '</p>
    <br><br><br>
    <p class="underline">' . ('............................') . '</p>
    <p>Kepala Keluarga</p>
</div>



';

// Menghapus semua output buffer sebelum mengirim PDF
ob_end_clean();

$mpdf->WriteHTML($html);
$mpdf->Output('permohonan_warga_jemaat.pdf', 'I');
?>