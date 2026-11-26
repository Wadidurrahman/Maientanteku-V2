<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Popup Pegawai</title>
    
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
<h3>Daftar Data</h3>
<input type="text" id="cari" placeholder="Cari nama...">

<table border="1" id="tabelData" cellspacing="0">
    <thead>
        <tr><th>ID</th><th>Nama</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php
        $query = $connect->query("SELECT * FROM organik");
        while ($row = $query->fetch_assoc()) { ?>
             <tr>
                    <td><?=$row['nip_lama']?></td>
                    <td><?=$row['nama']?></td>
                    <td><a href="#" class="btn btn-warning btn-xs" onclick="post_value('<?=$row['nip_lama']?>','<?=addslashes($row['nama'])?>','000','BPS Kabupaten');">Pilih</a></td>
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
            url: 'get_data_pegawai.php',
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