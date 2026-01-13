<?php
include "koneksi.php";

if (!isset($_GET['no'])) {
    header("Location: admin.php?pesan=gagal");
    exit;
}

$no = $_GET['no'];

$query = mysqli_query($koneksi,
    "DELETE FROM pesan WHERE no='$no'"
);

if ($query) {
    header("Location: admin.php?pesan=hapusBerhasil");
} else {
    header("Location: admin.php?pesan=gagal");
}
exit;
