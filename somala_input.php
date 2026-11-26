<!DOCTYPE html>
<html>
<head>
<title>Somala</title>
<script src="jquery.min.js"></script> 
<link rel="stylesheet" type="text/css" href="bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="plugins/datatables-responsive/responsive.bootstrap4.min.css">
</head>
<style>
h2 {
    color: blue;
}
select 
{
    background: #f7f7f7;
    padding: 2px 5px;
    font-size: 16px;
    width:300px;
}
</style>

<?php
include "navar.php";
$nav3 = "nav-link active";
$nav31 = "nav-link active";

include "header.php";
include "koneksi.php";

if(isset($_SESSION['username'])){
  $level = $_SESSION['level'];
  $tahun = $_SESSION['tahun'];
  $user=$_SESSION['username'];
} else { ?>
  <script>window.location='login.php';</script>
<?php 
}
       
    
if(isset($_GET['bulan'])){
    $bulan = $_GET['bulan'];
    $tim = $_GET['tim'];
    $kd_bulan = substr($_GET['bulan'], 0,2);
    $nm_bulan = substr($_GET['bulan'], 3);
    $kd_tim = substr($_GET['tim'], 0,2);
    $nm_tim = substr($_GET['tim'], 3);
    
}else{
    $bulan = $_POST['bulan'];
    $tim = $_POST['tim'];
    $kd_bulan = substr($_POST['bulan'], 0,2);
    $nm_bulan = substr($_POST['bulan'], 3);
    $kd_tim = substr($_POST['tim'], 0,2);
    $nm_tim = substr($_POST['tim'], 3); 
}
?>

	 


