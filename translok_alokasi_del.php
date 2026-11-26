<?php
session_start();
include_once 'koneksi.php';
$id=$_GET['id'];

$q= mysqli_query($connect, "SELECT * FROM translok_alokasi WHERE id = '".$id."'");
$plans = mysqli_fetch_array($q);
$id_translok = $plans['id_translok'];
$vol = $plans['vol'];




$q_vol_m= mysqli_query($connect, "SELECT * FROM translok_master WHERE id_translok = '".$id_translok."'");
$dt_vol_m = mysqli_fetch_array($q_vol_m);
$vol_m = $dt_vol_m['sisa_v']+$vol;
    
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
    
$qd= mysqli_query($connect, "SELECT * FROM translok_detail WHERE id_alokasi = '".$id."'");
$jt=mysqli_num_rows($qd);

if($jt>0){
    ?>
    <script>alert('Tidak Bisa dihapus karena Sudah dijadwalkan oekh yang bersangkutan')</script>
    <script>window.location='translok_alokasi.php?bulan=<?=$kd_bulan?> <?=$nm_bulan?>';</script>
    <?php
}else{
    
    $sql = mysqli_query($connect,"DELETE FROM translok_alokasi WHERE id='".$id."'");
    $q_updt_m= mysqli_query($connect, "UPDATE translok_master SET  sisa_v = '".$vol_m."' WHERE id_translok = '".$id_translok."'");
    
    if($sql AND $q_updt_m){
    ?>
        <script>alert('Sukses !!! Data Alokasi  Berhasil Dihapus ')</script>
        <script>window.location='translok_alokasi.php?bulan=<?=$kd_bulan?> <?=$nm_bulan?>';</script>
    <?php 
    }else{
    ?>
        <script>alert('Error.... Data alokasi gagal di delete')</script>
        <script>window.location='translok_alokasi.php?bulan=<?=$kd_bulan?> <?=$nm_bulan?>';</script>
      <?php
    }    
}
?>
