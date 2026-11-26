 <?php
include "navar.php";
$nav1 = "nav-link active";

include "header.php";
include "koneksi.php";

if(isset($_SESSION['username'])){
  $nama = $_SESSION['nama'];
  $nip = $_SESSION['nip'];
  $jab = $_SESSION['jab'];
  $level = $_SESSION['level'];
  
  if($level==1){
      $nm_level = "Admin";
  }elseif($level==9){
      $nm_level = "Ketua Tim";
  }else{
      $nm_level = "User";
  }
  
} else { ?>
  <script>window.location='login.php';</script>
  <?php
}

?>

    
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
              <h1><span style="color: blue;">MIETANTEKU</span> (<span style="color: blue;">M</span>anajemen <span style="color: blue;">I</span>nformasi dan <span style="color: blue;">E</span>valuasi Kegia<span style="color: blue;">tan</span> <span style="color: blue;">Tek</span>nis dan <span style="color: blue;">U</span>mum)</h1><br>
              Dashboard Manajemen Informasi dan Evaluasi Kegiatan Teknis dan Umum BPS Kabupaten Sumenep merupakan alat bantu untuk mengatur, memperoleh informasi, dan juga bahan evaluasi
              terhadap pelaksanaan kegiatan baik Teknis maupun umum. 
              <br>
              <h1>Selamat Datang......</h1>
            <table>
                <tr>
                    <td width="120">Nama</td>
                    <td width="20">:</td>
                    <td><strong><?=$nama?></strong></td>
                </tr>
                <tr>
                    <td>NIP_lama</td>
                    <td>:</td>
                    <td><strong><?=$nip?></strong></td>
                </tr>
                <tr>
                    <td>Level User</td>
                    <td>:</td>
                    <td><strong><?=$nm_level?></strong></td>
                </tr>
                
            </table>
          </div><!-- /.col -->
          
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>

          
  
  <!-- /.content-wrapper -->
 

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->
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

<script>
  $(function(){
    $('#example2').DataTable({
      "responsive": true, 
      "lengthChange": true, 
      "autoWidth": false,
      "paging": true,
      "searching": true,
      "ordering": true,
      "info": true,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example2_wrapper .col-md-6:eq(0)');
    
  });
</script>

<script>
function openTab(evt, tabName) {
    var i, tabcontent, tablinks;

    // Sembunyikan semua tab
    tabcontent = document.getElementsByClassName("tabcontent");
    for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
    }

    // Hapus kelas "active" dari semua tombol tab
    tablinks = document.getElementsByClassName("tablinks");
    for (i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" active", "");
    }

    // Tampilkan tab yang diklik, dan tambahkan "active" pada tombol
    document.getElementById(tabName).style.display = "block";
    evt.currentTarget.className += " active";
}

// Secara default, buka tab pertama
document.addEventListener("DOMContentLoaded", function() {
    document.querySelector(".tablinks").click();
});
</script>
</body>
</html>

