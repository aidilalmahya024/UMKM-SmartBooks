<?php

include "koneksi.php";

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM transaksi WHERE id='$id'");
$d=mysqli_fetch_array($data);

?>

<h2>Edit Transaksi</h2>

<form action="update_transaksi.php" method="POST">

<input type="hidden" name="id" value="<?php echo $d['id']; ?>">

<input type="text" name="keterangan" 
value="<?php echo $d['keterangan']; ?>">

<select name="tipe">

<option value="pemasukan">Pemasukan</option>
<option value="pengeluaran">Pengeluaran</option>

</select>

<input type="number" name="jumlah" 
value="<?php echo $d['jumlah']; ?>">

<input type="date" name="tanggal" 
value="<?php echo $d['tanggal']; ?>">

<button type="submit">Update</button>

</form>