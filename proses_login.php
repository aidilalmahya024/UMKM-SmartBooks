<?php

session_start();
include "koneksi.php";

$username=$_POST['username'];
$password=$_POST['password'];

$data=mysqli_query($conn,"SELECT * FROM users 
WHERE username='$username' AND password='$password'");

$cek=mysqli_num_rows($data);

if($cek>0){

$user=mysqli_fetch_assoc($data);

$_SESSION['nama']=$user['nama'];
$_SESSION['login']=true;

header("location:dashboard.php");

}else{

echo "Login gagal";

}

?>