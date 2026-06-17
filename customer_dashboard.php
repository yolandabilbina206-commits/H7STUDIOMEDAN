<?php
session_start();

if($_SESSION['status'] != "login"){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Customer</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>

    <style>
/* CSS UNTUK SEMUA LAYAR KECIL */
@media screen and (max-width: 600px) {
    * { box-sizing: border-box !important; }
    
    body { width: 100% !important; overflow-x: hidden !important; }
    
    .navbar, .container, .card, .hero { 
        width: 100% !important; 
        max-width: 100% !important; 
        display: block !important; /* Paksa jadi blok agar menumpuk ke bawah */
        padding: 10px !important; 
        margin: 0 !important; 
    }
    
    .nav-links { display: flex !important; justify-content: center !important; }
    .card { display: flex !important; flex-direction: column !important; }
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

body{
    margin:0;
    font-family:Arial;
    background:#111;
    color:white;
}

.navbar{
    background:#1a1a1a;
    padding:20px 50px;

    display:flex;
    justify-content:space-between;
}

.logo{
    color:gold;
    font-size:28px;
    font-weight:bold;
}

.container{
    text-align:center;
    padding:80px;
}

.card{
    background:#1f1f1f;
    width:400px;
    margin:auto;
    padding:30px;
    border-radius:15px;
}

.btn{
    display:block;
    margin:15px 0;
    padding:15px;

    background:gold;
    color:black;

    text-decoration:none;
    border-radius:10px;
    font-weight:bold;
}

</style>

</head>
<body>

<div class="navbar">

    <div class="logo">
        H7 Studio
    </div>

    <a href="logout.php" style="color:white;">
        Logout
    </a>

</div>

<div class="container">

    <div class="card">

        <h2>Dashboard Customer</h2>

        <p>Selamat datang di H7 Studio</p>

        <a class="btn" href="booking_customer.php">
            Booking Sekarang
        </a>

        <a class="btn" href="riwayat_booking.php">
            Riwayat Booking
        </a>

    </div>

</div>

</body>
</html>