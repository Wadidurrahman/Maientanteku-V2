<?php
include "navar.php";
$nav3 = "nav-link active";
$nav32 = "nav-link active";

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
        SELECT tahun,kd_bulan,id, nama, kd_asal, asal, ur_giat,COUNT(id) AS jml_giat, SUM(jml_hr) AS total_hr
        FROM petugas 
        WHERE tahun = '".$tahun."' AND kd_bulan = '".$kd_bulan."'
        GROUP BY id,kd_bulan,tahun
        ORDER BY total_hr DESC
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
        SELECT tahun,kd_bulan,id, nama, kd_asal, asal, ur_giat,COUNT(id) AS jml_giat, SUM(jml_hr) AS total_hr
        FROM petugas 
        WHERE tahun = '".$tahun."' AND kd_bulan = '".$kd_bulan."'
        GROUP BY id,kd_bulan,tahun
        ORDER BY total_hr DESC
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
                <h3 class="card-title">Rekap Honor per Mitra Bulan : <?=$nm_bulan?> <?=$tahun?></h3>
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
                    <th width="150px">ID_SOBAT</th>
                    <th>NAMA</th>
                    <th colspan="2">ASAL KECAMATAN</th>
                    <th width="150px">JML KEGIATAN</th>
                    <th width="150px">Jumlah Honor</th>
                    <th width="30px">View</th>
                  </tr>
                  </thead>
                  <tbody>
                        <?php while ($plan = mysqli_fetch_array($q_detail)) { ?>
                            <tr>
                                <td><?=$plan['id']?></td>
                                <td><?= htmlspecialchars($plan['nama']) ?></td>
                                <td align="center" width="30px"><?=$plan['kd_asal']?></td>
                                <td width="120px"><?= htmlspecialchars($plan['asal']) ?></td>
                                <td align="center"><?=$plan['jml_giat']?></td>
                                <td align="right"><?=number_format($plan['total_hr'],'0',',',' ')?></td>
                                <td>
                                    <button onclick="showDetail(
                                        '<?= $plan['id'] ?>',
                                        '<?= $plan['nama'] ?>',
                                        <?= $plan['kd_bulan'] ?>,
                                        <?= $plan['tahun'] ?>
                                            )" class="btn btn-block btn-info btn-xs" ><i class="nav-icon fas fa-search"></i>
                                        
                                    </button>
                                </td>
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
<div id="modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5);">
    <div style="background:#fff; width:60%; margin:50px auto; padding:20px; position:relative;">
        <h3 id="modalTitle"></h3>
         <button onclick="closeModal()" style="width:100px;" class="btn btn-block btn-danger" >CLOSE</button>
        <div id="modalContent">
            Loading...
        </div>

        
    </div>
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
      "ordering": false,
      "info": true,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#tb1_wrapper .col-md-6:eq(0)');
  });
</script>



<script>
function setBulan() {   
  const bln = document.getElementById("bulan").value;
  window.location.href = "somala_view.php?bulan=" + encodeURIComponent(bln) ;
}

function showDetail(id, nama, bulan, tahun) {
    if(bulan<10){
        var bln = '0'+bulan;
    }else{
        var bln = bulan;
    }
    document.getElementById('modal').style.display = 'block';
    document.getElementById('modalTitle').innerHTML =
        'Detail Pekerjaan: ' + nama + '    pada Bulan : ' + bln + ' / ' + tahun;

    fetch('detail_pekerjaan.php?id=' + id + '&bulan=' + bln + '&tahun=' + tahun)
        .then(response => response.text())
        .then(data => {
            document.getElementById('modalContent').innerHTML = data;
        });
}

function closeModal() {
    document.getElementById('modal').style.display = 'none';
}
</script>