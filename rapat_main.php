<?php
include "navar.php";
$nav3 = "nav-link active";
$nav31 = "nav-link active";

include "header.php";
include "koneksi.php";

if(isset($_SESSION['username'])){
  $level = $_SESSION['level'];
  $tahun = $_SESSION['tahun'];
  $nip = $_SESSION['nip'];
  $nama = $_SESSION['nama'];
  $user=$_SESSION['username'];
} else { ?>
  <script>window.location='login.php';</script>
<?php 
}

$bl = $db->query("SELECT * FROM bulan")->fetchAll(PDO::FETCH_ASSOC);

if(isset($_GET['bulan'])){
    $bulan = $_GET['bulan'];
    $kd_bulan = substr($_GET['bulan'],0,2);
    $nm_bulan = substr($_GET['bulan'], 3);
        
        $q_rapat= mysqli_query($connect, "SELECT * FROM rapat WHERE tahun='".$tahun."' AND bulan='".$kd_bulan."'  ORDER by tgl ");
    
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
    
    $q_rapat= mysqli_query($connect, "SELECT * FROM rapat WHERE tahun='".$tahun."' AND bulan='".$kd_bulan."'  ORDER by tgl "); 
}

?>

<body>
 
<div class="content-wrapper"> 
   <section class="content">
    <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <form class="form-horizontal" method="post" action="rapat_input.php" >
                <div class="row">  
                  <div class="col-md-9">
                      <table>
                          <tr>
                              <td width="60px">Bulan :</td>
                              <td>
                                <select class="form-control" name="bulan"  id="bulan" required onchange="setBulan()" placeholder="Pilih buan">
                                    <option value="<?=$kd_bulan?>"><?=$kd_bulan?> <?=$nm_bulan?></option>
                                    <?php foreach ($bl as $bln): ?>
                                        <option value="<?=$bln['kd_bulan']?>"><?=$bln['kd_bulan']?> <?= htmlspecialchars($bln['nm_bulan']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                              </td>
                          </tr>
                      </table>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary float-right"><i class="fas fa-plus"></i> Tambah</button>
                    </div>
              </div>
                </div>
              </form>
          </div>
        </div>
    </div>
   </section>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <table class="table table-bordered table-striped" id="tabel1">
                  <thead>
                  <tr>
                    <th width="30px">No</th>
                    <th width="80px">Tanggal</th>
                    <th width="60px">Waktu</th>
                    <th width="120px">NAMA PEMOHON</th>
                    <th width="600px">ACARA</th>
                    <th width="80px">Jml Peserta</th>
                    <th width="30px">Del</th>
                    <th width="30px">Edit</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php                                
                        $i=0;
                        
                        
                        while ($record_rapat = mysqli_fetch_array($q_rapat)){
                          $i++;
                          $tgl=$record_rapat['tgl'];
                          $waktu=$record_rapat['waktu'];
                          $nama=$record_rapat['nama'];
                          $acara=$record_rapat['acara'];
                          $peserta=$record_rapat['jml_peserta'];
  
                          
                    ?>
                  <tr>
                    <td><?=$i?></td>
                    <td><?=$tgl?></td>
                    <td><?=$waktu?></td>
                    <td><?=$nama?></td>
                    <td><?=$acara?></td>
                    <td align="right"><?=$peserta?></td>
                    
                    <td><a href="" type="button" class="btn btn-block btn-danger btn-xs" ><i class="nav-icon fas fa-trash"></i></a>
                            
                    </td>
                    <td>
                        <a href="" type="button" class="btn btn-block btn-warning btn-xs" ><i class="nav-icon fas fa-edit"></i></a>
                    </td>
                    
                  </tr>
                  <?php }?>
                  </tbody>
                </table>
                    
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
  </div>
</body>



<?php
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
<script>
  $(function () {
    $('#tabel1').DataTable({
      "responsive": true, 
      "lengthChange": true, 
      "autoWidth": false,
      "paging": true,
      "searching": true,
      "ordering": false,
      "info": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#tabel1_wrapper .col-md-6:eq(0)');
    
  });
</script>
<script type="text/javascript">
function setBulan(value){
        //membuat parameter dan memanggil value dari id select
        var bulan= document.getElementById("bulan").value;

        //menampilkan hasil pada class hasil
        window.location.href = "rapat_main.php?bulan=" + encodeURIComponent(bulan) ;
        
        document.close();
  }
  
</script>