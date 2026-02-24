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
    // Data permohonan
    $tanggal_nikah = htmlspecialchars($_POST['tanggal_nikah'] ?? '', ENT_QUOTES, 'UTF-8');
    $tanggal_nikah_indo = !empty($tanggal_nikah) ? tanggalIndonesia($tanggal_nikah) : '';
    $hari_nikah = htmlspecialchars($_POST['hari_nikah'] ?? '', ENT_QUOTES, 'UTF-8');
    $jam_nikah = htmlspecialchars($_POST['jam_nikah'] ?? '', ENT_QUOTES, 'UTF-8');
    $tempat_nikah = htmlspecialchars($_POST['tempat_nikah'] ?? '', ENT_QUOTES, 'UTF-8');
    
    // Data mempelai laki-laki
    $nama_l = htmlspecialchars($_POST['nama_l'] ?? '', ENT_QUOTES, 'UTF-8');
    $tempat_lahir_l = htmlspecialchars($_POST['tempat_lahir_l'] ?? '', ENT_QUOTES, 'UTF-8');
    $tanggal_lahir_l = $_POST['tanggal_lahir_l'] ?? '';
    $tanggal_lahir_l_indo = !empty($tanggal_lahir_l) ? tanggalIndonesia($tanggal_lahir_l) : '';
    $tempat_baptis_l = htmlspecialchars($_POST['tempat_baptis_l'] ?? '', ENT_QUOTES, 'UTF-8');
    $tanggal_baptis_l = $_POST['tanggal_baptis_l'] ?? '';
    $tanggal_baptis_l_indo = !empty($tanggal_baptis_l) ? tanggalIndonesia($tanggal_baptis_l) : '';
    $tempat_sidi_l = htmlspecialchars($_POST['tempat_sidi_l'] ?? '', ENT_QUOTES, 'UTF-8');
    $tanggal_sidi_l = $_POST['tanggal_sidi_l'] ?? '';
    $tanggal_sidi_l_indo = !empty($tanggal_sidi_l) ? tanggalIndonesia($tanggal_sidi_l) : '';
    $warga_negara_l = htmlspecialchars($_POST['warga_negara_l'] ?? '', ENT_QUOTES, 'UTF-8');
    $suku_l = htmlspecialchars($_POST['suku_l'] ?? '', ENT_QUOTES, 'UTF-8');
    $pendidikan_l = htmlspecialchars($_POST['pendidikan_l'] ?? '', ENT_QUOTES, 'UTF-8');
    $pekerjaan_l = htmlspecialchars($_POST['pekerjaan_l'] ?? '', ENT_QUOTES, 'UTF-8');
    $alamat_l = htmlspecialchars($_POST['alamat_l'] ?? '', ENT_QUOTES, 'UTF-8');
    $alamat_lanjutan_l = htmlspecialchars($_POST['alamat_lanjutan_l'] ?? '', ENT_QUOTES, 'UTF-8');
    $kontak_l = htmlspecialchars($_POST['kontak_l'] ?? '', ENT_QUOTES, 'UTF-8');
    
    // Data orangtua laki-laki
    $nama_ayah_l = htmlspecialchars($_POST['nama_ayah_l'] ?? '', ENT_QUOTES, 'UTF-8');
    $nama_ibu_l = htmlspecialchars($_POST['nama_ibu_l'] ?? '', ENT_QUOTES, 'UTF-8');
    $pekerjaan_ayah_l = htmlspecialchars($_POST['pekerjaan_ayah_l'] ?? '', ENT_QUOTES, 'UTF-8');
    $pekerjaan_ibu_l = htmlspecialchars($_POST['pekerjaan_ibu_l'] ?? '', ENT_QUOTES, 'UTF-8');
    $alamat_ortu_l = htmlspecialchars($_POST['alamat_ortu_l'] ?? '', ENT_QUOTES, 'UTF-8');
    $alamat_ortu_lanjutan_l = htmlspecialchars($_POST['alamat_ortu_lanjutan_l'] ?? '', ENT_QUOTES, 'UTF-8');
    
    // Data mempelai perempuan
    $nama_p = htmlspecialchars($_POST['nama_p'] ?? '', ENT_QUOTES, 'UTF-8');
    $tempat_lahir_p = htmlspecialchars($_POST['tempat_pahir_p'] ?? '', ENT_QUOTES, 'UTF-8');
    $tanggal_lahir_p = $_POST['tanggal_pahir_p'] ?? '';
    $tanggal_lahir_p_indo = !empty($tanggal_lahir_p) ? tanggalIndonesia($tanggal_lahir_p) : '';
    $tempat_baptis_p = htmlspecialchars($_POST['tempat_baptis_p'] ?? '', ENT_QUOTES, 'UTF-8');
    $tanggal_baptis_p = $_POST['tanggal_baptis_p'] ?? '';
    $tanggal_baptis_p_indo = !empty($tanggal_baptis_p) ? tanggalIndonesia($tanggal_baptis_p) : '';
    $tempat_sidi_p = htmlspecialchars($_POST['tempat_sidi_p'] ?? '', ENT_QUOTES, 'UTF-8');
    $tanggal_sidi_p = $_POST['tanggal_sidi_p'] ?? '';
    $tanggal_sidi_p_indo = !empty($tanggal_sidi_p) ? tanggalIndonesia($tanggal_sidi_p) : '';
    $warga_negara_p = htmlspecialchars($_POST['warga_negara_p'] ?? '', ENT_QUOTES, 'UTF-8');
    $suku_p = htmlspecialchars($_POST['suku_p'] ?? '', ENT_QUOTES, 'UTF-8');
    $pendidikan_p = htmlspecialchars($_POST['pendidikan_p'] ?? '', ENT_QUOTES, 'UTF-8');
    $pekerjaan_p = htmlspecialchars($_POST['pekerjaan_p'] ?? '', ENT_QUOTES, 'UTF-8');
    $alamat_p = htmlspecialchars($_POST['alamat_p'] ?? '', ENT_QUOTES, 'UTF-8');
    $alamat_lanjutan_p = htmlspecialchars($_POST['alamat_lanjutan_p'] ?? '', ENT_QUOTES, 'UTF-8');
    $kontak_p = htmlspecialchars($_POST['kontak_p'] ?? '', ENT_QUOTES, 'UTF-8');
    
    // Data orangtua perempuan
    $nama_ayah_p = htmlspecialchars($_POST['nama_ayah_p'] ?? '', ENT_QUOTES, 'UTF-8');
    $nama_ibu_p = htmlspecialchars($_POST['nama_ibu_p'] ?? '', ENT_QUOTES, 'UTF-8');
    $pekerjaan_ayah_p = htmlspecialchars($_POST['pekerjaan_ayah_p'] ?? '', ENT_QUOTES, 'UTF-8');
    $pekerjaan_ibu_p = htmlspecialchars($_POST['pekerjaan_ibu_p'] ?? '', ENT_QUOTES, 'UTF-8');
    $alamat_ortu_p = htmlspecialchars($_POST['alamat_ortu_p'] ?? '', ENT_QUOTES, 'UTF-8');
    $alamat_ortu_lanjutan_p = htmlspecialchars($_POST['alamat_ortu_lanjutan_p'] ?? '', ENT_QUOTES, 'UTF-8');
    
    // Tanggal surat permohonan
    $tanggal_surat = htmlspecialchars($_POST['tanggal_surat'] ?? $date, ENT_QUOTES, 'UTF-8');
    $tanggal_surat_indo = tanggalIndonesia($tanggal_surat);
}

