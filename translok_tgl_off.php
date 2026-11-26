<?php
include "navar.php";
$nav2 = "nav-link active";
$nav21 = "nav-link  active";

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
    $stmt = $db->prepare("
        SELECT * FROM translok_tgl_off
        WHERE tahun = ? AND bulan = ? 
        ORDER BY tgl
    ");
    $stmt->execute([$tahun, $kd_bulan]);
    $plans = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
    $stmt = $db->prepare("
        SELECT * FROM translok_tgl_off
        WHERE tahun = ? AND bulan = ? 
        ORDER BY tgl
    ");
    $stmt->execute([$tahun, $kd_bulan]);
    $plans = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
if (isset($_POST['simpan'])) {
    $tgl = $_POST['tanggal'];
    $ket = $_POST['ket'];
    
    
    $q_sum= mysqli_query($connect, "SELECT * FROM translok_tgl_off WHERE tgl = '".$tgl."'");
    $cek = mysqli_num_rows($q_sum);
    
    if ($cek>0) {
        ?>
        <script>alert('GAGAL SIMPAN Karena tanggal tersebut sudah diinput')</script>
        <script>window.location='translok_tgl_off.php?bulan=<?=$kd_bulan?> <?=$nm_bulan?>';</script>
        <?php
    } else {
            $stmt = $db->prepare("INSERT INTO translok_tgl_off (tgl, ket, tahun, bulan) VALUES (?, ?, ?, ?)");
            $stmt->execute([$tgl, $ket, $tahun, $kd_bulan]);
            ?>
            <script>window.location='translok_tgl_off.php?bulan=<?=$kd_bulan?> <?=$nm_bulan?>';</script>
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
        

        <div class="row">
          
          <div class="col-md-12">
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Daftar Tanggal yang tidak bisa digunakan pada Bulan : <?=$nm_bulan?> <?=$tahun?></h3>
              </div>
              <div class="card-body">
              <form class="form-horizontal" method="post" >
                <div class="row">  
                  <div class="col-md-4">
                      <table>
                         <tr>
                             <td width="100px"><strong>Bulan</strong></td>
                             <td>
                                <select class="form-control" name="bulan"  id="bulan" required onchange='setBulan()' placeholder="Pilih buan">
                                    <option value="<?=$kd_bulan?> <?=$nm_bulan?>"><?=$kd_bulan?> <?=$nm_bulan?></option>
                                    <?php foreach ($bl as $bln): ?>
                                        <option value="<?=$bln['kd_bulan']?> <?=$bln['nm_bulan']?>"><?=$bln['kd_bulan']?> <?= htmlspecialchars($bln['nm_bulan']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                             </td>
                        </tr>
                        <tr>
                            <td colspan="2"><strong>Penjelasan :</strong></td>
                        </tr>
                        <tr>
                            <td colspan="2">Tanggal yang di input adalah Tanggal yang secara umum tidak dapat digunakan melakukan Perjadin Dalam Kota oleh Seluruh Pegawai</td>
                        </tr>
                      </table>
                  </div>
                   <div class="col-md-8">
                <div class="form-group">
                    <table>
                        <tr>
                            <td width="100px"><strong>Tanggal</strong></td>
                            <td><input type="date" class="form-control float-right" id="tanggala" name="tanggal"></td>
                    </tr>
                    </table>
                </div>
                <div class="form-group">
                  <label>Keterangan</label>
                  <div class="input-group">
                    <input type="text" class="form-control float-right" id="ket" name="ket">
                  </div>
                  <!-- /.input group -->
                </div>
                <div class="form-group">
                  <input type="submit" class="btn btn-primary float-right" value="SIMPAN" name="simpan" id="simpan">
                </div>
                
              </div>
                </div>
              </form>
              
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>AKSI</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php $i=1; if (count($plans) === 0): ?>
                        <tr><td colspan="6">Tidak ada data.</td></tr>
                    <?php else: ?>
                        <?php foreach ($plans as $plan): ?>
                            <tr>
                                <td><?=$i++?></td>
                                <td><?= $plan['tgl'] ?></td>
                                <td><?= htmlspecialchars($plan['ket']) ?></td>
                                <td><a class="btn btn-danger btn-sm" href="translok_tgl_off_del.php?tgl=<?= $plan['tgl'] ?>"><i class="nav-icon fas fa-trash"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                  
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

<script>
  $(function () {
    //Initialize Select2 Elements
    $('.select2').select2()

    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })

    //Datemask dd/mm/yyyy
    $('#datemask').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' })
    //Datemask2 mm/dd/yyyy
    $('#datemask2').inputmask('mm/dd/yyyy', { 'placeholder': 'mm/dd/yyyy' })
    //Money Euro
    $('[data-mask]').inputmask()

    //Date picker
    $('#reservationdate').datetimepicker({
        format: 'MM MMMM'
    });

    //Date and time picker
    $('#reservationdatetime').datetimepicker({ icons: { time: 'far fa-clock' } });

    //Date range picker
    $('#reservation').daterangepicker({
        locale: {
        format: 'DD/MM/YYYY'
    }
    })
    //Date range picker with time picker
    $('#reservationtime').daterangepicker({
      timePicker: true,
      timePickerIncrement: 30,
      locale: {
        format: 'DD/MM/YYYY hh:mm A'
      }
    })
    //Date range as a button
    $('#daterange-btn').daterangepicker(
      {
        ranges   : {
          'Today'       : [moment(), moment()],
          'Yesterday'   : [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days' : [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month'  : [moment().startOf('month'), moment().endOf('month')],
          'Last Month'  : [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        startDate: moment().subtract(29, 'days'),
        endDate  : moment()
      },
      function (start, end) {
        $('#reportrange span').html(start.format('D MMMM YYYY') + ' - ' + end.format('D MMMM YYYY'))
      }
    )

    //Timepicker
    $('#timepicker').datetimepicker({
      format: 'LT'
    })

    //Bootstrap Duallistbox
    $('.duallistbox').bootstrapDualListbox()

    //Colorpicker
    $('.my-colorpicker1').colorpicker()
    //color picker with addon
    $('.my-colorpicker2').colorpicker()

    $('.my-colorpicker2').on('colorpickerChange', function(event) {
      $('.my-colorpicker2 .fa-square').css('color', event.color.toString());
    })

    $("input[data-bootstrap-switch]").each(function(){
      $(this).bootstrapSwitch('state', $(this).prop('checked'));
    })

  })
  // BS-Stepper Init
  document.addEventListener('DOMContentLoaded', function () {
    window.stepper = new Stepper(document.querySelector('.bs-stepper'))
  })

  // DropzoneJS Demo Code Start
  Dropzone.autoDiscover = false

  // Get the template HTML and remove it from the doumenthe template HTML and remove it from the doument
  var previewNode = document.querySelector("#template")
  previewNode.id = ""
  var previewTemplate = previewNode.parentNode.innerHTML
  previewNode.parentNode.removeChild(previewNode)

  var myDropzone = new Dropzone(document.body, { // Make the whole body a dropzone
    url: "/target-url", // Set the url
    thumbnailWidth: 80,
    thumbnailHeight: 80,
    parallelUploads: 20,
    previewTemplate: previewTemplate,
    autoQueue: false, // Make sure the files aren't queued until manually added
    previewsContainer: "#previews", // Define the container to display the previews
    clickable: ".fileinput-button" // Define the element that should be used as click trigger to select files.
  })

  myDropzone.on("addedfile", function(file) {
    // Hookup the start button
    file.previewElement.querySelector(".start").onclick = function() { myDropzone.enqueueFile(file) }
  })

  // Update the total progress bar
  myDropzone.on("totaluploadprogress", function(progress) {
    document.querySelector("#total-progress .progress-bar").style.width = progress + "%"
  })

  myDropzone.on("sending", function(file) {
    // Show the total progress bar when upload starts
    document.querySelector("#total-progress").style.opacity = "1"
    // And disable the start button
    file.previewElement.querySelector(".start").setAttribute("disabled", "disabled")
  })

  // Hide the total progress bar when nothing's uploading anymore
  myDropzone.on("queuecomplete", function(progress) {
    document.querySelector("#total-progress").style.opacity = "0"
  })

  // Setup the buttons for all transfers
  // The "add files" button doesn't need to be setup because the config
  // `clickable` has already been specified.
  document.querySelector("#actions .start").onclick = function() {
    myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED))
  }
  document.querySelector("#actions .cancel").onclick = function() {
    myDropzone.removeAllFiles(true)
  }
  // DropzoneJS Demo Code End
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
<script src="jquery-3.6.0.min.js"></script>
<script>
  function setBulan() {   
  const bln = document.getElementById("bulan").value;
  window.location.href = "translok_tgl_off.php?bulan=" + encodeURIComponent(bln) ;
}  
  
  const bulan = "<?php echo $kd_bulan;?>";
  console.log(bulan);
  const tanggalInputa = document.getElementById("tanggala");
  
  
  if (bulan) {
    const tahun = new Date().getFullYear(); // Bisa juga diganti dari select tahun
    tanggalInputa.value = `${tahun}-${bulan}-01`; // Set default ke tanggal 1
    tanggalInputa.min = `${tahun}-${bulan}-01`;
    tanggalInputa.max = `${tahun}-${bulan}-31`; // Dapatkan hari terakhir bulan
    
    
  } else {
    tanggalInputa.value = '';
    tanggalInputa.removeAttribute("min");
    tanggalInputa.removeAttribute("max");
    
}

</script>