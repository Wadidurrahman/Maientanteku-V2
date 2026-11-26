<?php
include "navar.php";
$nav0 = "nav-link active";
$nav02 = "nav-link active";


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
$id = $_GET['id'];
$q= mysqli_query($connect, "SELECT * FROM kegiatan WHERE id = '".$id."'");
$keg = mysqli_fetch_array($q);
    $kd_tim = $keg['kd_tim'];
    $nm_tim = $keg['nm_tim'];
    $kd_giat = $keg['kd_giat'];
    $ur_giat = $keg['ur_giat'];
    $sat = $keg['sat'];
    $hr_sat = $keg['hr_sat'];
    
    
if(isset($_POST['simpan'])){
    
    $sat_a=$_POST['sat'];
    $hr_sat_a=$_POST['hr_sat'];
        
    $sql_edit = mysqli_query($connect, "UPDATE kegiatan SET sat='".$sat_a."',hr_sat='".$hr_sat_a."' WHERE id='".$id."'");

    if($sql_edit){
    ?>
        <script>alert('Sukses !!! Perubahan Data Berhasil DISIMPAN ')</script>
        <script>window.location='master_honor.php';</script>
    <?php 
    }else{
    ?>
        <script>alert('Error.... Perubahan Data GAGAL di SIMPAN!!!   Cek Kembali kembali')</script>
        <script>window.location='master_honor_edit.php';</script>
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
            <h3 class="card-title">Edit Data Honor Kegiatan</h3>
          </div>
          <form class="form-horizontal" method="post" >
          <div class="card-body">
            <div class="row">
                <table>
                    <tr>
                        <td width="200px"><label>Tim Kerja</label></td>
                        <td width="20px">:</td>
                        
                        <td width="800px"><input  class="form-control" type="text" name="nm_tim" id="nm_tim" value="<?=$kd_tim.". ".$nm_tim?>" readonly></td>
                    </tr>
                    <tr>
                        <td><label>Kegiatan</label></td>
                        <td>:</td>
                        
                        <td><input class="form-control" type="text" name="ur_giat" id="ur_giat" value="<?=$kd_giat.". ".$ur_giat?>" readonly></td>
                    </tr>
                    <tr>
                        <td><label>Satuan</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="sat" id="sat" value="<?=$sat?>"></td>
                    </tr>
                    <tr>
                        <td><label>Honor Satuan</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="hr_sat" id="hr_sat" value="<?=$hr_sat?>"></td>
                    </tr>
                   
                    <tr><td colspan="3"><br><br></td></tr>
                    
                    <tr>
                        <td><a href="master_honor.php" type="button" class="btn btn-danger float-left" >BATAL</a></td>
                        <td></td>
                        <td><input type="submit" class="btn btn-primary float-right" value="SIMPAN PERUBAHAN" name="simpan" id="simpan"></td>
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
