<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php

$no=$_POST['no'];
$jenis_kopi=$_POST['jenis_kopi'];
$harga=$_POST['harga'];

include "../koneksi.php";

$simpan=$koneksi->query("insert into pesan (no,jenis_kopi,harga) 
                        values ('$no','$jenis_kopi','$harga')");

if($simpan==true){

    header("location:tampil-kopi.php?pesan=inputBerhasil");
} else{
    echo "Error";
}




?>