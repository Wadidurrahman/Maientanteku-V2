<?php
session_start();
$level = $_SESSION['level'];
$user = $_SESSION['username'];
$nama = $_SESSION['nama'];
$tahun = $_SESSION['tahun'];
if($level==1){
      $nm_level = "Admin";
  }else{
      $nm_level = "User";
  }
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mietanteku</title>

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
 
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <!-- iCheck for checkboxes and radio inputs -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Bootstrap Color Picker -->
  <link rel="stylesheet" href="plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <!-- Bootstrap4 Duallistbox -->
  <link rel="stylesheet" href="plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css">
  <!-- BS Stepper -->
  <link rel="stylesheet" href="plugins/bs-stepper/css/bs-stepper.min.css">
  <!-- dropzonejs -->
  <link rel="stylesheet" href="plugins/dropzone/min/dropzone.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="" class="nav-link"><?=$nm_level?></a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      <li>
        <a>
          <?=$_SESSION['nama']?> / <a href="logout.php">Logout</a>
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="" class="brand-link">
      <img src="dist/img/logo.png" alt="Logo" class="brand-image img-rectangel elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">BPS SUMENEP</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel">
        <div>
          <span class="brand-text font-weight-light"><h3><font color="white">MIETANTEKU - <?=$tahun?></font></h3></span>
        </div>
      </div>


      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="home.php" class="<?=$nav1?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Home
              </p>
            </a>
          </li>
          <?php if($level=='1' OR $level=='9'){ ?>
          <li class="nav-item">
            <a href="#" class="<?=$nav0?>">
              <i class="nav-icon fas fa-copy"></i>
              <p>
                <strong>MIE Master</strong>
                <i class="fas fa-angle-left right"></i>
              <!--  <span class="badge badge-info right">6</span> -->
              </p>
            </a>
            <ul class="nav nav-treeview">
             <li class="nav-item">
                <a href="master_pegawai.php" class="<?=$nav01?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Master Pegawai</p>
                </a>
              </li> 
              <li class="nav-item">
                <a href="master_honor.php" class="<?=$nav02?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Master Honor Kegiatan</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="master_translok.php" class="<?=$nav03?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Master Translok</p>
                </a>
              </li>
            </ul>
          </li>
           <?php } ?>
          <li class="nav-item">
            <a href="#" class="<?=$nav2?>">
              <i class="nav-icon fas fa-copy"></i>
              <p>
                <strong>MIE Translok</strong>
                <i class="fas fa-angle-left right"></i>
              <!--  <span class="badge badge-info right">6</span> -->
              </p>
            </a>
            <ul class="nav nav-treeview">
            <?php if($level=='1' OR $level=='9'){ ?>
            <li class="nav-item">
                <a href="translok_tgl_off.php" class="<?=$nav21?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Tanggal OFF</p>
                </a>
              </li>
             
              <li class="nav-item">
                <a href="translok_alokasi.php" class="<?=$nav22?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Alokasi Translok</p>
                </a>
              </li>
              <?php }else{ ?>
              <!--<li class="nav-item">
                <a href="translok_alokasi.php" class="<?=$nav22?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Alokasi Translok</p>
                </a>
              </li> -->
              <?php } ?>
              <li class="nav-item">
                <a href="translok_detail.php" class="<?=$nav23?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Jadwal Translok</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="translok_view_detail.php" class="<?=$nav24?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>View Translok</p>
                </a>
              </li>
            </ul>
          </li> 
          <li class="nav-item">
            <a href="#" class="<?=$nav3?>">
              <i class="nav-icon fas fa-copy"></i>
              <p>
                <strong>MIE Mitra</strong>
                <i class="fas fa-angle-left right"></i>
              <!--  <span class="badge badge-info right">6</span> -->
              </p>
            </a>
            <ul class="nav nav-treeview">
             <li class="nav-item">
                <a href="somala_main.php" class="<?=$nav31?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Input Kegiatan Mitra</p>
                </a>
              </li> 
             <li class="nav-item">
                <a href="somala_view.php" class="<?=$nav32?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>View Rekap Mitra</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="somala_view_1.php" class="<?=$nav33?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Rekap Kegiatan</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="<?=$nav5?>">
              <i class="nav-icon fas fa-copy"></i>
              <p>
                <strong>Setting</strong>
                <i class="fas fa-angle-left right"></i>
              <!--  <span class="badge badge-info right">6</span> -->
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="ubah_pwd.php" class="<?=$nav52?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Ubah Password</p>
                </a>
              </li>
             
            </ul>
          </li> 
          
          <li class="nav-item">
            <a href="logout.php" class="<?=$nav6?>">
              <i class="nav-icon fas fa-circle"></i>
              <p>
                Logout
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="https://bps3529.net/" class="nav-link active">
              <i class="nav-icon far fa-circle text-danger"></i>
              <p class="text">Dashboard Utama</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
    <!-- /.sidebar -->
  </aside>



