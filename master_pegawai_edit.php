<?php
include "navar.php";
$nav0 = "nav-link active";
$nav01 = "nav-link active";


include "header.php";
include "koneksi.php";


if(isset($_SESSION['nama'])){
  $nama = $_SESSION['nama'];
  $level = $_SESSION['level'];
  $user = $_SESSION['username'];
  $tahun = $_SESSION['tahun'];
  
  
} else { ?>
  <script>window.location='login.php';</script>
  
   <!-- nip_lama   nip_baru    nama    jabatan    gol    jk    username    password    level-->
<?php 
}
$nip_lama = $_GET['nip_lama'];
$q= mysqli_query($connect, "SELECT * FROM organik WHERE nip_lama = '".$nip_lama."'");
$peg = mysqli_fetch_array($q);
    $nip_baru = $peg['nip_baru'];
    $nama = $peg['nama'];
    $jabatan = $peg['jabatan'];
    $gol = $peg['gol'];
    $jk = $peg['jk'];
    $username = $peg['username'];
    $level = $peg['level'];
    if($level==1){
      $nm_level = "Admin";
    }elseif ($level==9) {
      $nm_level = "Ketua Tim";  
    }else{
      $nm_level = "User";
    }
    
if(isset($_POST['simpan'])){
    
    $jabatan_a=$_POST['jabatan'];
    $gol_a=$_POST['gol'];
    
    $username_a=$_POST['username'];
    $level_a=$_POST['level'];
    
    $sql_edit = mysqli_query($connect, "UPDATE organik SET jabatan='".$jabatan_a."',gol='".$gol_a."',username='".$username_a."',level='".$level_a."' WHERE nip_lama='".$nip_lama."'");

    if($sql_edit){
    ?>
        <script>alert('Sukses !!! Perubahan Data Pegawai Berhasil DISIMPAN ')</script>
        <script>window.location='master_pegawai.php';</script>
    <?php 
    }else{
    ?>
        <script>alert('Error.... Perubahan Data Pegawai GAGAL di SIMPAN!!!   Cek Kembali kembali')</script>
        <script>window.location='master_pegawai_edit.php';</script>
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
            <h3 class="card-title">Edit Data Pegawai</h3>
          </div>
          <form class="form-horizontal" method="post" >
          <div class="card-body">
            <div class="row">
                <table>
                    <tr>
                        <td width="200px"><label>NIP-LAMA</label></td>
                        <td width="20px">:</td>
                        <td width="400px"><input class="form-control" type="text" name="nip_lama" id="nip_lama" value="<?=$nip_lama?>" readonly></td>
                    </tr>
                    <tr>
                        <td><label>NIP-BARU</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="nip_baru" id="nip_baru" value="<?=$nip_baru?>" readonly></td>
                    </tr>
                    <tr>
                        <td><label>NAMA PEGAWAI</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="nama" id="nama" value="<?=$nama?>" readonly></td>
                    </tr>
                    <tr>
                        <td><label>JABATAN</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="jabatan" id="jabatan" value="<?=$jabatan?>"></td>
                    </tr>
                    <tr>
                        <td><label>GOLONGAN</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="gol" id="gol" value="<?=$gol?>"></td>
                    </tr>
                    <tr>
                        <td><label>JENIS KELAMIN</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="jk" id="jk" value="<?=$jk?>" readonly></td>
                    </tr>
                    <tr>
                        <td><label>USERNAME</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="username" id="username" value="<?=$username?>" readonly></td>
                    </tr>
                    
                    <tr>
                        <td><label>LEVEL USER</label></td>
                        <td>:</td>
                        <td>
                            <select class="form-control" name="level"  id="level" required placeholder="Pilih Level">
                               <option value="<?=$level?>"> <?=$level.'. '.$nm_level?></option>
                               <option value="1"> 1. Admin</option>
                               <option value="2"> 2. User</option>
                               <option value="9"> 9. Ketua Tim</option>
                            </select>
                        </td>
                    </tr>
                    <tr><td colspan="3"><br><br></td></tr>
                    
                    <tr>
                        <td><a href="master_pegawai.php" type="button" class="btn btn-danger float-left" >BATAL</a></td>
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
