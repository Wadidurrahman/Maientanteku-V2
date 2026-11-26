
<?php
include "koneksi.php";

$cari = isset($_GET['cari']) ? $connect->real_escape_string($_GET['cari']) : '';

$query = $connect->query("SELECT * FROM organik WHERE nama LIKE '%$cari%'");

while ($row = $query->fetch_assoc()) { ?>
    <tr>
            <td><?=$row['nip_lama']?></td>
            <td><?=$row['nama']?></td>
            <td><a href="#" class="btn btn-warning btn-xs" onclick="post_value('<?=$row['nip_lama']?>','<?=addslashes($row['nama'])?>','000','BPS Kabupaten');">Pilih</a></td>
          </tr>
<?php }
?>