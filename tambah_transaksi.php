<?php

include "koneksi.php";

$keterangan=$_POST['keterangan'];
$tipe=$_POST['tipe'];
$jumlah=$_POST['jumlah'];
$tanggal=$_POST['tanggal'];

mysqli_query($conn,"INSERT INTO transaksi
VALUES(NULL,'$keterangan','$tipe','$jumlah','$tanggal')");

header("location:dashboard.php");

?>