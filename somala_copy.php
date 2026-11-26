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
$h = "Struktur PML";
$nav1 = "nav-link";
$nav2 = "nav-link";
$nav21 = "nav-link";
$nav22 = "nav-link";
$nav23 = "nav-link";
$nav24 = "nav-link";
$nav25 = "nav-link";
$nav26 = "nav-link";

$nav3 = "nav-link active";
$nav31 = "nav-link active";

$nav5 = "nav-link";
$nav51 = "nav-link";
$nav52 = "nav-link";

$nav6 = "nav-link";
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
if($_GET['tim']==" "){
    $bulan = $_GET['bulan'];
    $tim = "";
    ?>
    <script>alert('Tim Belum dipilih, Silahkan pilih Tim dulu')</script>
    <script>
        window.location='somala_main.php?tim=<?=$tim?>&bulan=<?=$bulan?>';
    </script>
    <?php 
}else{
    $bulan = $_GET['bulan'];
    $tim = $_GET['tim'];
    $kd_bulan = substr($_GET['bulan'], 0,2);
    $nm_bulan = substr($_GET['bulan'], 3);
    $kd_tim = substr($_GET['tim'], 0,2);
    $nm_tim = substr($_GET['tim'], 3);  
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
                                            <td colspan="2"><?=$nm_bulan?> <?=$tahun?></td>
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
                            
                                  
                              
                                  
                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label">Dari Bulan</label>
                                            <div class="col-sm-6">
                                                <div class="input-group">
                                                    <select class="form-control select2" id="bln" name="bln" required>
                                                    <option value="">Pilih Bulan</option>
                                                    <option value="01">[01] Januari</option>
                                                    <option value="02">[02] Februari</option>
                                                    <option value="03">[03] Maret</option>
                                                    <option value="04">[04] April</option>
                                                    <option value="05">[05] Mei</option>
                                                    <option value="06">[06] Juni</option>
                                                    <option value="07">[07] Juli</option>
                                                    <option value="08">[08] Agustus</option>
                                                    <option value="09">[09] September</option>
                                                    <option value="10">[10] Oktober</option>
                                                    <option value="11">[11] November</option>
                                                    <option value="12">[12] Desember</option>
                                                </select>
                                                <button type="submit" class="btn btn-primary" name="copy" id="copy"><strong>COPY PETUGAS</strong></button>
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
  var url = "popup_giat.php?tim=" + encodeURIComponent(tim);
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

if(isset($_POST['copy'])){
    $kd_giat = $_POST['kd_giat'];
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
                    . "VALUES('".$id_a."','".$tahun."','".$kd_bulan."','".$nm_bulan."','".$rl['id']."','".addslashes($rl['nama'])."','".$rl['kd_asal']."','".$rl['asal']."','".$rl['kd_tim']."','".$rl['nm_tim']."','".$rl['kd_giat']."','".$rl['ur_giat']."','".$rl['satuan']."','".$rl['hr_satuan']."','0','0','".$user."','0','0','0')");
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
