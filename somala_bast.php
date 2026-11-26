<?php
include "navar.php";
$nav3 = "nav-link active";
$nav31 = "nav-link active";

include 'koneksi.php';
include 'header.php';
if(isset($_SESSION['username'])){
  $level = $_SESSION['level'];
  $tahun = $_SESSION['tahun'];
  $user=$_SESSION['username'];
  
  $q_tahun = "SELECT * FROM tahun WHERE tahun = '".$tahun."'";
  $r_tah = $connect->query($q_tahun);
  $r_thn = $r_tah->fetch_array();
  $ur_th = $r_thn['ur_tahun'];
  
} else { ?>
  <script>window.location='login.php';</script>
<?php 
}

$q_no = mysqli_query($connect, "SELECT MAX(no_bast_a) AS nomr FROM bast WHERE tahun = '".$tahun."'");
$r_nomr = mysqli_fetch_assoc($q_no);
$nomr = $r_nomr['nomr'];
$id=$_GET['id'];
$bulan=$_GET['bulan'];
$tim=$_GET['tim'];

$kd_bulan = substr($_GET['bulan'],0,2);
$nm_bulan = substr($_GET['bulan'], 3);
$kd_tim = substr($_GET['tim'],0,2);
$nm_tim = substr($_GET['tim'],3);  

$id_a=$_GET['ida'];

$level = $_SESSION['level'];
$user = $_SESSION['username'];
$tahun = $_SESSION['tahun'];

$q_detail = "SELECT * FROM petugas WHERE id_a = '".$id_a."'";
$r_d = $connect->query($q_detail);
$r_detail = $r_d->fetch_array();
        
$nama = $r_detail['nama'];
$kd_tim = $r_detail['kd_tim'];
$nm_tim = $r_detail['nm_tim'];
$ur_giat = $r_detail['ur_giat'];
$sat = $r_detail['satuan'];
$vol = $r_detail['vol'];
$no_spt = $r_detail['no_spt'];
$tgl_spt = $r_detail['tgl_spt'];
$no_bast = $r_detail['no_bast'];
$tgl_bast = $r_detail['tgl_bast'];
$flag_bast = $r_detail['flag_bast'];

if($flag_bast == 1){
    $inpoh = "BAST ini Sudah pernah dicetak";
}else{
    $inpoh = "";
}
$q_tim = "SELECT * FROM tim WHERE kd_tim = '".$kd_tim."'"; 
$r_t = $connect->query($q_tim);
$r_tim = $r_t->fetch_array();

$nip_katima = $r_tim['nip_katim'];
$nm_katima = $r_tim['nm_katim'];

if(isset($_POST['cetak'])){
  
}
?>

<script>

</script>
<body>
 
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Form Cetak BAST</h3>
                        </div>
                        
                        <form method="post" action="somala_bast_cetak.php"> 
                            <div class="card-body">
                                <input type="hidden" id="tahun" name="tahun" value="<?=$tahun?>">
                                <input type="hidden" id="ida" name="ida" value="<?=$id_a?>">
                                <input type="hidden" id="flag_bast" name="flag_bast" value="<?=$flag_bast?>">
                                <input type="hidden" id="kd_bulan" name="kd_bulan" value="<?=$kd_bulan?>">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <table>
                                            <tr>
                                                <td width="120px">Bulan</td>
                                                <td width="20px">:</td>
                                                <td colspan="2"><?=$nm_bulan?> <?=$tahun?><input type="hidden" id="nm_bulan" name="nm_bulan" value="<?=$nm_bulan?>"><input type="hidden" id="ur_tahun" name="ur_tahun" value="<?=$ur_th?>"></td>
                                            </tr>
                                            <tr>
                                                <td>Tim</td>
                                                <td>:</td>
                                                <td colspan="2"><?=$nm_tim?><input type="hidden" id="nm_tim" name="nm_tim" value="<?=$nm_tim?>"></td>
                                            </tr> 
                                            <tr>
                                                <td valign="top">Kegiatan</td>
                                                <td valign="top">:</td>
                                                <td colspan="2" valign="top"><?=$ur_giat?><input type="hidden" id="ur_giat" name="ur_giat" value="<?=$ur_giat?>"></td>
                                            </tr>  
                                        </table>
                                    </div>
                                    <div class="col-sm-6">
                                        <table>
                                            <tr>
                                                <td width="120px">Nama</td>
                                                <td width="20px">:</td>
                                                <td colspan="2"><?=$nama?><input type="hidden" id="nama" name="nama" value="<?=$nama?>"></td>
                                            </tr>
                                            <tr>
                                                <td>Volume</td>
                                                <td>:</td>
                                                <td colspan="2"><?=$vol?><input type="hidden" id="vol" name="vol" value="<?=$vol?>"></td>
                                            </tr> 
                                            <tr>
                                                <td>Satuan</td>
                                                <td>:</td>
                                                <td colspan="2"><?=$sat?><input type="hidden" id="sat" name="sat" value="<?=$sat?>"></td>
                                            </tr>  
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <h4><?=$inpoh?></h4>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <table>
                                            <tr>
                                                <td width="120px">No Srt Tugas</td>
                                                <td width="20px">:</td>
                                                <td width="320px"><input class="form-control" type="text"  id="no_spt" name="no_spt" value="<?=$no_spt?>" required></td>
                                            </tr>
                                            
                                            <tr>
                                                <td width="120px">Tgl. Srt Tugas</td>
                                                <td width="20px">:</td>
                                                <td colspan="2"><input type="date" id="tgl_spt" name="tgl_spt" value="<?=$tgl_spt?>"  required>
                   
                                                </td>
                                            </tr>
                                            <tr><td colspan="3"><br><td></tr>
                                            <tr>
                                                <td width="120px">No BAST</td>
                                                <td width="20px">:</td>
                                                <td width="320px"><input class="form-control" value="<?=$no_bast?>" type="text"  id="no_bast" name="no_bast" required readonly><input type="hidden" id="no_bast_a" name="no_bast_a" value="<?=$nomr + 1?>" required></td>
                                                <td width="120px"><button onclick="ambilNomor();" type="button" class="btn btn-info btn-sm float-left" id="btn_ambil">Ambil No BAST</button></td>
                                            </tr>
                                            <tr>
                                                <td width="120px">Tgl. BAST</td>
                                                <td width="20px">:</td>
                                                <td colspan="2"><input type="date" id="tgl_bast" name="tgl_bast" value="<?=$tgl_bast?>" onchange="isiHari()" required>
                                                    <input type="hidden" id="hari" name="hari" readonly>
                                                    <input type="hidden" id="tanggalindo" name="tanggalindo" readonly>
                                                    <input type="hidden" id="ur_bulan" name="ur_bulan" readonly>
                                                    <input type="hidden" id="nip_katim" name="nip_katim" value="<?=$nip_katima?>" readonly>
                                                    <input type="hidden" id="nm_katim" name="nm_katim" value="<?=$nm_katima?>" readonly>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Nama PPK</td>
                                                <td>:</td>
                                                <td colspan="2">
                                                    <select  id="ppk" name="ppk">
                                                        <option value="198004152006041004 Muchamad Lutfi, SE">Muchamad Lutfi, SE</option> 
                                                        <?php
                                                        $q_organik = mysqli_query($connect,"SELECT * FROM organik");   
                                                        while($dt_peg = mysqli_fetch_array($q_organik)){
                                                        ?>
                                                        <option value="<?=$dt_peg['nip_baru']?> <?=$dt_peg['nama']?>"><?=$dt_peg['nama']?></option>
                                                        <?php 
                                                        }
                                                        ?>
                                                    </select>
                                                </td>
                                            </tr> 
                                            
                                        </table>
                                    </div>
                                    <div class="col-sm-6">
                                        <table>
                                            <tr>
                                                <td><input type="submit" class="btn btn-primary btn-sm" name="cetak" id="cetak"></td>
                                            </tr>
                                            <tr>
                                                <td><a href="somala_main.php?tim=<?=$tim?>&bulan=<?=$bulan?>" type="button" class="btn btn-block btn-danger btn-sm" >BATAL/KEMBALI</a></td>
                                            </tr> 
                                            
                                        </table>
                                    </div>
                                </div>
                                
                            </div>
                        </form>
                    </div>
                </div>
            </div>
         </div>
    </section>
  </div>
