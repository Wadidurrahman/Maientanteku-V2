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
$pegawai = $db->query("SELECT * FROM organik")->fetchAll(PDO::FETCH_ASSOC);
$translok = $db->query("SELECT * FROM translok_master")->fetchAll(PDO::FETCH_ASSOC);

    $bulan = $_POST['bulan'];
    $kd_bulan = substr($bulan,0,2);
    $nm_bulan = substr($bulan, 3);
    

if (isset($_POST['simpan'])) {
    $nip_lama = $_POST['nip_lama'];
    $id_translok = $_POST['id_translok'];
    $bulan = $_POST['bulan'];
    $kd_bulan = substr($_POST['bulan'],0,2);
    $nm_bulan = substr($_POST['bulan'], 3);
    $jadwala = $_POST['jadwala'];
    $jadwalb = $_POST['jadwalb'];
    $vol = $_POST['vol'];
    $id = $id_translok.$kd_bulan.$nip_lama;
    
    $q_sum= mysqli_query($connect, "SELECT SUM(vol) AS volume FROM translok_alokasi WHERE nip_lama = '".$nip_lama."' AND bulan = '".$kd_bulan."'");
    $dt_sum = mysqli_fetch_array($q_sum);
    $volume = $dt_sum['volume']+$vol;
    
    $q_vol_m= mysqli_query($connect, "SELECT * FROM translok_master WHERE id_translok = '".$id_translok."'");
    $dt_vol_m = mysqli_fetch_array($q_vol_m);
    $vol_m = $dt_vol_m['sisa_v']-$vol;
    
    // Check if employee already has a plan on this date
    $stmt = $db->prepare("SELECT COUNT(*) FROM translok_alokasi WHERE nip_lama = ? AND id_translok = ? AND bulan = ?");
    $stmt->execute([$nip_lama, $id_translok, $bulan]);
    $exists = $stmt->fetchColumn();
    if ($exists) {
        ?>
        <script>alert('GAGAL SIMPAN Karena Pada Kegiatan ini sudah teralokasi kepada petugas dan Bulan yang sama')</script>
        <script>
            window.location='translok_alokasi_input.php?bulan=<?=$kd_bulan?> <?=$nm_bulan?>';
        </script>
        <?php
    } else {
        if($volume > 16){
            ?>
            <script>alert('GAGAL SIMPAN Volume O-K Pada Bulan ini lebih dari 16')</script>
            <script>window.location='translok_alokasi.php?bulan=<?=$kd_bulan?> <?=$nm_bulan?>';</script>
            <?php
        }else{
            if($dt_vol_m['sisa_v']<$vol){
               ?>
                <script>alert('GAGAL SIMPAN Sisa O-K tidak mencukupi')</script>
                <script>window.location='translok_alokasi.php?bulan=<?=$kd_bulan?> <?=$nm_bulan?>';</script>
                <?php 
            }else{
                $stmt = $db->prepare("INSERT INTO translok_alokasi (id, tahun, bulan, id_translok, jadwal_a, jadwal_b, nip_lama, vol,user) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$id, $tahun, $kd_bulan, $id_translok, $jadwala, $jadwalb, $nip_lama,$vol, $user]);
                $q_updt_m= mysqli_query($connect, "UPDATE translok_master SET  sisa_v = '".$vol_m."' WHERE id_translok = '".$id_translok."'");
            ?>
            <script>alert('Alokasi berhasil disimpan')</script>
            <script>window.location='translok_alokasi.php?bulan=<?=$kd_bulan?> <?=$nm_bulan?>';</script>
        <?php }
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
                    <select class="form-control" name="bulan"  id="bulan" required onchange='setBulan()'>
                        <option value="<?=$kd_bulan?> <?=$nm_bulan?>"><?=$kd_bulan?> <?=$nm_bulan?></option>
                    </select>
                </div>
                <div class="form-group">
                  <label>Kegiatan Translok Dalam Kota:</label><br>
                        <div class="input-group input-group-sm">
                            <span class="input-group-append"><button type="button"
                            class="btn btn-primary"
                            name="dtgiat"
                            id="dtgiat"
                            title="DATA KEGIATAN"
                            onclick="bukaPopupMaster();">
                            <strong>CARI</strong>
                            </button>
                            </span>
                            <input width="100px" type="hidden" class="form-control" id="id_translok" name="id_translok"  required readonly>
                            <input width="100px" type="text" class="form-control" id="kd_translok" name="kd_translok"  required readonly>
                            <input class="col-sm-10" type="text" rows="2" class="form-control" id="translok" name="translok"  required readonly>
                        </div> 
                </div>
                <div class="form-group">
                  <label>Jadwal (Range tanggal)</label>
                  <div class="input-group">
                    
                      <input type="date" class="form-control float-right" id="tanggala" name="jadwala">&nbsp; s.d &nbsp;
                    <input type="date" class="form-control float-right" id="tanggalb" name="jadwalb">
                  </div>
                  <!-- /.input group -->
                </div>
              </div>
              <!-- /.col -->
              <div class="col-md-6">
                <div class="form-group">
                  <label>Pegawai:</label><br>
                    <select class="form-control select2" name="nip_lama" required>
                        <option value=""></option>
                        <?php foreach ($pegawai as $peg): ?>
                            <option value="<?= $peg['nip_lama'] ?>"><?= htmlspecialchars($peg['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Volume O-K:</label>
                  <input type="text" class="form-control" placeholder="0" name="vol">
                </div>
                <div class="form-group">
                    <label style="color:red">Sebelum SIMPAN pastikan semua isian sudah diisi</label><br>
                  <a href="translok_alokasi.php?bulan=<?=$bulan?>" type="button" class="btn btn-primary float-left" >BATAL</a>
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
  const bln = "<?php echo $bulan;?>"; 
  console.log(bln);
  const bulan = bln.substring(0, 2);
  
  const tanggalInputa = document.getElementById("tanggala");
  const tanggalInputb = document.getElementById("tanggalb");
  
  if (bulan) {
    const tahun = new Date().getFullYear(); // Bisa juga diganti dari select tahun
    tanggalInputa.value = `${tahun}-${bulan}-01`; // Set default ke tanggal 1
    tanggalInputa.min = `${tahun}-${bulan}-01`;
    tanggalInputa.max = `${tahun}-${bulan}-31`; // Dapatkan hari terakhir bulan
    
    tanggalInputb.value = `${tahun}-${bulan}-01`; // Set default ke tanggal 1
    tanggalInputb.min = `${tahun}-${bulan}-01`;
    tanggalInputb.max = `${tahun}-${bulan}-31`; // Dapatkan hari terakhir bulan
    
  } else {
    tanggalInputa.value = '';
    tanggalInputa.removeAttribute("min");
    tanggalInputa.removeAttribute("max");
    
    tanggalInputb.value = '';
    tanggalInputb.removeAttribute("min");
    tanggalInputb.removeAttribute("max");
  }
  
function bukaPopupMaster() {
  var url = "translok_popup_master.php";
  window.open(url, "Ratting", "width=1200px,height=600px,left=150px,top=150px,toolbar=0,status=0");
  }
</script>