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
$tim = $db->query("SELECT * FROM tim WHERE tahun='".$tahun."'")->fetchAll(PDO::FETCH_ASSOC);

if(isset($_GET['tim'])){
    $kd_tim = substr($_GET['tim'],0,2);
    $nm_tim = substr($_GET['tim'],3);
    $sq_g = mysqli_query($connect,"SELECT MAX(kd_giat) AS no_max FROM kegiatan WHERE tahun='".$tahun."' AND kd_tim='".$kd_tim."'");
    $r_nomr = mysqli_fetch_assoc($sq_g);
    $nomr = $r_nomr['no_max']+1;
    if ($nomr < 10) {
        $n_kg = "00".$nomr;
    } else if ($nomr < 100) {
        $n_kg = "0".$nomr;
    } else {
        $n_kg = $nomr;
    }
}else{
    $kd_tim="";
    $nm_tim="";
    $n_kg="";
}

if(isset($_POST['simpan'])){
    $kd_tim = substr($_POST['tim'],0,2);
    $nm_tim = substr($_POST['tim'],3);
    $kd_giat=$_POST['kd_giat'];
    $ur_giat=$_POST['ur_giat'];
    $sat=$_POST['sat'];
    $hr_sat=$_POST['hr_sat'];
    $id=$tahun.$kd_tim.$kd_giat;
    
    $sql_add = mysqli_query($connect, "INSERT INTO kegiatan(id,tahun,kd_tim,nm_tim,kd_giat,ur_giat,sat,hr_sat) VALUES('$id','$tahun','$kd_tim','$nm_tim','$kd_giat','$ur_giat','$sat','$hr_sat')");

    if($sql_add){
    ?>
        <script>alert('Sukses !!! Data Berhasil DISIMPAN ')</script>
        <script>window.location='master_honor.php';</script>
    <?php 
    }else{
    ?>
        <script>alert('Error.... Data GAGAL di SIMPAN!!!   Cek Kembali')</script>
        <script>window.location='master_honor_add.php';</script>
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
            <h3 class="card-title">Input Data Kegiatan</h3>
          </div>
          <form class="form-horizontal" method="post" >
          <div class="card-body">
            <div class="row">
                <table>
                    <tr>
                        <td width="200px"><label>Tim Kerja</label></td>
                        <td width="20px">:</td>
                        <td width="800px">
                            <select class="form-control" name="tim" id="tim" required placeholder="Pilih Tim" onChange="setTim()">
                                <option value="<?=$kd_tim?> <?=$nm_tim?>">[<?=$kd_tim?>] <?=$nm_tim?> </option>
                              <?php
                              $q_tim = mysqli_query($connect,"SELECT * FROM tim");   
                                    while($dt_tim = mysqli_fetch_array($q_tim)){
                                    ?>
                                    <option value="<?=$dt_tim['kd_tim']?> <?=$dt_tim['nm_tim']?>">[<?=$dt_tim['kd_tim']?>] <?=$dt_tim['nm_tim']?></option>
                                    <?php 
                                    }
                                    ?>
                            </select>
                        </td>
                    </tr>
                    <tr> 
                        <td><label>Kode Kegiatan</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="kd_giat" id="kd_giat" value="<?=$n_kg?>" readonly></td>
                    </tr>
                    <tr>
                        <td><label>Uraian Kegiatan</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="ur_giat" id="ur_giat"></td>
                    </tr>
                    <tr>
                        <td><label>Satuan</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="sat" id="sat"></td>
                    </tr>
                    <tr>
                        <td><label>Rate Honor per Satuan</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="hr_sat" id="hr_sat"></td>
                    </tr>
                    
                    <tr><td colspan="3"><br><br></td></tr>
                    
                    <tr>
                        <td><a href="master_honor.php" type="button" class="btn btn-danger float-left" >BATAL</a></td>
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
    function setTim(value){
        var tim= document.getElementById("tim").value;
        
        
        //menampilkan hasil pada class hasil
        window.location.href = "master_honor_add.php?tim=" + encodeURIComponent(tim);
       
        document.close();
        
    }
    
    function ambilNomor() {
  
      var no = document.getElementById('nomor').value;    

      var n_kg = "";
        if (no < 10) {
            n_kg = "00" + no;
        } else if (no < 100) {
            n_kg = "0" + no;
        } else {
            n_kg = no.toString();
        }
      document.getElementById('kd_giat').value=n_kg;
      }
</script>