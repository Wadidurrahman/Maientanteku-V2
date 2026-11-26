<?php
include_once 'koneksi.php';
$id_translok=$_GET['id'];
    $sql = mysqli_query($connect,"DELETE FROM translok_master WHERE id_translok='".$id_translok."'");
    
    if($sql){
    ?>
        <script>alert('Sukses !!! Data Berhasil Dihapus ')</script>
        <script>window.location='master_translok.php';</script>
    <?php 
    }else{
    ?>
        <script>alert('Error.... Data GAGAL di delete!!!   Coba Ulang kembali')</script>
        <script>window.location='master_translok.php';</script>
      <?php
    }    
?>
