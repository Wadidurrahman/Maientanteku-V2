<?php
include "navar.php";
$nav2 = "nav-link active";
$nav23 = "nav-link active";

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
    
$dt_tgl_offa = mysqli_query($connect,"SELECT tgl FROM translok_tgl_off");
$tgl_offa = [];

while ($rowa=mysqli_fetch_array($dt_tgl_offa)) {
    $tgl_offa[] = $rowa['tgl']; // format sudah YYYY-MM-DD
}

$dt_tgl_offb = mysqli_query($connect,"SELECT * FROM translok_detail WHERE nip_l = '".$nip_lama."'");

$tgl_offb = [];
if(mysqli_num_rows($dt_tgl_offb) ==0){
    $tgl_offb = [];
}else{
while ($rowb=mysqli_fetch_array($dt_tgl_offb)) {
    $tgl_offb[] = $rowb['tgl']; // format sudah YYYY-MM-DD
}
}

$tgl_off = array_unique(array_merge($tgl_offa, $tgl_offb));   
    
if(isset($_POST['simpan'])){
    $tgl = $_POST['tgl'];
    $id_d = $id.$tgl;    
    
    $q_cek_t = mysqli_query($connect,"SELECT * FROM translok_detail WHERE id_alokasi = '".$id."'");
    $cek_t = mysqli_num_rows($q_cek_t);
     
    $q_cek_v = mysqli_query($connect,"SELECT * FROM translok_alokasi WHERE id = '".$id."'");
    $v_t = mysqli_fetch_array($q_cek_v)['vol'];
   
    if($cek_t < $vol){
        $q_simpan = mysqli_query($connect, "INSERT INTO translok_detail (id, id_alokasi, th, bl, id_translok, nip_l, tgl)
                VALUES ('".$id_d."', '".$id."', '".$tahun."', '".$kd_bulan."', '".$id_translok."', '".$nip_lama."', '".$tgl."')");
            if($q_simpan){
                ?>
                <script>window.location='translok_detail_input.php?id=<?=$id?>';</script>
                <?php
            }else{
                ?>
                <script>alert('Error.....')</script>
                <script>window.location='translok_detail_input.php?id=<?=$id?>';</script>
                <?php 
            }
    }else{
        ?>
        <script>alert('GAGAL SIMPAN, Jumlah O-K tidak boleh melebihi ALOKASI')</script>
        <script>window.location='translok_detail_input.php?id=<?=$id?>';</script>
        <?php
    }
}
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<div class="wrapper">
    <div class="content-wrapper">
    <!-- Main content -->
        <section class="content">
          <div class="container-fluid">
            <!-- SELECT2 EXAMPLE -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Input Tanggal Translok Pegawai a.n. <?=$nama?> Tahun <?=$tahun?></h3>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">

                      <table>
                            <tr>
                                <td width="120">Bulan</td>
                                <td width="20">:</td>
                                <td><strong><?=$nm_bulan?> <?=$tahun?></strong></td>
                            </tr>
                            <tr>
                                <td valign="top">Kegiatan</td>
                                <td valign="top">:</td>
                                <td valign="top">
                                    <?= htmlspecialchars($translok) ?>
                                </td>
                            </tr>
                      </table>

                  </div>
                  <!-- /.col -->
                  <div class="col-md-6">

                    <table>
                        <tr>
                            <td width="120">Jadwal</td>
                            <td width="20">:</td>
                            <td>
                             <?= date('d-M-Y', strtotime($jadwal_a)) ?>&nbsp; s.d &nbsp;<?= date('d-M-Y', strtotime($jadwal_b)) ?>
                            </td>
                        </tr>
                        <tr>
                            <td width="120">Volume OK</td>
                            <td width="20">:</td>
                            <td><?= $vol?>&nbsp;&nbsp; (O-K)</td>
                        </tr>
                    </table>
                  </div>
                  <!-- /.col -->
                </div>
                <!-- /.row -->

            <a href="translok_detail.php?bulan=<?=$kd_bulan?> <?=$nm_bulan?>" type="button" class="btn btn-primary float-left" > KEMBALI</a>
              <form class="form-horizontal" method="post" >
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12">
                      <center> 
                    <table border="1px">
                        <tr>
                            <td width="120" align="center">Input Tanggal :</td>
                            <td>
                                <input type="text" name="tgl" id="tgl" class="form-control">
                            </td>
                            <td>
                                <input type="submit" class="btn btn-primary" value="SIMPAN" name="simpan" id="simpan">
                            </td>
                        </tr>
                    </table>
                      </center>
                </div>
                <!-- /.row -->
              </div>
              </div>
              </form>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12">  
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kegiatan</th>
                    <th>Aksi</th>
                  </tr>
                  </thead>
                  <tbody>
                      <?php
                      $i=1;
                    
                        $q_dt = mysqli_query($connect,"SELECT td.id AS id, td.tgl AS tgl, tm.translok AS translok FROM translok_detail td JOIN translok_master tm ON td.id_translok = tm.id_translok WHERE th='".$tahun."' AND bl='".$kd_bulan."'AND nip_l='".$nip_lama."' ORDER BY tgl");
                        while ($r_dt = mysqli_fetch_assoc($q_dt)){
                            $tanggal=$r_dt['tgl'];
                            $ur_translok=$r_dt['translok'];
                            ?>
                      <tr>
                          <td><?=$i++?></td>
                          <td><?=$tanggal?></td>
                          <td><?=$ur_translok?></td>
                          <td><a class="btn btn-danger btn-sm" href="translok_detail_del.php?id=<?=$r_dt['id']?>"><i class="nav-icon fas fa-trash"></i></a></td>
                      </tr>
                     <?php } ?>
                  </tbody>
                </table>
            </div>
           </div>
          </div>
          </div>
           </div>
          </div>
          <!-- /.container-fluid -->
        </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
 
</div>
<!-- ./wrapper -->
<?php
 include 'footer.php';
 ?>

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
<script src="../plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- AdminLTE App -->
<script src="../dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
  const bulan = "<?php echo $kd_bulan;?>"; 
  const disabledDates = <?php echo json_encode($tgl_off); ?>;
  const tahun = new Date().getFullYear();

  const tanggalAwal = "<?php echo date('Y-m-d', strtotime($jadwal_a)); ?>";
  const tanggalAkhir = "<?php echo date('Y-m-d', strtotime($jadwal_b)); ?>";

  flatpickr("#tgl", {
    dateFormat: "Y-m-d",
    minDate: tanggalAwal,
    maxDate: tanggalAkhir,
    disable: disabledDates,
    
  });
</script>

<script>
  $(function () {
    $('#example1').DataTable({
      "responsive": true, 
      "lengthChange": true, 
      "autoWidth": false,
      "paging": true,
      "searching": true,
      "ordering": false,
      "info": true,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });
</script>