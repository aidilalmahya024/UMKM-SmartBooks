<!DOCTYPE html>
<html>
<head>

<title>Register User</title>

</head>

<link rel="stylesheet" href="assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<body>

<h2>Buat Akun Baru</h2>

<form action="proses_register.php" method="POST">

<label>Nama</label><br>
<input type="text" name="nama" required>
<br><br>

<label>Username</label><br>
<input type="text" name="username" required>
<br><br>

<label>Password</label><br>
<input type="password" name="password" required>
<br><br>

<button type="submit">Daftar</button>

</form>

<br>

<button onclick="window.location.href='login.php'">
Kembali Ke Login
</button>

</body>
</html>