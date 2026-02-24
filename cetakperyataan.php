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
    $tanggal_lahir = tanggalIndonesia($tanggal_lahir);
    $alamat = htmlspecialchars($_POST['alamat'], ENT_QUOTES, 'UTF-8');
    $alamat_lanjutan = htmlspecialchars($_POST['alamat_lanjutan'], ENT_QUOTES, 'UTF-8');
    $telepon = htmlspecialchars($_POST['telepon'], ENT_QUOTES, 'UTF-8');
    $asal_gereja = htmlspecialchars($_POST['asal_gereja'], ENT_QUOTES, 'UTF-8');
    $date = tanggalIndonesia($date);
    
    // Untuk surat pernyataan
    $jenis_kelamin = htmlspecialchars($_POST['Jenis_Kelamin'], ENT_QUOTES, 'UTF-8');
    $JenisKelaminnya = $jenis_kelamin == 'L' ? 'Laki-Laki' : 'Perempuan';
    $agama_asal = htmlspecialchars($_POST['agama_asal'], ENT_QUOTES, 'UTF-8');
    $nama_orang_tua = htmlspecialchars($_POST['nama_orang_tua'], ENT_QUOTES, 'UTF-8');
}

// Konfigurasi mPDF untuk mendukung font Georgia
$mpdf = new \Mpdf\Mpdf([
    'default_font' => 'georgia'
]);

$html = '
<style>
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

<!-- Halaman 2: Surat Pernyataan -->
<div class="header center">
    <h2 class="bold">SURAT PERNYATAAN</h2>
</div>

<br><br>

<p>Saya yang bertanda tangan di bawah ini :</p>

<table class="table">
    <tr>
        <td width="200">Nama</td>
        <td width="10">:</td>
        <td>' . ($nama ?? '..........................................................') . '</td>
    </tr>
    <tr>
        <td>Jenis kelamin</td>
        <td>:</td>
        <td>' . ($JenisKelaminnya ?? '..........................................................') . '</td>
    </tr>
    <tr>
        <td>Tempat dan tanggal lahir</td>
        <td>:</td>
        <td>' . ($tempat_lahir ?? '............................') . ', ' . ($tanggal_lahir ?? '............................') . '</td>
    </tr>
    <tr>
        <td>Agama asal</td>
        <td>:</td>
        <td>' . ($agama_asal ?? '..........................................................') . '</td>
    </tr>
    <tr>
        <td>Alamat</td>
        <td>:</td>
        <td>' . ($alamat ?? '..........................................................') . '</td>
    </tr>
    <tr>
        <td>No. Telpon</td>
        <td>:</td>
        <td>' . ($telepon ?? '..........................................................') . '</td>
    </tr>
</table>

<br>

<p>Melalui surat ini saya menyatakan Pindah keyakinan dari Agama ' . ($agama_asal ?? '...................................') . ' menjadi Kristen dan menjadi anggota Gereja Kalimantan Evangelis (GKE) Jemaat "Pintu Elok" Pontianak.</p>

<p>Demikian Surat pernyataan ini saya buat dalam keadaan sehat jasmani dan rohani dan tanpa ada unsur paksaan dari pihak manapun.</p>

<br><br>

<table class="table">
    <tr>
        <td width="50%">
            <p>Mengetahui</p>
            <p>Orang tua</p>
            <br><br><br>
            <p class="underline">' . ($nama_orang_tua ?? '............................') . '</p>
        </td>
        <td width="50%" class="right">
            <p>Pontianak, ' . ($date ?? '............................') . '</p>
            <p>Yang menyatakan</p>
            <br><br><br>
            <p class="underline">' . ($nama ?? '............................') . '</p>
        </td>
    </tr>
</table>
';

// Menghapus semua output buffer sebelum mengirim PDF
ob_end_clean();

$mpdf->WriteHTML($html);
$mpdf->Output('permohonan_warga_jemaat.pdf', 'I');
?>