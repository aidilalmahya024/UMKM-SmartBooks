<?php
session_start();
include "koneksi.php";

$pemasukan=mysqli_query($conn,"SELECT SUM(jumlah) as total FROM transaksi WHERE tipe='pemasukan'");
$data1=mysqli_fetch_assoc($pemasukan);

$pengeluaran=mysqli_query($conn,"SELECT SUM(jumlah) as total FROM transaksi WHERE tipe='pengeluaran'");
$data2=mysqli_fetch_assoc($pengeluaran);

$laba=$data1['total']-$data2['total'];
?>

<!DOCTYPE html>
<html>

<head>

<link rel="stylesheet" href="assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard UMKM</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<h2>UMKM SmartBooks</h2>

<a href="logout.php">Logout</a>

<h3>Total Pemasukan : Rp <?php echo $data1['total']; ?></h3>
<h3>Total Pengeluaran : Rp <?php echo $data2['total']; ?></h3>
<h3>Laba / Rugi : Rp <?php echo $laba; ?></h3>

<h3>Tambah Transaksi</h3>

<form action="tambah_transaksi.php" method="POST">

<input type="text" name="keterangan" placeholder="Keterangan">

<select name="tipe">
<option value="pemasukan">Pemasukan</option>
<option value="pengeluaran">Pengeluaran</option>
</select>

<input type="number" name="jumlah" placeholder="Jumlah">

<input type="date" name="tanggal">

<button type="submit">Simpan</button>

</form>

<h3>Grafik Keuangan</h3>

<canvas id="grafik"></canvas>

<script>

var ctx=document.getElementById('grafik');

new Chart(ctx,{
type:'bar',
data:{
labels:['Pemasukan','Pengeluaran','Laba'],
datasets:[{
label:'Laporan Keuangan',
data:[
<?php echo $data1['total'] ?>,
<?php echo $data2['total'] ?>,
<?php echo $laba ?>
]
}]
}
});

</script>
<h3>Data Transaksi</h3>

<table border="1">

<tr>
<th>No</th>
<th>Keterangan</th>
<th>Tipe</th>
<th>Jumlah</th>
<th>Tanggal</th>
<th>Aksi</th>
</tr>

<?php

$no=1;
$data=mysqli_query($conn,"SELECT * FROM transaksi");

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?php echo $no++; ?></td>

<td><?php echo $d['keterangan']; ?></td>

<td><?php echo $d['tipe']; ?></td>

<td><?php echo $d['jumlah']; ?></td>

<td><?php echo $d['tanggal']; ?></td>

<td>

<a href="edit_transaksi.php?id=<?php echo $d['id']; ?>">Edit</a>

|

<a href="hapus_transaksi.php?id=<?php echo $d['id']; ?>">Hapus</a>

</td>

</tr>

<?php } ?>

</table>
</body>

</html>