<body>
<div class="content-wrapper">
  <form method="post" action=""> 
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Input Data</h3>
                        </div>
                            <div class="row">
                                <div class="col-sm-2">
                                    <a href="somala_main.php?bulan=<?=$bulan?>&tim=<?=$tim?>" type="button" class="btn btn-block btn-outline-danger btn-sm float-left" ><< KEMBALI</a>  
                                </div>
                            </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <table>
                                        <tr>
                                            <td width="120px">Bulan</td>
                                            <td width="20px">:</td>
                                            <td colspan="2"><?=$nm_bulan?> <?=$tahun?><input type="hidden" id="bulan" name="bulan" value="<?=$bulan?>"><input type="hidden" id="tahun" name="tahun" value="<?=$tahun?>"></td>
                                        </tr>
                                        <tr>
                                            <td>Tim</td>
                                            <td>:</td>
                                            <td colspan="2"><?=$tim?><input type="hidden" id="tim" name="tim" value="<?=$tim?>"></td>
                                        </tr>
                                        <tr>
                                            <td>Kegiatan</td>
                                            <td>:</td>
                                            <td width="40px"><input class="input-group input-group-sm" type="text" id="kd_giat" name="kd_giat"  required readonly></td>
                                            <td width="600px"><input class="input-group input-group-sm" type="text" id="ur_giat" name="ur_giat"  required readonly></td>
                                            <td><span class="input-group-append">
                                                    <button type="button"
                                                    class="btn btn-info btn-flat btn-sm"
                                                    name="dtgiat"
                                                    id="dtgiat"
                                                    title="DATA KEGIATAN"
                                                    onclick="bukaPopupGiat();">
                                                    <strong>CARI</strong>
                                                    </button>
                                                    </span>
                                            </td>
                                        </tr>    
                                    </table>
                                    <table>
                                        <tr>
                                            <td width="120px">Honor/Sat</td>
                                            <td width="20px">:</td>
                                            <td width="100px"><input class="input-group input-group-sm" type="text" id="hr_sat" name="hr_sat" style="text-align: right" required readonly></td><td>/</td>
                                            <td width="80px"><input class="input-group input-group-sm" type="text" id="sat" name="sat"  required readonly><input type="hidden" id="hrsat" name="hrsat"></td>
                                        </tr> 
                                    </table>
                                    
                                    <div class="card card-info">
                                        
                                    </div>
                            
                                     <table>
                                        <tr>
                                            <td width="120px">ID/Nama/Asal</td>
                                            <td width="20px">:</td>
                                            <td width="120px"><input class="input-group input-group-sm" type="text" id="id" name="id"  required readonly></td><td>/</td>
                                            <td width="220px"><input class="input-group input-group-sm" type="text" id="nama" name="nama"  required readonly></td><td>/</td>
                                            <td width="40px"><input class="input-group input-group-sm" type="text" id="kd_kec" name="kd_kec"  required readonly></td>
                                            <td width="200px"><input class="input-group input-group-sm" type="text" id="nm_kec" name="nm_kec"  required readonly></td>
                                            <td><span class="input-group-append">
                                                    <button type="button"
                                                    class="btn btn-info btn-flat btn-sm"
                                                    name="dtgiat"
                                                    id="dtgiat"
                                                    title="DATA MITRA"
                                                    onclick="bukaPopupMitra();">
                                                    <strong>MITRA</strong>
                                                    </button>&nbsp;&nbsp;
                                                    <button type="button"
                                                    class="btn btn-info btn-flat btn-sm"
                                                    name="dtgiat"
                                                    id="dtgiat"
                                                    title="DATA ORGANIK"
                                                    onclick="bukaPopupPegawai();">
                                                    <strong>ORGANIK</strong>
                                                    </button>
                                                    </span>
                                            </td>
                                        </tr> 
                                     </table>
                                     <table>
                                        <tr>
                                            <td width="120px">Volume</td>
                                            <td width="20px">:</td>
                                            <td width="60px"><input class="input-group input-group-sm" type="text"  id="vol" name="vol" onkeyup="hitungHonor()" style="text-align: right" required></td>
                                            <td width="80px"></td>
                                            <td width="80px">Honor</td>
                                            <td width="20px">:</td>
                                            <td width="100px"><input class="input-group input-group-sm" type="text"  id="hr_tot" name="hr_tot" style="text-align: right;" required readonly></td>
                                        </tr>
                                    </table>
                                      <input class="input-group input-group-sm" type="hidden" id="kd_bulan" name="kd_bulan" value="<?=$kd_bulan?>" readonly>
                                      <input class="input-group input-group-sm" type="hidden" id="nm_bulan" name="nm_bulan" value="<?=$nm_bulan?>" readonly>
                                      <input class="input-group input-group-sm" type="hidden" id="kd_tim" name="kd_tim" value="<?=$kd_tim?>" readonly>
                                      <input class="input-group input-group-sm" type="hidden" id="nm_tim" name="nm_tim" value="<?=$nm_tim?>" readonly>
                                      <button type="submit" class="btn btn-success" name="simpan" id="simpan"><strong>S I M P A N</strong></button>
                                  </div>
                              
                                     </div>
                                   </div>
                              <!-- /.card -->
                               </div>
                            </div>
                         </div>
                      </div>
                   </div>
                 </div>
           
            </div>
          </div>
        </div>
      </div>
    </section>
   </form>
  </div>
</body>

<script type="text/javascript">
  function bukaPopupGiat() {
  var tim = document.getElementById('tim').value;
  var tahun = document.getElementById('tahun').value;
  var url = "popup_giat.php?tim=" + encodeURIComponent(tim) + "&tahun=" + encodeURIComponent(tahun);
  window.open(url, "Ratting", "width=800,height=600,left=150,top=200,toolbar=0,status=0");
  }
  
  function bukaPopupEdit() {
  var url = "popup_edit.php";
  window.open(url, "Ratting", "width=800,height=600,left=150,top=200,toolbar=0,status=0");
  }
  
  function bukaPopupMitra() {
  var url = "popup_mitras.php";
  window.open(url, "Ratting", "width=800,height=600,left=150,top=200,toolbar=0,status=0");
  }
  
  function bukaPopupPegawai() {
  var url = "popup_pegawais.php";
  window.open(url, "Ratting", "width=800,height=600,left=150,top=200,toolbar=0,status=0");
  }
</script>

<script>
function hitungHonor(value){
    
        const vol = document.getElementById('vol').value;
        const hr_sat = document.getElementById('hrsat').value;
        
        const x = vol;
        const y = hr_sat;
        
        const hr_tot = x * y;
        
        document.getElementById('hr_tot').value=hr_tot;

}
</script>
</html>

