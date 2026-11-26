<?php 
include "koneksi.php"; 
$namatim = substr($_GET['tim'], 3);
$kd_tim= substr($_GET['tim'], 0,2);
$tahun= $_GET['tahun'];
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Wilkerstat</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- data table -->
  <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <title>Popup Data</title>
    <script src="jquery-3.2.1.min.js"></script>
    <script src="jquery-3.6.0.min.js"></script>
    
    <script langauge="javascript">
    function post_value(a,b,c,d,e){
    opener.document.getElementById('kd_giat').value = a;
    opener.document.getElementById('ur_giat').value = b;
    opener.document.getElementById('sat').value = c;
    opener.document.getElementById('hr_sat').value = d;
    opener.document.getElementById('hrsat').value = e;
    self.close();
    }
</script>
</head>

<body>

<h3>Daftar Kegiatan pada Tim <?=$namatim?></h3>
<input type="hidden" id="tim" value="<?=$kd_tim?>">
<input type="text" id="cari" placeholder="Cari Uraian Kegiatan...">

<table border="1" id="tabelData" cellspacing="0">
    <thead>
        <tr><th width="50px" align="center">Kode</th><th width="800px" align="center">Uraian Kegiatan</th><th width="50px" align="center">Aksi</th></tr>
    </thead>
    <tbody>
        <?php
        
        $query = $connect->query("SELECT * FROM kegiatan WHERE tahun='".$tahun."'AND kd_tim='".$kd_tim."'");
        while ($row = $query->fetch_assoc()) { ?>
             <tr>
                    <td align="center"><?=$row['kd_giat']?></td>
                    <td>&nbsp;<?=$row['ur_giat']?></td>
                    <td align="center"><button href="#" class="btn btn-warning btn-xs" onclick="post_value('<?=$row['kd_giat']?>','<?=$row['ur_giat']?>','<?=$row['sat']?>','<?=number_format($row['hr_sat'],'0',',',' ')?>','<?=$row['hr_sat']?>');">Pilih</button></td>
                  </tr>
        <?php }
        ?>
    </tbody>
</table>


<script>
$(document).ready(function(){
    $('#cari').on('keyup', function(){
        var keyword = $(this).val();
        var keyworda = document.getElementById('tim').value;
        $.ajax({
            url: 'get_data_giat.php',
            type: 'GET',
            data: { cari: keyword, tim: keyworda},
            success: function(data){
                $('#tabelData tbody').html(data);
            }
        });
    });
});
</script>


<script type="text/javascript">
function mousedwn(e){try{if(event.button==2||event.button==3)return false}catch(e){if(e.which==3)return false}}document.oncontextmenu=function(){return false};document.ondragstart=function(){return false};document.onmousedown=mousedwn
</script>

<script type="text/javascript">
document.onkeydown = function(e) {
        if (e.ctrlKey && 
            (e.keyCode === 67 || 
             e.keyCode === 86 || 
             e.keyCode === 85 || 
             e.keyCode === 117)) {
            
            return false;
        } else {
            return true;
        }
};
</script>
</body>
</html>