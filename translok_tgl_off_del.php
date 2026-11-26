<?php
session_start();
include_once 'koneksi.php';
$tanggal=$_GET['tgl'];

$q= mysqli_query($connect, "SELECT * FROM translok_tgl_off WHERE tgl = '".$tanggal."'");
$plans = mysqli_fetch_array($q);


$bulanIndo = [
    '01' => 'Januari',
    '02' => 'Februari',
    '03' => 'Maret',
    '04' => 'April',
    '05' => 'Mei',
    '06' => 'Juni',
    '07' => 'Juli',
    '08' => 'Agustus',
    '09' => 'September',
    '10' => 'Oktober',
    '11' => 'November',
    '12' => 'Desember'
    ];
    $kd_bulan = $plans['bulan'];
    $nm_bulan = $bulanIndo[$kd_bulan];

$sql = mysqli_query($connect,"DELETE FROM translok_tgl_off WHERE tgl='".$tanggal."'");
if($sql){
?>
      <script>window.location='translok_tgl_off.php?bulan=<?=$kd_bulan?> <?=$nm_bulan?>';</script>
<?php 
}else{
    ?>
    <script>alert('Error....  gagal di delete, cek Koneksi Internet')</script>
    <script>window.location='translok_tgl_off.php?bulan=<?=$kd_bulan?> <?=$nm_bulan?>';</script>
      <?php
}    
?>
