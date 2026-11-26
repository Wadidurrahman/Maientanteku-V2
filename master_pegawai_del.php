<?php
include_once 'koneksi.php';
$nip_lama=$_GET['nip_lama'];
    $sql = mysqli_query($connect,"DELETE FROM organik WHERE nip_lama='".$nip_lama."'");
    
    if($sql){
    ?>
        <script>alert('Sukses !!! Data Pegawai Berhasil Dihapus ')</script>
        <script>window.location='master_pegawai.php';</script>
    <?php 
    }else{
    ?>
        <script>alert('Error.... Data Pegawai GAGAL di delete!!!   Coba Ulang kembali')</script>
        <script>window.location='master_pegawai.php';</script>
      <?php
    }    
?>
