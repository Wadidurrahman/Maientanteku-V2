<!DOCTYPE html>
<html>
<head>
<title>Somala</title>
<script src="jquery.min.js"></script> 
<link rel="stylesheet" type="text/css" href="bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="../plugins/datatables-responsive/responsive.bootstrap4.min.css">
</head>
<style>
h2 {
    color: blue;
}
select 
{
    background: #f7f7f7;
    padding: 2px 5px;
    font-size: 16px;
    width:300px;
}
</style>

<?php
include "navar.php";
$nav3 = "nav-link active";
$nav31 = "nav-link active";

include "header.php";
include "koneksi.php";

if(isset($_SESSION['username'])){
  $level = $_SESSION['level'];
  $tahun = $_SESSION['tahun'];
  $user=$_SESSION['username'];
} else { ?>
  <script>window.location='login.php';</script>
<?php 
}
$q_tim = mysqli_query($connect,"SELECT * FROM tim WHERE tahun='".$tahun."'");
$bl = $db->query("SELECT * FROM bulan")->fetchAll(PDO::FETCH_ASSOC);
$tm = $db->query("SELECT * FROM tim")->fetchAll(PDO::FETCH_ASSOC);

if(isset($_GET['bulan'])){
    $bulan = $_GET['bulan'];
    $tim = $_GET['tim'];
    $kd_bulan = substr($_GET['bulan'],0,2);
    $nm_bulan = substr($_GET['bulan'], 3);
        
        $kd_tim = substr($_GET['tim'],0,2);
        $nm_tim = substr($_GET['tim'],3);
        $q_petgs= mysqli_query($connect, "SELECT * FROM petugas WHERE tahun='".$tahun."' AND kd_bulan='".$kd_bulan."' AND kd_tim='".$kd_tim."' ORDER by kd_giat, nama ");
    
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
    $kd_tim = "";
    $nm_tim = "";
    $kd_bulan = date('m');
    $nm_bulan = $bulanIndo[$kd_bulan];
    
    $q_petgs= mysqli_query($connect, "SELECT * FROM petugas WHERE tahun='".$kd_bulan."' AND kd_bulan='".$kd_bulan."' ORDER by nama "); 
}

?>

<body>
 
<div class="content-wrapper"> 
   <section class="content">
    <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <form class="form-horizontal" method="post" action="somala_input.php" >
                <div class="row">  
                  <div class="col-md-9">
                      <table>
                          <tr>
                              <td width="60px">Bulan :</td>
                              <td>
                                <select class="form-control" name="bulan"  id="bulan" required onchange="setBulan()" placeholder="Pilih buan">
                                    <option value="<?=$kd_bulan?> <?=$nm_bulan?>"><?=$kd_bulan?> <?=$nm_bulan?></option>
                                    <?php foreach ($bl as $bln): ?>
                                        <option value="<?=$bln['kd_bulan']?> <?=$bln['nm_bulan']?>"><?=$bln['kd_bulan']?> <?= htmlspecialchars($bln['nm_bulan']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                              </td><td width="20px"> </td>
                              <td width="50px">Tim :</td>
                              <td>
                                <select class="form-control select2" id="tim" name="tim"  onChange="setTim()" required>
                                    <?php
                                    if($kd_tim==""){
                                        ?>
                                        <option value="">Pilih Tim</option>
                                        <?php
                                    }else{
                                        ?>
                                        <option value="<?=$kd_tim?> <?=$nm_tim?>">[<?=$kd_tim?>] <?=$nm_tim?></option>
                                    <?php
                                    }
                                    $q_tim = mysqli_query($connect,"SELECT * FROM tim WHERE tahun='".$tahun."'");   
                                    while($dt_tim = mysqli_fetch_array($q_tim)){
                                    ?>
                                    <option value="<?=$dt_tim['kd_tim']?> <?=$dt_tim['nm_tim']?>">[<?=$dt_tim['kd_tim']?>] <?=$dt_tim['nm_tim']?></option>
                                    <?php 
                                    }
                                    ?>
                                </select>
                              </td>
                          </tr>
                      </table>
                </div>
                <div class="col-md-3">
                <div class="form-group">
                  <a href="somala_copy.php?tim=<?=$kd_tim?> <?=$nm_tim?>&bulan=<?=$kd_bulan?> <?=$nm_bulan?>" type="button" class="btn btn-success" ><i class="nav-icon fas fa-copy"></i> Copy</a>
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
                    <th>No</th>
                    <th>Bl</th>
                    <th>NAMA</th>
                    <th>Kegiatan</th>
                    <th>Vol</th>
                    <th>Jml Honor</th>
                    <th>Del</th>
                    <th>Edit</th>
                    <th>BAST</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php                                
                        $i=0;
                        
                        
                        while ($record_petgs = mysqli_fetch_array($q_petgs)){
                          $i++;
                          $kd_bl=$record_petgs['kd_bulan'];
                          $id=$record_petgs['id'];
                          $id_a=$record_petgs['id_a'];
                          $nama=$record_petgs['nama'];
                          $giat=$record_petgs['ur_giat'];
                          $vol=$record_petgs['vol'];
                          $jml_hr=$record_petgs['jml_hr'];
                          $kd_giat=$record_petgs['kd_giat'];
                          
                    ?>
                  <tr>
                    <td><?=$i?></td>
                    <td><?=$kd_bl?></td>
                    <td><?=$nama?></td>
                    <td><?=$giat?></td>
                    <td align="right"><?=number_format($vol,'0',',',' ')?></td>
                    <td align="right"><?=number_format($jml_hr,'0',',',' ')?></td>
                    <td><a href="somala_del.php?ida=<?=$id_a?>&tim=<?=$kd_tim?> <?=$nm_tim?>&bulan=<?=$kd_bulan?> <?=$nm_bulan?>&id=<?=$id?>" type="button" class="btn btn-block btn-danger btn-xs" ><i class="nav-icon fas fa-trash"></i></a>
                            
                    </td>
                    <td>
                        <a href="somala_edit.php?ida=<?=$id_a?>&tim=<?=$kd_tim?> <?=$nm_tim?>&bulan=<?=$kd_bulan?> <?=$nm_bulan?>&id=<?=$id?>" type="button" class="btn btn-block btn-warning btn-xs" ><i class="nav-icon fas fa-edit"></i></a>
                    </td>
                    <td>
                        <a href="somala_bast.php?ida=<?=$id_a?>&tim=<?=$kd_tim?> <?=$nm_tim?>&bulan=<?=$kd_bulan?> <?=$nm_bulan?>&id=<?=$id?>" type="button" class="btn btn-block btn-info btn-xs" ><i class="nav-icon fas fa-print"></i></a>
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

        //membuat parameter dan memanggil value dari id select
        var tim= document.getElementById("tim").value;
        
        
        //menampilkan hasil pada class hasil
        window.location.href = "somala_main.php?tim=" + encodeURIComponent(tim)+ "&bulan=" + encodeURIComponent(bulan) ;
        
        document.close();
  }
  function setTim(value){
        //membuat parameter dan memanggil value dari id select
        var bulan= document.getElementById("bulan").value;

        //membuat parameter dan memanggil value dari id select
        var tim= document.getElementById("tim").value;
        
        
        //menampilkan hasil pada class hasil
        window.location.href = "somala_main.php?tim=" + encodeURIComponent(tim)+ "&bulan=" + encodeURIComponent(bulan) ;
        
        document.close();
  }
</script>