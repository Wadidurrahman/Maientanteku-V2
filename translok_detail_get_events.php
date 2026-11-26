<?php
include 'koneksi.php';
$id = $_GET['id'];
$nip_lama = $_SESSION['nip'];
$sql = "SELECT 
        td.id AS detail_id, 
        td.nip_lama AS nip_lama, 
        td.jadwal_a AS jadwal_a,
        td.jadwal_b AS jadwal_b,
        td.tgl AS tanggal,
        to.nama AS nama, 
        ta.id_translok AS id_translok
        ta.translok AS translok
        ta.vol AS vol,
        
        FROM translok_detail td
        JOIN organik to ON td.nip_lama = to.nip_lama
        JOIN translok_alokasi ta ON td.id_alokasi = ta.id_alokasi
        WHERE nip_l = '".$nip_lama."'";

$rs = $connect->query($sql);
$events=[];
while($r=$rs->fetch_assoc()){
  $events[]= [
    'title'=>$r['translok'],
    'start'=>$r['tanggal'],
    'backgroundColor'=>'#378006',
    'borderColor'=>'#378006',
    'extendedProps'=>[
      'detail_id'=>$r['detail_id'],
      'kegiatan_id'=>$r['id_translok']
    ]
  ];
}
header('Content-Type:application/json');
echo json_encode($events);
?>
