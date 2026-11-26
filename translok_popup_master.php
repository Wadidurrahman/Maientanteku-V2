<?php 
include "koneksi.php";
$tahun = date('Y');
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Translok</title>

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
    opener.document.getElementById('id_translok').value = a;
    opener.document.getElementById('translok').value = b;
    opener.document.getElementById('kd_translok').value = c;
    self.close();
    }
</script>
</head>

<body>

<h3>Daftar Kegiatan Perjadin Dalam Kota Tahun <?=$tahun?></h3>
<div class="col-10">
    <div class="card">
        <div class="card-body">
            <input type="text" id="cari" placeholder="Cari Uraian ..." class="form-control">

            <table border="1" id="tabelData" cellspacing="0">
                <thead>
                    <tr>
                        <th width="50px" align="center">Kode</th>
                        <th width="800px" align="center">Uraian Perjadin Dalam Kota</th>
                        <th width="50px" align="center">Sat</th>
                        <th width="50px" align="center">Vol</th>
                        <th width="50px" align="center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    $query = $connect->query("SELECT * FROM translok_master WHERE thn='".$tahun."'");
                    while ($row = $query->fetch_assoc()) { ?>
                         <tr>
                                <td align="center"><?=$row['id_translok']?></td>
                                <td>&nbsp;<?=$row['translok']?></td>
                                <td>&nbsp;<?=$row['sat']?></td>
                                <td>&nbsp;<?=$row['sisa_v']?></td>
                                <td align="center"><button href="#" class="btn btn-warning btn-xs" onclick="post_value('<?=$row['id_translok']?>','<?=$row['translok']?>','<?=$row['kd_translok']?>');">Pilih</button></td>
                              </tr>
                    <?php }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    $('#cari').on('keyup', function(){
        var keyword = $(this).val();
        $.ajax({
            url: 'translok_get_data_master.php',
            type: 'GET',
            data: { cari: keyword},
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