<?php
include "koneksi.php";

$nama = $_POST['nama'];
$no_hp = $_POST['no_hp'];
$jenis_kopi = $_POST['jenis_kopi'];
$harga = $_POST['harga'];

$query = mysqli_query($koneksi,
    "INSERT INTO pemesanan (nama,no_hp,jenis_kopi,harga)
     VALUES ('$nama','$no_hp','$jenis_kopi','$harga')"
);

if ($query) {
    header("Location: data menu.php?pesan=inputBerhasil");
} else {
    header("Location: data menu.php?pesan=gagal");
}
exit;
