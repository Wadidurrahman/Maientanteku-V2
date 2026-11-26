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
if(isset($_POST['simpan'])){
    $nip_lama=$_POST['nip_lama'];
    $nip_baru=$_POST['nip_baru'];
    $nama=$_POST['nama'];
    $jabatan=$_POST['jabatan'];
    $gol=$_POST['gol'];
    $jk=$_POST['jk'];
    $username=$_POST['username'];
    $level=$_POST['level'];
    $password = md5('123456');

    $sql_add = mysqli_query($connect, "INSERT INTO organik(nip_lama,nip_baru,nama,jabatan,gol,jk,username,password,level) VALUES('$nip_lama','$nip_baru','$nama','$jabatan','$gol','$jk','$username','$password','$level')");

    if($sql_add){
    ?>
        <script>alert('Sukses !!! Data Pegawai Berhasil DISIMPAN ')</script>
        <script>window.location='master_pegawai.php';</script>
    <?php 
    }else{
    ?>
        <script>alert('Error.... Data Pegawai GAGAL di SIMPAN!!!   Cek Kembali kembali')</script>
        <script>window.location='master_pegawai_add.php';</script>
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
            <h3 class="card-title">Input Data Pegawai</h3>
          </div>
          <form class="form-horizontal" method="post" >
          <div class="card-body">
            <div class="row">
                <table>
                    <tr>
                        <td width="200px"><label>NIP-LAMA</label></td>
                        <td width="20px">:</td>
                        <td width="400px"><input class="form-control" type="text" name="nip_lama" id="nip_lama"></td>
                    </tr>
                    <tr>
                        <td><label>NIP-BARU</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="nip_baru" id="nip_baru"></td>
                    </tr>
                    <tr>
                        <td><label>NAMA PEGAWAI</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="nama" id="nama"></td>
                    </tr>
                    <tr>
                        <td><label>JABATAN</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="jabatan" id="jabatan"></td>
                    </tr>
                    <tr>
                        <td><label>GOLONGAN</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="gol" id="gol"></td>
                    </tr>
                    <tr>
                        <td><label>JENIS KELAMIN</label></td>
                        <td>:</td>
                        <td><select class="form-control" name="jk"  id="jk" required placeholder="Pilih Level">
                               <option value="LK">Laki-laki</option>
                               <option value="PR">Perempuan</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td><label>USERNAME</label></td>
                        <td>:</td>
                        <td><input class="form-control" type="text" name="username" id="username"</td>
                    </tr>
                    <tr><td colspan="2"></td><td>Username samakan dengan username Community BPS tanpa "@mailhost.bps.go.id"</td></tr>
                    <tr>
                        <td><label>LEVEL USER</label></td>
                        <td>:</td>
                        <td>
                            <select class="form-control" name="level"  id="level" required placeholder="Pilih Level">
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
