  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <strong>Copyright &copy; 2025 <a href="https://sumenepkab.bps.go.id/">BPS Sumenep</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 1.0.2025
    </div>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="https://bps3529.net/plgin/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="https://bps3529.net/plgin/plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button);
</script>
<!-- Bootstrap 4 -->
<script src="https://bps3529.net/plgin/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="https://bps3529.net/plgin/plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="https://bps3529.net/plgin/plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="https://bps3529.net/plgin/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="https://bps3529.net/plgin/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="https://bps3529.net/plgin/plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="https://bps3529.net/plgin/plugins/moment/moment.min.js"></script>
<script src="https://bps3529.net/plgin/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="https://bps3529.net/plgin/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="https://bps3529.net/plgin/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="https://bps3529.net/plgin/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="https://bps3529.net/plgin/dist/js/adminlte.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="https://bps3529.net/plgin/dist/js/demo.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="https://bps3529.net/plgin/dist/js/pages/dashboard.js"></script>



<!-- DataTables  & Plugins -->
<script src="https://bps3529.net/plgin/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="https://bps3529.net/plgin/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="https://bps3529.net/plgin/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="https://bps3529.net/plgin/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="https://bps3529.net/plgin/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="https://bps3529.net/plgin/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="https://bps3529.net/plgin/plugins/jszip/jszip.min.js"></script>
<script src="https://bps3529.net/plgin/plugins/pdfmake/pdfmake.min.js"></script>
<script src="https://bps3529.net/plgin/plugins/pdfmake/vfs_fonts.js"></script>
<script src="https://bps3529.net/plgin/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="https://bps3529.net/plgin/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="https://bps3529.net/plginn/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>


<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,;
    });
  });
</script>
</body>
</html>
