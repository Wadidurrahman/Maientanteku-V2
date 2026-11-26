<?php
include "navar.php";
$nav3 = "nav-link active";
$nav31 = "nav-link active";

include 'koneksi.php';
include 'header.php';

$id=$_GET['id'];
$bulan=$_GET['bulan'];
$tim=$_GET['tim'];
$id_a=$_GET['ida'];

$kd_bulan = substr($_GET['bulan'],0,2);
$nm_bulan = substr($_GET['bulan'], 3);
$kd_tim = substr($_GET['tim'],0,2);
$nm_tim = substr($_GET['tim'],3);  



$level = $_SESSION['level'];
$user = $_SESSION['username'];
$tahun = $_SESSION['tahun'];


$q_ptgs = mysqli_query($connect, "SELECT * FROM petugas WHERE id_a = '".$id_a."'");
$r_ptgs = mysqli_fetch_array($q_ptgs);
$id_sobat=$r_ptgs['id'];
$nama=$r_ptgs['nama'];
$ur_giat=$r_ptgs['ur_giat'];
$satuan=$r_ptgs['satuan'];
$hr_satuan=$r_ptgs['hr_satuan'];
$vol=$r_ptgs['vol'];
$jml_hr=$r_ptgs['jml_hr'];

$usera = $r_ptgs['user'];

if($level=="1" OR $usera==$user){
      
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Petugas</title>
    
 
    
</head>
<body>
    <div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Edit Data Petugas</h3>
                        </div>
                    <form method="post" action=""> 
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card-body">
                                        <table>
                                            <tr>
                                                <td  width="200px" >ID Sobat</td><td  width=30px >:</td><td width="600px" ><input class="form-control" type="text" id="id_sobat" name="id_sobat" value="<?=$id_sobat?>" readonly></td>
                                            </tr>
                                            <tr>
                                                <td  width="100px" >Nama</td><td  width=30px >:</td><td><input class="form-control" type="text" id="nama" name="nama" value="<?=$nama?>" readonly></td>
                                            </tr> 
                                            <tr>
                                                <td  width="100px" >Uraian Kegiatan</td><td  width=30px >:</td><td><input class="form-control" type="text" id="ur_giat" name="ur_giat" value="<?=$ur_giat?>" readonly></td>
                                            </tr>
                                            <tr>
                                                <td  width="100px" >Satuan</td><td  width=30px >:</td><td><input class="form-control" type="text" id="satuan" name="satuan" value="<?=$satuan?>" readonly></td>
                                            </tr>
                                            <tr>
                                                <td  width="100px" >Honor Satuan</td><td  width=30px >:</td><td><input class="form-control" type="text" id="hr_satuan" name="hr_satuan" value="<?=$hr_satuan?>" readonly></td>
                                            </tr>
                                            <tr>
                                                <td  width="100px" >Volume</td><td  width=30px >:</td><td><input class="form-control" type="text" id="vol" name="vol" value="<?=$vol?>" onkeyup="hitungHonor()"></td>
                                            </tr>
                                            <tr>
                                                <td  width="100px" >Jml Honor</td><td  width=30px >:</td><td><input class="form-control" type="text" id="jml_hr" name="jml_hr" value="<?=$jml_hr?>" readonly></td>
                                            </tr>

                                        </table> 
                                        <br>
                                            <table>
                                                <tr>
                                                    <td width="230px"></td>
                                                    <td width="200px"><input class="btn btn-primary" type="submit" id="simpan" name="simpan" value="SIMPAN"></td>
                                                    <td width="200px"></td>
                                                    <td width="200px" align="right"><a href="somala_main.php?tim=<?=$tim?>&bulan=<?=$bulan?>" type="button" class="btn btn-danger" >BATAL/KEMBALI</a></td>
                                                </tr>
                                            </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                   </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
                
                    
<?php }else{?>
    <script>alert('Hanya User penginput dan Admin yang bisa MENGUBAH Data Petugas')</script>
    <script>window.location='somala_main.php?bulan=<?=$bulan?>&tim=<?=$tim?>'</script>  
    <?php
} ?>
</body>
<script>
function hitungHonor(value){
    
        const vol = document.getElementById('vol').value;
        const hr_sat = document.getElementById('hr_satuan').value;
        
        const x = vol;
        const y = hr_sat;
        
        const hr_tot = x * y;
        
        document.getElementById('jml_hr').value=hr_tot;

}
</script>
</html>

<?php
if (isset($_POST['simpan'])){
    
    $vol=$_POST['vol'];
    $jml_hrt=$_POST['jml_hr'];
    
    $t_hr=0;
    
    $q_cek= mysqli_query($connect, "SELECT * FROM petugas WHERE tahun='".$tahun."' AND kd_bulan='".$kd_bulan."' AND id='".$id_sobat."'");
        while ($c_hr = mysqli_fetch_array($q_cek)){
            $hr_t=$c_hr['jml_hr'];
            $t_hr=$t_hr+$hr_t;
        }
        $t_hr=$t_hr-$jml_hr+$jml_hrt;
        
        if($t_hr<3300000){
            $result = mysqli_query($connect, "UPDATE petugas SET vol='".$vol."',jml_hr='".$jml_hrt."' WHERE id_a='".$id_a."'");
        
            if($result){
                ?>
                <script>alert('Data Petugas BERHASIL di Ubah')</script>
                <script>window.location='somala_main.php?bulan=<?=$bulan?>&tim=<?=$tim?>'</script>
                <?php
            }else{
                ?>
                <script>alert('Error.....')</script>
                <script>window.location='somala_main.php?bulan=<?=$bulan?>&tim=<?=$tim?>'</script>
                <?php 
            }
        }else{
            ?>
            <script>alert('Data Petugas GAGAL di Simpan Yang bersangkutan pada bulan ini Melebihi SBM ')</script>
            <script>window.location='somala_main.php?bulan=<?=$bulan?>&tim=<?=$tim?>'</script>
            <?php   
        }
}

    