<?php
if(isset($_POST['simpan'])){
    $kd_bulan=$_POST['kd_bulan'];
    $nm_bulan=$_POST['nm_bulan'];
    $bulan=$_POST['bulan'];
    
    $kd_tim=$_POST['kd_tim'];
    $nm_tim=$_POST['nm_tim'];
    $tim=$_POST['tim'];;
    
    $kd_giat=$_POST['kd_giat'];
    $ur_giat=$_POST['ur_giat'];
    $sat=$_POST['sat'];
    $hr_sat=$_POST['hrsat'];
    $id=$_POST['id'];
    $nama= addslashes($_POST['nama']);
    $kd_kec=$_POST['kd_kec'];
    $nm_kec=$_POST['nm_kec'];
    $vol=$_POST['vol'];
    $hr_tot=$_POST['hr_tot'];  
    $id_a=$tahun.$kd_bulan.$id.$kd_tim.$kd_giat;
    
    $t_hr=$hr_tot;
    
    $q_c= mysqli_query($connect, "SELECT * FROM petugas WHERE id_a ='".$id_a."'");
    $row_c= mysqli_num_rows($q_c);
    
    $q_cek= mysqli_query($connect, "SELECT * FROM petugas WHERE tahun='".$tahun."' AND  kd_bulan='".$kd_bulan."' AND id='".$id."'");
    $row_cek= mysqli_num_rows($q_cek);
    
    if($row_c==0){
    if($row_cek==0){
        if($hr_tot<3300000){
        $result = mysqli_query($connect, "INSERT INTO petugas(id_a,tahun,kd_bulan,nm_bulan,id,nama,kd_asal,asal,kd_tim,nm_tim,kd_giat,ur_giat,satuan,hr_satuan,vol,jml_hr,user,flag,flag_w,tw) "
            . "VALUES('$id_a','$tahun','$kd_bulan','$nm_bulan','$id','$nama','$kd_kec','$nm_kec','$kd_tim','$nm_tim','$kd_giat','$ur_giat','$sat','$hr_sat','$vol','$hr_tot','$user','0','0','0')");
        
        if($result){
            ?>
            <script>alert('Data Petugas BERHASIL di Simpan')</script>
            <script>
            window.location='somala_main.php?tim=<?=$kd_tim?> <?=$nm_tim?>&bulan=<?=$kd_bulan?> <?=$nm_bulan?>';
            </script>
            
            <?php
        }else{
            ?>
            <script>alert('Data Petugas GAGAL di Simpan Kemungkinan yang bersangkutan pada bulan ini sudah terinput pada kegiatan ini')</script>
            <script>
                window.location='somala_input.php?tim=<?=$kd_tim?> <?=$nm_tim?>&bulan=<?=$kd_bulan?> <?=$nm_bulan?>';
            </script>
            <?php 
        }
        }else{
           ?>
            <script>alert('Data Petugas GAGAL di Simpan total honor Melebihi SBM ')</script>
            <script>
                window.location='somala_input.php?tim=<?=$kd_tim?> <?=$nm_tim?>&bulan=<?=$kd_bulan?> <?=$nm_bulan?>';
            </script>
            
            <?php 
        }
    }else{
        while ($c_hr = mysqli_fetch_array($q_cek)){
            $hr_t=$c_hr['jml_hr'];
            $t_hr=$t_hr+$hr_t;
        }
    
        if($t_hr<3268000){
            $result = mysqli_query($connect, "INSERT INTO petugas(id_a,tahun,kd_bulan,nm_bulan,id,nama,kd_asal,asal,kd_tim,nm_tim,kd_giat,ur_giat,satuan,hr_satuan,vol,jml_hr,user) "
            . "VALUES('$id_a','$tahun','$kd_bulan','$nm_bulan','$id','$nama','$kd_kec','$nm_kec','$kd_tim','$nm_tim','$kd_giat','$ur_giat','$sat','$hr_sat','$vol','$hr_tot','$user')");
        
            if($result){
                ?>
                <script>alert('Data Petugas BERHASIL di Simpan')</script>
                <script>
                    window.location='somala_main.php?tim=<?=$kd_tim?> <?=$nm_tim?>&bulan=<?=$kd_bulan?> <?=$nm_bulan?>';
                </script>
                
                <?php
            }else{
                ?>
                <script>alert('Data Petugas GAGAL di Simpan Kemungkinan yang bersangkutan pada bulan ini sudah terinput pada kegiatan ini')</script>
                <script>
                    window.location='somala_input.php?tim=<?=$kd_tim?> <?=$nm_tim?>&bulan=<?=$kd_bulan?> <?=$nm_bulan?>';
                </script>
                
                <?php 
            }
        }else{
            ?>
            <script>alert('Data Petugas GAGAL di Simpan Yang bersangkutan pada bulan ini Melebihi SBM ')</script>
            <script>
                window.location='somala_input.php?tim=<?=$kd_tim?> <?=$nm_tim?>&bulan=<?=$kd_bulan?> <?=$nm_bulan?>';
            </script>
            
            <?php   
        }
    }
}else{
   ?>
    <script>alert('Data Petugas GAGAL di Simpan yang bersangkutan pada bulan ini sudah terinput pada kegiatan ini')</script>
    <script>
        window.location='somala_input.php?tim=<?=$kd_tim?> <?=$nm_tim?>&bulan=<?=$kd_bulan?> <?=$nm_bulan?>';
    </script>
<?php  
}

}
?>
            
