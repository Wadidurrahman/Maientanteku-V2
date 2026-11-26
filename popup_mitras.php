<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Popup Mitra</title>
    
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
    <script src="jquery-3.2.1.min.js"></script>
    <script src="jquery-3.6.0.min.js"></script>
     <script langauge="javascript">
    function post_value(a,b,c,d){
    opener.document.getElementById('id').value = a;
    opener.document.getElementById('nama').value = b;
    opener.document.getElementById('kd_kec').value = c;
    opener.document.getElementById('nm_kec').value = d;
    self.close();
    }
</script>
</head>

<body>
<center>
<h3>Daftar Mitra Statistik</h3>
<input type="text" id="cari" placeholder="Cari nama...">

<table border="1" id="tabelData" cellspacing="0">
    <tbody>
        <tr><td align="center" width="160px"><strong>ID</strong></td><td align="center" width="300px"><strong>Nama</strong></td><td align="center" width="50px"><strong>Aksi</strong></td></tr>
    
    
        <?php
        $query = $connect->query("SELECT * FROM mitra2025");
        while ($row = $query->fetch_assoc()) { 
            $q_kec = $connect->query("SELECT * FROM kec WHERE kdkec='".$row['kec']."'");
            $r_kec = $q_kec->fetch_assoc();
            
        ?>     <tr>
                    <td align="center"><?=$row['id_sobat']?></td>
                    <td>&nbsp;<?=$row['nama']?></td>
                    <td align="center"><a href="#" class="btn btn-warning btn-xs" onclick="post_value('<?=$row['id_sobat']?>','<?=addslashes($row['nama'])?>','<?=$row['kec']?>','<?=$r_kec['nmkec']?>');">Pilih</a></td>
                  </tr>
        <?php }
        ?>
    </tbody>
</table>

</center>
<script>
$(document).ready(function(){
    $('#cari').on('keyup', function(){
        var keyword = $(this).val();
        $.ajax({
            url: 'get_data_mitra.php',
            type: 'GET',
            data: { cari: keyword },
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