
<?php
include "koneksi.php";
$tahun = date('Y');
$cari = isset($_GET['cari']) ? $connect->real_escape_string($_GET['cari']) : '';

$query = $connect->query("SELECT * FROM translok_master WHERE thn = '".$tahun."' AND translok LIKE '%$cari%'");


while ($row = $query->fetch_assoc()) { ?>
    <tr>
        <td><?=$row['id_translok']?></td>
        <td><?=$row['translok']?></td>
        <td>&nbsp;<?=$row['sat']?></td>
        <td>&nbsp;<?=$row['sisa_v']?></td>
        <td align="center"><button href="#" class="btn btn-warning btn-xs" onclick="post_value('<?=$row['id_translok']?>','<?=$row['translok']?>','<?=$row['kd_translok']?>');">Pilih</button></td>
      </tr>
<?php }
?>