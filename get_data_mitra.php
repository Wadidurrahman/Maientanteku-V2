<tr><td align="center" width="160px"><strong>ID</strong></td><td align="center" width="300px"><strong>Nama</strong></td><td align="center" width="50px"><strong>Aksi</strong></td></tr>
<?php
include "koneksi.php";

$cari = isset($_GET['cari']) ? $connect->real_escape_string($_GET['cari']) : '';

$query = $connect->query("SELECT * FROM mitra2025 WHERE nama LIKE '%$cari%'");

while ($row = $query->fetch_assoc()) { 
    $q_kec = $connect->query("SELECT * FROM kec WHERE kdkec='".$row['kec']."'");
    $r_kec = $q_kec->fetch_assoc();
    ?>

        <tr>
            <td align="center"><?=$row['id_sobat']?></td>
            <td>&nbsp;<?=$row['nama']?></td>
            <td align="center"><a href="#" class="btn btn-warning btn-xs" onclick="post_value('<?=$row['id_sobat']?>','<?=addslashes($row['nama'])?>','<?=$row['kec']?>','<?=$r_kec['nmkec']?>');">Pilih</a></td>
          </tr>
<?php }
?>