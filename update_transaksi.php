<?php

include "koneksi.php";

$id=$_POST['id'];
$keterangan=$_POST['keterangan'];
$tipe=$_POST['tipe'];
$jumlah=$_POST['jumlah'];
$tanggal=$_POST['tanggal'];

mysqli_query($conn,"UPDATE transaksi SET

keterangan='$keterangan',
tipe='$tipe',
jumlah='$jumlah',
tanggal='$tanggal'

WHERE id='$id'");

header("location:dashboard.php");

?>