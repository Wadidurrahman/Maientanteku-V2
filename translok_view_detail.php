<?php
include "navar.php";
$nav2 = "nav-link active";
$nav24 = "nav-link  active";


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
$bl = $db->query("SELECT * FROM bulan")->fetchAll(PDO::FETCH_ASSOC);

if(isset($_GET['bulan'])){
    $bulan = $_GET['bulan'];
    $kd_bulan = substr($_GET['bulan'],0,2);
    $nm_bulan = substr($_GET['bulan'], 3);
         
    $q_detail= mysqli_query($connect, "
        SELECT translok_detail.id, translok_detail.th, translok_detail.bl, translok_detail.id_translok AS id_translok, translok_detail.nip_l AS nip_lama, translok_detail.tgl AS tanggal, organik.nama AS nama, translok_master.translok AS ur_translok
        FROM translok_detail 
        JOIN organik ON translok_detail.nip_l = organik.nip_lama
        JOIN translok_master ON translok_detail.id_translok = translok_master.id_translok
        WHERE th = '".$tahun."' AND bl = '".$kd_bulan."'
        ORDER BY nip_l, tgl
    ");
    
}else{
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
    
    $kd_bulan = date('m');
    $nm_bulan = $bulanIndo[$kd_bulan];
    $q_detail= mysqli_query($connect, "
        SELECT translok_detail.id, translok_detail.th, translok_detail.bl, translok_detail.id_translok AS id_translok, translok_detail.nip_l AS nip_lama, translok_detail.tgl AS tanggal, organik.nama AS nama, translok_master.translok AS ur_translok
        FROM translok_detail 
        JOIN organik ON translok_detail.nip_l = organik.nip_lama
        JOIN translok_master ON translok_detail.id_translok = translok_master.id_translok
        WHERE th = '".$tahun."' AND bl = '".$kd_bulan."'
        ORDER BY nip_l, tgl
    ");
}
?>

<div class="wrapper">
    <div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- SELECT2 EXAMPLE -->
        

        <div class="row">
          
          <div class="col-md-12">
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Daftar Translok Pegawai Bulan : <?=$nm_bulan?> <?=$tahun?></h3>
              </div>
              <div class="card-body">
              <form class="form-horizontal" method="post" action="translok_alokasi_input.php" >
                <div class="row">  
                  <div class="col-md-2">
                      <select class="form-control" name="bulan"  id="bulan" required onchange='setBulan()' placeholder="Pilih buan">
                        <option value="<?=$kd_bulan?> <?=$nm_bulan?>"><?=$kd_bulan?> <?=$nm_bulan?></option>
                        <?php foreach ($bl as $bln): ?>
                            <option value="<?=$bln['kd_bulan']?> <?=$bln['nm_bulan']?>"><?=$bln['kd_bulan']?> <?= htmlspecialchars($bln['nm_bulan']) ?></option>
                        <?php endforeach; ?>
                    </select>
                  </div>
                </div>
              </form>
              </div>
              <div class="card-body">
                <table id="tb1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th width="200px">NAMA</th>
                    <th>KEGIATAN TRANSLOK</th>
                    <th width="100px">Tanggal</th>
                  </tr>
                  </thead>
                  <tbody>
                        <?php while ($plan = mysqli_fetch_array($q_detail)) { ?>
                            <tr>
                                <td><?= htmlspecialchars($plan['nama']) ?></td>
                                <td><?= htmlspecialchars($plan['ur_translok']) ?></td>
                                <td align="center"><?= date('d-m-Y', strtotime($plan['tanggal'])) ?></td>
                            </tr>
                        <?php } ?>
                  </tbody>
                </table>
              </div>
              
              <!-- /.card-body -->
            </div>
            
            <!-- Bootstrap Switch -->
            
            <!-- /.card -->
          </div>
          <!-- /.col (right) -->
        </div>
        <!-- /.row -->
        
        <!-- /.row -->
        
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
 

</div>

</body>
</html>
<?php
 include 'footer.php';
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



<script>
  $(function () {
    $('#tb1').DataTable({
      "responsive": true, 
      "lengthChange": true, 
      "autoWidth": false,
      "paging": true,
      "searching": true,
      "ordering": true,
      "info": true,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#tb1_wrapper .col-md-6:eq(0)');
  });
</script>



<script>
function setBulan() {   
  const bln = document.getElementById("bulan").value;
  window.location.href = "translok_view_detail.php?bulan=" + encodeURIComponent(bln) ;
}
</script>