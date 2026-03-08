<!DOCTYPE html>
<html lang="id">

<head>

<link rel="stylesheet" href="assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login UMKM-SmartBooks</title>

<style>

body{
font-family: Arial;
background:#f4f6f9;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
margin:0;
}

.login-box{
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
width:350px;
text-align:center;
}

h2{
margin-bottom:20px;
}

input{
width:100%;
padding:10px;
margin:8px 0;
border:1px solid #ccc;
border-radius:5px;
}

button{
width:100%;
padding:10px;
margin-top:10px;
border:none;
border-radius:5px;
background:#3498db;
color:white;
font-size:16px;
cursor:pointer;
}

button:hover{
background:#2980b9;
}

/* Responsive untuk HP */

@media(max-width:480px){

.login-box{
width:90%;
padding:20px;
}

}

</style>

</head>

<body>

<div class="login-box">

<h2>Login UMKM-SmartBooks</h2>

<form action="proses_login.php" method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button>
    <span>Login</span><i></i>
</button>

</form>

<button onclick="window.location.href='register.php'">
Register
</button>

</div>

</body>

</html>