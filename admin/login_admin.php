<?php

session_start();
include "../koneksi.php";

if(isset($_POST['login'])){

$email=$_POST['email'];
$password=$_POST['password'];

$query=mysqli_query($conn,
"SELECT * FROM users
WHERE email='$email'
AND password='$password'
AND role='admin'");

if(mysqli_num_rows($query)>0){

$data=mysqli_fetch_array($query);

$_SESSION['status']="login";
$_SESSION['id_user']=$data['id_user'];
$_SESSION['role']="admin";

header("Location: dashboard.php");

}else{

echo "<script>
alert('Login admin gagal');
</script>";

}

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Login Admin</title>

<style>

body{
background:#111;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
font-family:Arial;
}

.box{
width:350px;
background:#1f1f1f;
padding:40px;
border-radius:15px;
}

h2{
color:gold;
text-align:center;
}

input{
width:100%;
padding:12px;
margin-bottom:15px;
background:#333;
border:none;
color:white;
}

button{
width:100%;
padding:12px;
background:gold;
border:none;
}


/* SATU KLIK SOLUSI: Responsif untuk HP */
@media screen and (max-width: 768px) {
    /* Membuat Navbar menumpuk */
    .navbar { flex-direction: column !important; padding: 15px !important; }
    .nav-links { margin-top: 15px !important; margin-left: 0 !important; }
    
    /* Membuat kartu booking & container menyesuaikan layar */
    .container { padding: 15px !important; width: 95% !important; }
    .card { flex-direction: column !important; align-items: flex-start !important; gap: 10px !important; }
    
    /* Memastikan elemen di dalam card tidak meluber */
    .info { width: 100% !important; margin-bottom: 5px !important; }
    .status-box { width: 100% !important; text-align: center !important; }
}

</style>

</head>

<body>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<div class="box">

<h2>Admin Login</h2>

<form method="POST">

<input
type="email"
name="email"
placeholder="Email">

<input
type="password"
name="password"
placeholder="Password">

<button name="login">
Login
</button>

</form>

</div>

</body>
</html>