</body>
<?php
include 'footer.php';
?>

<script type="text/javascript">
  function ambilNomor() {
  
  var no_spt = document.getElementById('no_bast_a').value;
  
  var kd_bulan = document.getElementById('kd_bulan').value;
  var tahun = document.getElementById('tahun').value;
  
  var n_spt = "";
    if (no_spt < 10) {
        n_spt = "00" + no_spt;
    } else if (no_spt < 100) {
        n_spt = "0" + no_spt;
    } else {
        n_spt = no_spt.toString();
    }
  document.getElementById('no_bast').value="BA-"+n_spt+"/35290/PL.714/"+kd_bulan+"/"+tahun;
  }
  window.onload = function() {
    tampilkanButton();
  };
  function tampilkanButton() {
            var button = document.getElementById("btn_ambil");
            var btncetak = document.getElementById("cetak");
            var txtno = document.getElementById("no_spt");
            var txttglspt = document.getElementById("tgl_spt");
            var txttglbast = document.getElementById("tgl_bast");
            var flag_bast = document.getElementById('flag_bast');
            
            if (flag_bast.value == 0) {
                button.style.display = "inline"; // Tampilkan tombol
                btncetak.value = "CETAK BAST";
            } else {
                button.style.display = "none"; // Sembunyikan tombol
                txtno.disabled = "TRUE";
                txttglspt.disabled = "TRUE";
                txttglbast.disabled = "TRUE";
                btncetak.value = "CETAK ULANG BAST";
            }
            
        }
  
  
        
        function isiHari() {
            const tanggalInput = document.getElementById("tgl_bast").value;
            const hariOutput = document.getElementById("hari");
            const tglOutput = document.getElementById("tanggalindo");
            const bulanOutput = document.getElementById("ur_bulan");

            if (tanggalInput) {
                const hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                const tglIndo = ['nol','Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas', 'Dua belas', 'Tiga belas', 'Empat belas', 'Lima belas', 'Enam belas', 'Tujuh belas', 'Delapan belas', 'Sembilan Belas', 'Dua puluh', 'Dua puluh satu', 'Dua puluh dua', 'Dua puluh tiga', 'Dua puluh empat', 'Dua puluh lima', 'Dua puluh enam', 'Dua puluh tujuh', 'Dua puluh delapan', 'Dua puluh sembilan', 'Tiga puluh', 'Tiga puluh satu'
                ];
                const bulanIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                
                const tanggal = new Date(tanggalInput);
                const namaHari = hariIndo[tanggal.getDay()];
                const namaTgl = tglIndo[tanggal.getDate()];
                const namaBulan = bulanIndo[tanggal.getMonth()];
                hariOutput.value = namaHari;
                tglOutput.value = namaTgl;
                bulanOutput.value = namaBulan;
            } else {
                hariOutput.value = '';
                tglOutput.value = '';
                bulanOutput.value = '';
            }
        }
    </script>