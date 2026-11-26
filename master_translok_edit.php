<?php
include "navar.php";
$nav0 = "nav-link active";
$nav03 = "nav-link active";

include "header.php";
include "koneksi.php";


if(isset($_SESSION['nama'])){
  $nama = $_SESSION['nama'];
  $level = $_SESSION['level'];
  $user = $_SESSION['username'];
  $tahun = $_SESSION['tahun'];
  
  
} else { ?>
  <script>window.location='login.php';</script>
  
   <!-- id  tahun  kd_tim  nm_tim  kd_giat  ur_giat  sat  hr_sat -->
<?php 
}
$id_translok = $_GET['id'];
$q= mysqli_query($connect, "SELECT * FROM translok_master WHERE id_translok = '".$id_translok."'");
$keg = mysqli_fetch_array($q);
    $kd_translok=$keg['kd_translok'];
    $translok=$keg['translok'];
    $vol_a=$keg['vol_a'];
    $sat=$keg['sat'];
    $rate=$keg['rate'];
    $jml_a=$keg['jml_a'];
    $r_v=$keg['r_v'];
    $sisa_v=$keg['sisa_v'];
    $sisa_a=$keg['sisa_a'];
    
    
if(isset($_POST['simpan'])){
    $vol_a=$_POST['vol_a'];
    $rate=$_POST['rate'];
    $jml_a=$_POST['jml_a'];
    $r_v=$_POST['r_v'];
    $sisa_v=$_POST['sisa_v'];
    $sisa_a=$_POST['sisa_a'];
        
    $sql_edit = mysqli_query($connect, "UPDATE translok_master SET vol_a='".$vol_a."',rate='".$rate."',jml_a='".$jml_a."',sisa_v='".$sisa_v."',sisa_a='".$sisa_a."' WHERE id_translok='".$id_translok."'");

    if($sql_edit){
    ?>
        <script>alert('Sukses !!! Perubahan Data Berhasil DISIMPAN ')</script>
        <script>window.location='master_translok.php';</script>
    <?php 
    }else{
    ?>
        <script>alert('Error.... Perubahan Data GAGAL di SIMPAN!!!   Cek Kembali kembali')</script>
        <script>window.location='master_translok_edit.php';</script>
      <?php
    }   
}
?>
<div class="wrapper">
    <div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- SELECT2 EXAMPLE -->
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title">Edit Data Kegiatan Perjalanan Dinas Dalam Kota (TRANSLOK) Tahun <?=$tahun?></h3>
          </div>
          <form class="form-horizontal" method="post" >
          <div class="card-body">
            <div class="row">
                
            <!-- id_translok thn kd_translok translok vol_a sat rate jml_a r_v sisa_v sisa_a  -->
            
                <table>
                    <tr> 
                        <td width="150px"><label>Kode Kegiatan</label></td>
                        <td>:</td>
                        <td width="800px"><input class="form-control" type="text" name="kd_translok" id="kd_translok" value="<?=$kd_translok?>" readonly></td>
                    </tr>
                    <tr>
                        <td><label>Uraian Kegiatan</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="translok" id="translok" value="<?=$translok?>" readonly></td>
                    </tr>
                    <tr>
                        <td><label>Volume Awal (POK)</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="vol_a" id="vol_a" value="<?=$vol_a?>" onchange="hitung()"></td>
                    </tr>
                    <tr>
                        <td><label>Satuan</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="sat" id="sat" value="<?=$sat?>" readonly></td>
                    </tr>
                    <tr>
                        <td><label>Rate Translok</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="rate" id="rate" value="<?=$rate?>" onchange="hitung()"></td>
                    </tr>
                    <tr>
                        <td><label>Total Anggaran</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="jml_a" id="jml_a" value="<?=$jml_a?>" readonly></td>
                    </tr>
                    <tr>
                        <td><label>Realisasi (volume)</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="r_v" id="r_v" value="<?=$r_v?>" onchange="hitung()" readonly></td>
                    </tr>
                    <tr>
                        <td><label>Sisa (volume)</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="sisa_v" id="sisa_v" value="<?=$sisa_v?>" readonly></td>
                    </tr>
                    <tr>
                        <td><label>Sisa (anggaran)</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="sisa_a" id="sisa_a" value="<?=$sisa_a?>" readonly></td>
                    </tr>
                    <tr><td colspan="3"><br><br></td></tr>
                    
                    <tr>
                        <td><a href="master_translok.php" type="button" class="btn btn-danger float-left" >BATAL</a></td>
                        <td></td>
                        <td><input type="submit" class="btn btn-primary float-right" value="SIMPAN" name="simpan" id="simpan"></td>
                    </tr>
                </table>
         
            </div>
              <!-- /.col -->
          </div>
          </form>
            <!-- /.row -->
        </div>
          <!-- /.card-body -->
          
      </div>
    </section>
    </div>
  
  </div>
  <!-- /.content-wrapper -->
 <?php
 include 'footer.php';
 ?>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->
</
</body>
</html>

<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- Select2 -->
<script src="plugins/select2/js/select2.full.min.js"></script>
<!-- Bootstrap4 Duallistbox -->
<script src="plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js"></script>
<!-- InputMask -->
<script src="plugins/moment/moment.min.js"></script>
<script src="plugins/inputmask/jquery.inputmask.min.js"></script>
<!-- date-range-picker -->
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<!-- bootstrap color picker -->
<script src="plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Bootstrap Switch -->
<script src="plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>
<!-- BS-Stepper -->
<script src="plugins/bs-stepper/js/bs-stepper.min.js"></script>
<!-- dropzonejs -->
<script src="plugins/dropzone/min/dropzone.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- Page specific script -->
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

<script  type="text/javascript">
    
    function hitung() {
  
      var vol_a = document.getElementById('vol_a').value;
      var rate = document.getElementById('rate').value;
      var r_v = document.getElementById('r_v').value;
      
      var jml_a = vol_a*rate;
      var sisa_v = vol_a-r_v;  
      var sisa_a = sisa_v*rate;
      
      document.getElementById('jml_a').value=jml_a;
      document.getElementById('sisa_v').value=sisa_v;
      document.getElementById('sisa_a').value=sisa_a;
      }
</script>