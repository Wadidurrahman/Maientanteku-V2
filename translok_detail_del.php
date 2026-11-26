<?php
session_start();
include_once 'koneksi.php';
$id=$_GET['id'];

$q= mysqli_query($connect, "SELECT * FROM translok_detail WHERE id = '".$id."'");
$plans = mysqli_fetch_array($q);
$id_alokasi = $plans['id_alokasi'];

$sql = mysqli_query($connect,"DELETE FROM translok_detail WHERE id='".$id."'");

if($sql){
?>
      <script>alert('Sukses !!! Data Alokasi  Berhasil Dihapus ')</script>
      <script>window.location='translok_detail_input.php?id=<?=$id_alokasi?>';</script>
<?php 
}else{
    ?>
    <script>alert('Error.... Data alokasi gagal di delete')</script>
    <script>window.location='translok_detail_input.php?id=<?=$id_alokasi?>';</script>
      <?php
}    
?>
