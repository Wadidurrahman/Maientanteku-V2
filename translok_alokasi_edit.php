<?php
include "navar.php";
$nav2 = "nav-link active";
$nav22 = "nav-link  active";

include "header.php";
include "koneksi.php";


if(isset($_SESSION['nama'])){
  $nama = $_SESSION['nama'];
  $level = $_SESSION['level'];
  $user = $_SESSION['username'];
  $tahun = $_SESSION['tahun'];
  
  
} else { ?>
  <script>window.location='login.php';</script>
<?php 
}
$id = $_GET['id'];
$q= mysqli_query($connect, "SELECT 
        ta.id, 
        ta.tahun, 
        ta.bulan AS bulan, 
        ta.id_translok AS id_translok, 
        ta.nip_lama AS nip_lama, 
        ta.jadwal_a AS jadwal_a,
        ta.jadwal_b AS jadwal_b,
        ta.vol AS vol, 
        ta.user AS user,
        e.nama AS nama, 
        a.translok AS translok
        FROM translok_alokasi ta
        JOIN organik e ON ta.nip_lama = e.nip_lama
        JOIN translok_master a ON ta.id_translok = a.id_translok
        WHERE id = '".$id."'
    ");
$plans = mysqli_fetch_array($q);


$bulanIndo = [
    '01' => 'Januari',
    '02' => 'Februari',
    '03' => 'Maret',
    '04' => 'April',
    '05' => 'Mei',
    '06' => 'Juni',
    '07' => 'Juli',
    '08' => 'Agustus',
    '09' => 'September',
    '10' => 'Oktober',
    '11' => 'November',
    '12' => 'Desember'
    ];
    $kd_bulan = $plans['bulan'];
    $nm_bulan = $bulanIndo[$kd_bulan];
    $id_translok = $plans['id_translok'];
    $translok = $plans['translok'];
    $jadwal_a = $plans['jadwal_a'];
    $jadwal_b = $plans['jadwal_b'];
    $vol = $plans['vol'];
    $nip_lama = $plans['nip_lama'];
    $nama = $plans['nama'];
    
if(isset($_POST['simpan'])){
    $tgl_a=$_POST['jadwala'];
    $tgl_b=$_POST['jadwalb'];
    $vol=$_POST['vol'];
    $nip_lama = $_POST['nip_lama'];
    
    $q_sum= mysqli_query($connect, "SELECT SUM(vol) AS volume FROM translok_alokasi WHERE nip_lama = '".$nip_lama."' AND bulan = '".$kd_bulan."'");
    $dt_sum = mysqli_fetch_array($q_sum);
    
    $q_j= mysqli_query($connect, "SELECT * FROM translok_alokasi WHERE id = '".$id."'");
    $dt_j = mysqli_fetch_array($q_j);
    $j = $dt_j['vol'];
    
    $volume = $dt_sum['volume'] - $j + $vol;
    if ($volume > 16) {
        ?>
        <script>alert('GAGAL SIMPAN Volume O-K Pada Bulan ini lebih dari 16')</script>
        <script>
            window.location='translok_alokasi.php?bulan=<?=$kd_bulan?> <?=$nm_bulan?>';
        </script>
        <?php
    } else {
        $q_edit= mysqli_query($connect, "UPDATE translok_alokasi SET  jadwal_a = '".$tgl_a."', jadwal_b = '".$tgl_b."', vol = '".$vol."' WHERE id = '".$id."'");
            if($q_edit){
                ?>
                <script>alert('Data Alokasi BERHASIL di Ubah')</script>
                <script>window.location='translok_alokasi.php?bulan=<?=$kd_bulan?> <?=$nm_bulan?>';</script>
                <?php
            }else{
                ?>
                <script>alert('Error.....')</script>
                <script>window.location='translok_alokasi.php?bulan=<?=$kd_bulan?> <?=$nm_bulan?>';</script>
                <?php 
            }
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
            <h3 class="card-title">Alokasi Translok Dalam Kota Tahun <?=$tahun?></h3>
          </div>
          <form class="form-horizontal" method="post" >
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Bulan:</label>
                    <select class="form-control" name="bulan"  id="bulan" readonly>
                        <option value="<?=$kd_bulan?> <?=$nm_bulan?>"><?=$kd_bulan?> <?=$nm_bulan?></option>
                    </select>
                </div>
                <div class="form-group">
                  <label>Kegiatan Translok Dalam Kota:</label><br>
                    <select class="form-control select2" name="id_translok" readonly>
                            <option value="<?= $id_translok?>"><?= htmlspecialchars($translok) ?></option>
                    </select>
                </div>
                <div class="form-group">
                  <label>Jadwal (Range tanggal)</label>
                  <div class="input-group">
                    <input type="date" class="form-control float-right" id="tanggala" name="jadwala" value="<?= $jadwal_a?>">&nbsp; s.d &nbsp;
                    <input type="date" class="form-control float-right" id="tanggalb" name="jadwalb" value="<?= $jadwal_b?>">
                  </div>
                  <!-- /.input group -->
                </div>
              </div>
              <!-- /.col -->
              <div class="col-md-6">
                <div class="form-group">
                  <label>Pegawai:</label><br>
                    <select class="form-control select2" name="nip_lama" readonly>
                            <option value="<?=$nip_lama?>"><?= htmlspecialchars($nama) ?></option>
                    </select>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Volume O-K:</label>
                  <input type="text" class="form-control"  name="vol" value="<?= $vol?>">
                </div>
                <div class="form-group">
                    <label style="color:red">Sebelum SIMPAN pastikan bahwa anda Yakin akan mengubah alokasi ini</label><br>
                  <a href="translok_alokasi.php?bulan=<?=$kd_bulan?> <?=$nm_bulan?>" type="button" class="btn btn-primary float-left" >BATAL</a>
                  <input type="submit" class="btn btn-primary float-right" value="SIMPAN" name="simpan" id="simpan">
                </div>
              </div>
              <!-- /.col -->
            </div>
            <!-- /.row -->
          </div>
          <!-- /.card-body -->
          </form>
        </div>
        
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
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
