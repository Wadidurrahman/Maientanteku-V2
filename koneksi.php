<?php
$hostname = "localhost";
$user = "root";
$password = "";
$database = "bpsn6815_wilkerstat";
$connect=mysqli_connect($hostname, $user, $password, $database) or die ("Koneksi ke Database GAGAL!!");
$mysqli = new mysqli( $hostname, $user, $password, $database );

$db = new PDO('mysql:host=localhost;dbname=bpsn6815_wilkerstat', 'root', '');

if ($mysqli->connect_error){
echo 'Gagal koneksi ke database';
} else {

}
?>