// Konfigurasi mPDF untuk mendukung font Georgia
$mpdf = new \Mpdf\Mpdf([
    'default_font' => 'georgia',
    'format' => 'A4'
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

<div class="header center">
    <h2 class="bold">PERMOHONAN</h2>
    <h2 class="bold">PEMBERKATAN NIKAH</h2>
</div>

<br>

<p>Kepada Yth. :</p>

<p> <b>Majelis Pekerja Harian<b/></p>
<p><b>Majelis Jemaat GKE Pintu Elok Pontianak<b/></p>
<p>di-</p>
<p>Pontianak</p>

<br>

<p>Salam sejahtera dalam Yesus Kristus !</p>

<p>Dengan kerendahan hati dan rasa hormat, kami memohon kesediaan Majelis Jemaat GKE "Pintu Elok" Pontianak kiranya berkenan memberikan pelayanan peneguhan dan pemberkatan nikah kami sesuai dengan Peraturan Gereja Kalimantan Evangelis yang berlaku, waktu pelaksanaannya pada :</p>

<table class="table">
    <tr>
        <td width="200">Hari / Tanggal</td>
        <td width="10">:</td>
        <td>' . ($hari_nikah ?? '........................') . (!empty($hari_nikah) && !empty($tanggal_nikah_indo) ? ', ' : '') . ($tanggal_nikah_indo ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Pukul</td>
        <td>:</td>
        <td>' . ($jam_nikah ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Tempat</td>
        <td>:</td>
        <td>' . ($tempat_nikah ?? '........................') . '</td>
    </tr>
</table>

<p>Adapun data kami kedua mempelai yang akan diberkati pernikahannya adalah sebagai berikut :</p>

<p class="bold">1. Mempelai Laki – laki</p>
<table class="table">
    <tr>
        <td width="200">Nama</td>
        <td width="10">:</td>
        <td>' . ($nama_l ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Tempat / Tanggal Lahir</td>
        <td>:</td>
        <td>' . ($tempat_lahir_l ?? '........................') . (!empty($tempat_lahir_l) && !empty($tanggal_lahir_l_indo) ? ' / ' : '') . ($tanggal_lahir_l_indo ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Tempat / Tanggal Baptis</td>
        <td>:</td>
        <td>' . ($tempat_baptis_l ?? '........................') . (!empty($tempat_baptis_l) && !empty($tanggal_baptis_l_indo) ? ' / ' : '') . ($tanggal_baptis_l_indo ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Tempat / Tanggal Sidi</td>
        <td>:</td>
        <td>' . ($tempat_sidi_l ?? '........................') . (!empty($tempat_sidi_l) && !empty($tanggal_sidi_l_indo) ? ' / ' : '') . ($tanggal_sidi_l_indo ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Warga Negara / Suku</td>
        <td>:</td>
        <td>' . ($warga_negara_l ?? '........................') . (!empty($warga_negara_l) && !empty($suku_l) ? ' / ' : '') . ($suku_l ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Pendidikan Terakhir</td>
        <td>:</td>
        <td>' . ($pendidikan_l ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Pekerjaan</td>
        <td>:</td>
        <td>' . ($pekerjaan_l ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Alamat (sesuai KTP)</td>
        <td>:</td>
        <td>' . ($alamat_l ?? '........................') . '</td>
    </tr>
  
    <tr>
        <td>Nomor HP/WA/Email</td>
        <td>:</td>
        <td>' . ($kontak_l ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Nama Orang Tua</td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>- Ayah</td>
        <td>:</td>
        <td>' . ($nama_ayah_l ?? '........................') . '</td>
    </tr>
    <tr>
        <td>- Ibu</td>
        <td>:</td>
        <td>' . ($nama_ibu_l ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Pekerjaan Orang Tua</td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>- Ayah</td>
        <td>:</td>
        <td>' . ($pekerjaan_ayah_l ?? '........................') . '</td>
    </tr>
    <tr>
        <td>- Ibu</td>
        <td>:</td>
        <td>' . ($pekerjaan_ibu_l ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Alamat (sesuai KTP)</td>
        <td>:</td>
        <td>' . ($alamat_ortu_l ?? '........................') . '</td>
    </tr>

</table>
<br>
<br>
<br>
<p class="bold">2. Mempelai Perempuan</p>
<table class="table">
    <tr>
        <td width="200">Nama</td>
        <td width="10">:</td>
        <td>' . ($nama_p ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Tempat / Tanggal Lahir</td>
        <td>:</td>
        <td>' . ($tempat_lahir_p ?? '........................') . (!empty($tempat_lahir_p) && !empty($tanggal_lahir_p_indo) ? ' / ' : '') . ($tanggal_lahir_p_indo ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Tempat / Tanggal Baptis</td>
        <td>:</td>
        <td>' . ($tempat_baptis_p ?? '........................') . (!empty($tempat_baptis_p) && !empty($tanggal_baptis_p_indo) ? ' / ' : '') . ($tanggal_baptis_p_indo ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Tempat / Tanggal Sidi</td>
        <td>:</td>
        <td>' . ($tempat_sidi_p ?? '........................') . (!empty($tempat_sidi_p) && !empty($tanggal_sidi_p_indo) ? ' / ' : '') . ($tanggal_sidi_p_indo ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Warga Negara / Suku</td>
        <td>:</td>
        <td>' . ($warga_negara_p ?? '........................') . (!empty($warga_negara_p) && !empty($suku_p) ? ' / ' : '') . ($suku_p ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Pendidikan Terakhir</td>
        <td>:</td>
        <td>' . ($pendidikan_p ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Pekerjaan</td>
        <td>:</td>
        <td>' . ($pekerjaan_p ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Alamat (sesuai KTP)</td>
        <td>:</td>
        <td>' . ($alamat_p ?? '........................') . '</td>
    </tr>

    <tr>
        <td>Nomor HP/WA/Email</td>
        <td>:</td>
        <td>' . ($kontak_p ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Nama Orang Tua</td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>- Ayah</td>
        <td>:</td>
        <td>' . ($nama_ayah_p ?? '........................') . '</td>
    </tr>
    <tr>
        <td>- Ibu</td>
        <td>:</td>
        <td>' . ($nama_ibu_p ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Pekerjaan Orang Tua</td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>- Ayah</td>
        <td>:</td>
        <td>' . ($pekerjaan_ayah_p ?? '........................') . '</td>
    </tr>
    <tr>
        <td>- Ibu</td>
        <td>:</td>
        <td>' . ($pekerjaan_ibu_p ?? '........................') . '</td>
    </tr>
    <tr>
        <td>Alamat (sesuai KTP)</td>
        <td>:</td>
        <td>' . ($alamat_ortu_p ?? '........................') . '</td>
    </tr>

</table>

<p>Demikian permohonan ini disampaikan, atas kesediaan dari Majelis Jemaat GKE "Pintu Elok" Pontianak kami ucapkan terima kasih.</p>

<div class="right">
    <p>Pontianak, ' . ($tanggal_surat_indo ?? tanggalIndonesia($date)) . '</p>
</div>

<p>Hormat kami yang memohon,</p>

<table class="table" style="margin-top: 30px;">
    <tr>
        <td width="50%" style="text-align: center;">
            <p style="margin-bottom: 60px;">-------------------------------------------------</p>
            <p>Mempelai Laki – Laki</p>
        </td>
        <td width="50%" style="text-align: center;">
            <p style="margin-bottom: 60px;">-------------------------------------------------</p>
            <p>Mempelai Perempuan</p>
        </td>
    </tr>
</table>

<p>Mengetahui;</p>
<p>Orang Tua / Wali kedua mempelai</p>

<table class="table" style="margin-top: 20px;">
    <tr>
        <td width="50%" style="text-align: center;">
            <p style="margin-bottom: 60px;">-------------------------------------------------</p>
            <p>Ayah</p>
        </td>
        <td width="50%" style="text-align: center;">
            <p style="margin-bottom: 60px;">-------------------------------------------------</p>
            <p>Ayah</p>
        </td>
    </tr>
    <tr>
        <td width="50%" style="text-align: center;">
            <p style="margin-bottom: 60px;">-------------------------------------------------</p>
            <p>Ibu</p>
        </td>
        <td width="50%" style="text-align: center;">
            <p style="margin-bottom: 60px;">-------------------------------------------------</p>
            <p>Ibu</p>
        </td>
    </tr>
</table>

<div class="page-break"></div>

<p class="bold">Lampiran masing-masing calon mempelai :</p>
<ol>
    <li>Fotocopy Surat Baptis dan Sidi (2 lbr)</li>
    <li>Fotocopy Kartu Tanda Penduduk (KTP) dan Kartu Keluarga (KK) = (2 lbr)</li>
    <li>Fotocopy Akta Kelahiran = (2 lbr)</li>
    <li>Fotocopy KTP orang tua/wali = (2 lbr)</li>
    <li>Pas foto gandeng berwarna (ukuran 3 x4 dan 4x6) = (2 lbr)</li>
    <li>Surat Penyerahan / Pelimpahan dari Resort/Jemaat tempat asal</li>
    <li>Surat Pernyataan (bermaterai) jika non-Kristen atau berasal dari gereja lain</li>
    <li>Surat Persetujuan dari orang tua (bermaterai) jika non-Kristen atau berasal dari gereja lain</li>
    <li>Surat Ijin Atasan / Komandan bagi TNI dan Polri</li>
    <li>Fotocopy Surat Keterangan / Akta Perceraian / Kematian bagi calon yang sudah pernah menikah.</li>
    <li>Biaya administrasi gereja sebesar RP. 250.000,-</li>
</ol>

<div class="header center"  style="margin-top: 30px;">
    <p class="bold">LIST LAMPIRAN PERSYARATAN NIKAH GEREJA :</p>
    <br>
    <table style="margin-top: 30px;" class="table" border="1" style="width: 100%;">
        <tr>
            <th>NO</th>
            <th>SYARAT</th>
            <th>SATUAN</th>
            <th colspan="2">LAKI-LAKI</th>
            <th colspan="2">PEREMPUAN</th>
            <th>KET.</th>
        </tr>
        <tr>
            <th></th>
            <th></th>
            <th></th>
            <th>ADA</th>
            <th>TIDAK</th>
            <th>ADA</th>
            <th>TIDAK</th>
            <th></th>
        </tr>
        <tr>
            <td style="text-align: center;">1.</td>
            <td>Fotocopy Surat Baptis</td>
            <td style="text-align: center;">2</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">2.</td>
            <td>Fotocopy Surat Sidi</td>
            <td style="text-align: center;">2</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">3.</td>
            <td>Fotocopy Kartu Tanda Penduduk (KTP)</td>
            <td style="text-align: center;">2</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">4.</td>
            <td>Fotocopy Kartu Keluarga (KK)</td>
            <td style="text-align: center;">2</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">5.</td>
            <td>Fotocopy Akta Kelahiran</td>
            <td style="text-align: center;">2</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">6.</td>
            <td>Fotocopy KTP Orang Tua / Wali</td>
            <td style="text-align: center;">2</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">7.</td>
            <td>Pas Foto gandeng berwarna (ukuran 3 x4)</td>
            <td style="text-align: center;">2</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">8.</td>
            <td>Pas Foto gandeng berwarna (ukuran 4x6)</td>
            <td style="text-align: center;">2</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">9.</td>
            <td>Surat Penyerahan / Pelimpahan dari Resort/Jemaat tempat asal</td>
            <td style="text-align: center;">1</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">10.</td>
            <td>Surat Pernyataan (bermaterai) jika non-Kristen atau berasal dari gereja lain</td>
            <td style="text-align: center;">1</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">11.</td>
            <td>Surat Persetujuan dari orang tua (bermaterai) jika non-Kristen atau berasal dari gereja lain</td>
            <td style="text-align: center;">1</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">12.</td>
          
            <td>Surat Ijin Atasan / Komandan bagi TNI dan Polri</td>
            <td style="text-align: center;">1</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">13.</td>
            <td>Fotocopy Surat Keterangan / Akta Perceraian / Kematian bagi calon yang sudah pernah menikah</td>
            <td style="text-align: center;">1</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">14.</td>
            <td>Biaya administrasi gereja sebesar RP. 250.000,-</td>
            <td style="text-align: center;">1</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    </table>
</div>

<div class="header center" style="margin-top: 23rem; align-items:center;">
    <p class="bold">LIST LAMPIRAN PERSYARATAN PENCATATAN PERKAWINAN
    YANG TIDAK PUNYA ANAK DI DINAS KEPENDUDUKAN 
    & CATATAN SIPIL KOTA PONTIANAK:
     :</p>
     <br>
    <table class="table" border="1" style="width: 100%;">
        <tr>
            <th>NO</th>
            <th>SYARAT</th>
            <th>SATUAN</th>
            <th colspan="2">LAKI-LAKI</th>
            <th colspan="2">PEREMPUAN</th>
            <th>KET.</th>
        </tr>
        <tr>
            <th></th>
            <th></th>
            <th></th>
            <th>ADA</th>
            <th>TIDAK</th>
            <th>ADA</th>
            <th>TIDAK</th>
            <th></th>
        </tr>
        <tr>
            <td style="text-align: center;">1.</td>
            <td>FC. Surat Nikah Agama (Gereja, Vihara, Makin) yang sudah di legalisir.</td>
            <td style="text-align: center;">1</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">2.</td>
            <td>FC. + Asli KTP</td>
            <td style="text-align: center;">1</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">3.</td>
            <td>FC. Kartu Keluarga (Siak)</td>
            <td style="text-align: center;">1</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">4.</td>
            <td>FC. Akta Kelahiran</td>
            <td style="text-align: center;">1</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">5.</td>
            <td>Surat Keterangan Lurah Setempat (Asli)</td>
            <td style="text-align: center;">1</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">6.</td>
            <td>Surat Ijin Atasan / Komandan bagi PNS, TNI dan Polrii</td>
            <td style="text-align: center;">1</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">7.</td>
            <td>Pas Foto ukuran 6x4 (Gandeng)</td>
            <td style="text-align: center;">4</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">8.</td>
            <td>Materai Rp.10.000,-</td>
            <td style="text-align: center;">1</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">9.</td>
            <td>Surat Cerai / Akta Kematian bagi Duda/Janda</td>
            <td style="text-align: center;">1</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">10.</td>
            <td>Surat Keterangan Belum Kawin dari Dukcapil</td>
            <td style="text-align: center;">1</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="text-align: center;">11.</td>
            <td>FC. KTP 2 (dua) orang saksi</td>
            <td style="text-align: center;">2</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        
    </table>
</div>
';

// Memasukkan HTML ke mPDF
$mpdf->WriteHTML($html);

// Menampilkan atau menyimpan PDF
$mpdf->Output('Permohonan_Pemberkatan_Nikah.pdf', 'I');

// Membersihkan output buffer
ob_end_flush();