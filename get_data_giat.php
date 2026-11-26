
<?php
include "koneksi.php";
$kd_tim = isset($_GET['tim'])? $connect->real_escape_string($_GET['tim']) : '';
$cari = isset($_GET['cari']) ? $connect->real_escape_string($_GET['cari']) : '';

$query = $connect->query("SELECT * FROM kegiatan WHERE kd_tim='".$kd_tim."' AND ur_giat LIKE '%$cari%'");


while ($row = $query->fetch_assoc()) { ?>
    <tr>
            <td><?=$row['kd_giat']?></td>
            <td><?=$row['ur_giat']?></td>
            <td align="center"><button href="#" class="btn btn-warning btn-xs" onclick="post_value('<?=$row['kd_giat']?>','<?=$row['ur_giat']?>','<?=$row['sat']?>','<?=number_format($row['hr_sat'],'0',',',' ')?>','<?=$row['hr_sat']?>');">Pilih</button></td>
          </tr>
<?php }
?>