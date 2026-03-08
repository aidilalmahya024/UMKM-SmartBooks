<?php

include "koneksi.php";

$nama=$_POST['nama'];
$username=$_POST['username'];
$password=$_POST['password'];

mysqli_query($conn,"INSERT INTO users 
VALUES(NULL,'$nama','$username','$password')");

header("location:login.php");

?>