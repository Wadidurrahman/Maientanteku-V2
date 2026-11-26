<?php
session_start();
include_once 'koneksi.php';
$id=$_GET['id'];
$bulan=$_GET['bulan'];
$tim=$_GET['tim'];

$kd_bulan = substr($_GET['bulan'],0,2);
$nm_bulan = substr($_GET['bulan'], 3);
$kd_tim = substr($_GET['tim'],0,2);
$nm_tim = substr($_GET['tim'],3);  

$id_a=$_GET['ida'];
$level = $_SESSION['level'];
$user = $_SESSION['username'];



$q_ptgs = mysqli_query($connect, "SELECT * FROM petugas WHERE id_a = '".$id_a."'");
$r_ptgs = mysqli_fetch_array($q_ptgs);

$usera = $r_ptgs['user'];

if($level=="1" OR $user == $usera){
$sql = mysqli_query($connect,"DELETE FROM petugas WHERE id_a='".$id_a."'");

    if($sql){ ?>
      <script>alert('Sukses !!!...     NIP/ID SOBAT <?=$id?>  Berhasil Dihapus ')</script>
      <script>window.location='somala_main.php?tim=<?=$kd_tim?> <?=$nm_tim?>&bulan=<?=$kd_bulan?> <?=$nm_bulan?>'</script>
    <?php
    }else{
        ?>
      <script>alert('NIP/ID SOBAT <?=$id?>  Tidak Bisa Dihapus karena sudah ada penugasan atau sudah masuk struktur ')</script>
      <script>window.location='somala_main.php?tim=<?=$kd_tim?> <?=$nm_tim?>&bulan=<?=$kd_bulan?> <?=$nm_bulan?>'</script>
    <?php }

}else{
    ?>
    <script>alert('Hanya User penginput dan Admin yang bisa Menghapus Data Petugas')</script>
    <script>window.location='somala_main.php?tim=<?=$kd_tim?> <?=$nm_tim?>&bulan=<?=$kd_bulan?> <?=$nm_bulan?>'</script>  
      <?php
}    
?>
