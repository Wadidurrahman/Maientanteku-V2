<?php
include "koneksi.php";

$tim    = $_GET['tim'];
$kd_giat = $_GET['giat'];
$bulan = $_GET['bulan'];
$tahun = $_GET['tahun'];



?>
<style>
thead th {
    position: sticky;
    top: 0;
    background: #f2f2f2;
}
</style>
<table border="1" width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;">
    <thead>
        <th>No</th>
        <th>ID-SOBAT</th>
        <th>Nama Petugas</th>
        <th>Satuan</th>
        <th>Honor Sat</th>
        <th>Vol</th>
        <th>Jml Honor</th>
    </thead>

    <?php 
    $no = 1;
    $total = 0;
    $sql = $connect->query("SELECT * FROM petugas WHERE kd_tim = '".$tim."' AND kd_giat = '".$kd_giat."' AND kd_bulan = '".$bulan."' AND tahun = '".$tahun."'");
    while ($row = $sql->fetch_assoc()) {
        $total += $row['jml_hr'];
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['satuan'] ?></td>
        <td align="right"><?= number_format($row['hr_satuan'],0,',','.') ?></td>
        <td align="right"><?= $row['vol'] ?></td>
        <td align="right"><?= number_format($row['jml_hr'],0,',','.') ?></td>
    </tr>
    <?php } ?>

    <tr>
        <td colspan="6" align="right"><strong>Total</strong></td>
        <td align="right"><strong><?= number_format($total,0,',','.') ?></strong></td>
    </tr>
</table>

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