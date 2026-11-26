<?php
include "koneksi.php";

$id    = $_GET['id'];
$bulan = $_GET['bulan'];
$tahun = $_GET['tahun'];



?>

<table border="1" width="100%" cellpadding="6" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama Tim</th>
        <th>Kegiatan</th>
        <th>Satuan</th>
        <th>Honor Sat</th>
        <th>Vol</th>
        <th>Jml Honor</th>
    </tr>

    <?php 
    $no = 1;
    $total = 0;
    $sql = $connect->query("SELECT * FROM petugas WHERE id = '".$id."' AND kd_bulan = '".$bulan."' AND tahun = '".$tahun."'");
    while ($row = $sql->fetch_assoc()) {
        $total += $row['jml_hr'];
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['nm_tim'] ?></td>
        <td><?= $row['ur_giat'] ?></td>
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