<?php
if(isset($_POST['copy'])){
    $kd_giat = $_POST['kd_giatt'];
    $bln = $_POST['bln'];
    
       
            $qc_cek= mysqli_query($connect, "SELECT * FROM petugas WHERE tahun='".$tahun."' AND kd_bulan='".$bln."' AND kd_tim='".$kd_tim."' AND kd_giat='".$kd_giat."'");
            $rowc_cek= mysqli_num_rows($qc_cek);

            if($rowc_cek==0){
               ?>
                <script>alert('Maaf pada Bulan tersebut tidak ada data petugas untuk kegiatan ini')</script>
                
                <?php 
            }else{
                $q_petugas_l= mysqli_query($connect, "SELECT * FROM petugas WHERE tahun='".$tahun."' AND kd_bulan='".$bln."' AND kd_tim='".$kd_tim."' AND kd_giat='".$kd_giat."'");
                while ($rl= mysqli_fetch_array($q_petugas_l)){
                    $id_a=$tahun.$kd_bulan.$rl['id'].$rl['kd_tim'].$rl['kd_giat'];
                    
                    $simpan = mysqli_query($connect, "INSERT INTO petugas(id_a,tahun,kd_bulan,nm_bulan,id,nama,kd_asal,asal,kd_tim,nm_tim,kd_giat,ur_giat,satuan,hr_satuan,vol,jml_hr,user,flag,flag_w,tw) "
                    . "VALUES('".$id_a."','".$tahun."','".$kd_bulan."','".$nm_bulan."','".$rl['id']."','".addslashes($rl['nama'])."','".$rl['kd_asal']."','".$rl['asal']."','".$rl['kd_tim']."','".$rl['nm_tim']."','".$rl['kd_giat']."','".$rl['ur_giat']."','".$rl['satuan']."','".$rl['hr_satuan']."','".$rl['vol']."','".$rl['jml_hr']."','".$user."','0','0','0')");
                }
                if($simpan){
                ?>
                <script>alert('Data Petugas BERHASIL di COPY')</script>
                <script>
                    window.location='somala_main.php?tim=<?=$kd_tim?> <?=$nm_tim?>&bulan=<?=$kd_bulan?> <?=$nm_bulan?>';
                </script>
                <?php
            }else{
                ?>
                <script>alert('Data Petugas GAGAL di Simpan Kemungkinan ada petugas yang pada bulan ini sudah terinput pada kegiatan ini')</script>
            
                <?php 
            }
            }
        
}
include "footer.php";
?>


<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="plugins/jszip/jszip.min.js"></script>
<script src="plugins/pdfmake/pdfmake.min.js"></script>
<script src="plugins/pdfmake/vfs_fonts.js"></script>
<script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- Page specific script -->
