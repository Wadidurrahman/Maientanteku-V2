 <?php
include "navar.php";
$nav5 = "nav-link active";
$nav52 = "nav-link active";

include "header.php";
include "koneksi.php";

if(isset($_SESSION['username'])){
  $nama = $_SESSION['nama'];
  $nip = $_SESSION['nip'];
  $jab = $_SESSION['jab'];
  $level = $_SESSION['level'];
  
  if($level==1){
      $nm_level = "Admin";
  }else{
      $nm_level = "User";
  }
  
} else { ?>
  <script>window.location='login.php';</script>
<?php } ?>  

  
<script src="jquery-3.6.0.min.js"></script>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
            <h2>Change Password</h2>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
          
        <div class="col-md-6">
     <form method="post" action="">        
          <div class="card card-primary">
            <div class="card-body">
              <?php  $q_kec = mysqli_query($connect, "SELECT * FROM kec WHERE t_pcl>0"); ?>
                <div class="form-group row">
                    <input type="password" id="pwd_lama" name="pwd_lama" placeholder="Password lama" class="form-control">
                </div> 
                <div class="form-group row">
                    <input type="password" id="pwd_baru_a" name="pwd_baru_a" placeholder="Password baru" class="form-control">
                </div> 
                <div class="form-group row">
                    <input type="password" id="pwd_baru_b" name="pwd_baru_b" placeholder="Ulangi Password baru" class="form-control">
                </div> 
            </div>
          </div>
            
        <div class="row">
            <div class="col-12">               
              <input type="submit" value="UPDATE PASSWORD" class="btn btn-primary float-right"  name="simpan" id="simpan">
            </div>
        </div>    
     </form>    

          <!-- /.card -->
        </div>
    
      </div>
        
      
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

<?php
include "footer.php";
?>


<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>



</body>
</html>

<?php
if (isset($_POST['simpan'])){
    $pwd_lama = md5($_POST['pwd_lama']);
    $pwd_baru_a = md5($_POST['pwd_baru_a']);
    $pwd_baru_b = md5($_POST['pwd_baru_b']);
    
    if(!empty($_POST['pwd_lama']) && !empty($_POST['pwd_baru_a']) && !empty($_POST['pwd_baru_b'])){
    $q_pwd= mysqli_query($connect, "SELECT * FROM organik WHERE nip_lama='".$nip."'");
    $r_pwd= mysqli_fetch_array($q_pwd);
    
    $password_lama = $r_pwd['password'];
    
    if($pwd_lama==$password_lama){
        
        if($pwd_baru_a==$pwd_baru_b){
            $result = mysqli_query($connect, "UPDATE organik SET password='".$pwd_baru_a."' WHERE nip_lama='".$nip."'");
            ?>
            <script>alert('Password Anda BERHASIL di Ubah, Silahkan Login Ulang')</script>
            <script>
            window.location='logout.php';
            </script>
            <?php
        }else{
            ?>
            <script>alert('Password Baru yang anda masukkan tidak sama ULANGI lagi')</script>
            <script>
                window.location='ubah_pwd.php';
            </script>
            <?php 
        }
    }else{
        ?>
        <script>alert('Password Saat ini Salah, ULANGI lagi')</script>
        <script>window.location='ubah_pwd.php';</script>
        <?php 
    }
    }else{
        ?>
        <script>alert('Isian PASSWORD Harus diisi semua')</script>
        <script>window.location='ubah_pwd.php';</script>
        <?php 
    }
}
?>
