<?php
require 'vendor/autoload.php'; // Composer autoload untuk PHPWord

use PhpOffice\PhpWord\TemplateProcessor;


include 'koneksi.php';


// Ambil data dari database
   $hari = $_POST['hari'];
   $tahun = $_POST['tahun'];
   $tgl = date('d-m-Y', strtotime($_POST['tgl_bast']));
   $tgl_bast_a = $_POST['tgl_bast'];
   $ur_tgl = $_POST['tanggalindo'];
   $nm_bulan = $_POST['nm_bulan'];
   $ur_bulan = $_POST['ur_bulan'];
   $ur_tahun = $_POST['ur_tahun'];
   $nip_katim = $_POST['nip_katim'];
   $nm_katim = $_POST['nm_katim'];
   $nama = $_POST['nama'];
   $ur_giat = $_POST['ur_giat'];
   $sat = $_POST['sat'];
   $vol = $_POST['vol'];
   
   $no_spt = $_POST['no_spt'];
   $tgl_spt = date('d-m-Y', strtotime($_POST['tgl_spt']));
   $tgl_spt_a = $_POST['tgl_spt'];
   $no_bast = $_POST['no_bast'];
   $no_bast_a = $_POST['no_bast_a'];
   $flag_bast = $_POST['flag_bast'];
   $id_a = $_POST['ida'];
   
   $result = mysqli_query($connect, "UPDATE petugas SET no_spt='".$no_spt."',tgl_spt='".$tgl_spt_a."', no_bast='".$no_bast."', tgl_bast='".$tgl_bast_a."', flag_bast='1'  WHERE id_a='".$id_a."'");
   if($flag_bast == 0){
       $q_simpan = mysqli_query($connect, "INSERT INTO bast (tahun, no_bast_a) VALUES ('".$tahun."', '".$no_bast_a."')");
   }
   $nm_tim = $_POST['nm_tim'];
   $nip_ppk = substr($_POST['ppk'],0,18);
   $nm_ppk = substr($_POST['ppk'],19);

    // Buka template Word
    $template = new TemplateProcessor('template_bast.docx');

    // Set data ke template
    $template->setValue('hari', $hari);
    $template->setValue('ur_tgl', $ur_tgl);
    $template->setValue('ur_bulan', $ur_bulan);
    $template->setValue('nm_bulan', $nm_bulan);
    $template->setValue('ur_tahun', $ur_tahun);
    $template->setValue('tgl', $tgl);
    $template->setValue('no_bast', $no_bast);
    $template->setValue('tgl_spt', $tgl_spt);
    $template->setValue('no_spt', $no_spt);
    $template->setValue('nm_katim', $nm_katim);
    $template->setValue('nm_tim', $nm_tim);
    $template->setValue('nama', $nama);
    $template->setValue('ur_giat', $ur_giat);
    $template->setValue('sat', $sat);
    $template->setValue('vol', $vol);
    $template->setValue('nm_ppk', $nm_ppk);
    $template->setValue('nip_ppk', $nip_ppk);

    
    
    // Simpan hasil file
    $filename = 'BAST_' . $nama . '.docx';
    $template->saveAs($filename);

    // Download file ke user
    header("Content-Description: File Transfer");
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    readfile($filename);

    // Hapus file setelah download (opsional)
    unlink($filename);
?>