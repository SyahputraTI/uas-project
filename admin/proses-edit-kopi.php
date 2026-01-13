<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php

include "../koneksi.php";

$no=$_POST['no'];
$jenis_kopi=$_POST['jenis_kopi'];
$harga=$_POST['harga'];

$ubah=$koneksi->query("update pesan set jenis_kopi='$jenis_kopi',harga='$harga' where no='$no'");

if($ubah==true){

    header("location:tampil-kopi.php?pesan=editBerhasil");
} else{
    echo "Error";
}

?>