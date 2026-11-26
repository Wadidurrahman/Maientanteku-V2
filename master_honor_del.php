<?php
include_once 'koneksi.php';
$id=$_GET['id'];
    $sql = mysqli_query($connect,"DELETE FROM kegiatan WHERE id='".$id."'");
    
    if($sql){
    ?>
        <script>alert('Sukses !!! Data Berhasil Dihapus ')</script>
        <script>window.location='master_honor.php';</script>
    <?php 
    }else{
    ?>
        <script>alert('Error.... Data GAGAL di delete!!!   Coba Ulang kembali')</script>
        <script>window.location='master_honor.php';</script>
      <?php
    }    
?>
