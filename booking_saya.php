<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['id_user'])){
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$data = mysqli_query($conn, "SELECT * FROM booking WHERE id_user='$id_user' ORDER BY id_booking DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Saya - H7 Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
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
        body { margin:0; font-family:'Poppins', sans-serif; background:#fdfbf7; color:#333; min-height: 100vh; overflow-x: hidden; position: relative; }
        
        /* DEKORASI STATIS */
        .bg-decorations { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: -1; }
        .glass-bubble { position: absolute; border-radius: 50%; background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.9), rgba(218, 165, 32, 0.1)); box-shadow: inset -10px -10px 25px rgba(218, 165, 32, 0.1); }
        .gold-sparkle { position: absolute; background: #f4c430; clip-path: polygon(50% 0%, 61% 39%, 100% 50%, 61% 61%, 50% 100%, 39% 61%, 0% 50%, 39% 39%); }
        
        /* ANIMASI BUBBLE */
        .bubble { position: absolute; background: rgba(200, 146, 17, 0.05); border-radius: 50%; z-index: -1; pointer-events: none; animation: moveBubble 15s infinite linear; }
        @keyframes moveBubble { 0% { transform: translate(0, 0); } 50% { transform: translate(20px, -50px); } 100% { transform: translate(0, 0); } }

        /* ANIMASI SPARKLE */
        .sparkle { position: absolute; font-size: 20px; color: #c89211; z-index: 1; pointer-events: none; animation: twinkle 2s infinite ease-in-out; }
        @keyframes twinkle { 0%, 100% { opacity: 0.2; transform: scale(0.8); } 50% { opacity: 1; transform: scale(1.2); } }
        
        /* LAYOUT */
        .navbar { background:white; padding:20px 50px; display:flex; justify-content:space-between; align-items:center; box-shadow: 0 4px 15px rgba(0,0,0,0.05); position: relative; z-index: 10; }
        .logo { color:#c89211; font-size:26px; font-weight:800; text-transform:uppercase; letter-spacing:1px; }
        .nav-links a { color:#555; text-decoration:none; margin-left:30px; font-weight:500; transition:0.3s; }
        .nav-links a:hover { color:#c89211; }
        
        .container { padding:50px; max-width:900px; margin:auto; position: relative; z-index: 5; }
        h2 { color:#2d2d2d; margin-bottom:30px; border-left:5px solid #c89211; padding-left:15px; }
        
        .card { background:white; padding:25px; border-radius:20px; border:1px solid #efeae0; box-shadow: 0 10px 25px rgba(0,0,0,0.05); margin-bottom:20px; display:flex; justify-content:space-between; align-items:center; }
        .info b { display:block; color:#aaa; font-size:11px; text-transform:uppercase; letter-spacing:1px; margin-bottom: 5px; }
        .info span { font-weight:600; font-size:16px; color:#444; }
        .status-box { padding:8px 20px; border-radius:20px; font-size:13px; font-weight:600; color:white; text-align:center; min-width: 100px; }
    </style>
</head>
<body>

<!-- ELEMEN ANIMASI -->
<div class="bubble" style="width: 200px; height: 200px; top: 10%; left: 5%;"></div>
<div class="bubble" style="width: 150px; height: 150px; bottom: 10%; right: 5%;"></div>
<div class="sparkle" style="top: 15%; left: 10%;">✦</div>
<div class="sparkle" style="top: 50%; right: 15%; animation-delay: 1s;">✦</div>
<div class="sparkle" style="top: 80%; left: 20%; animation-delay: 0.5s;">✦</div>

<!-- DEKORASI STATIS -->
<div class="bg-decorations">
    <div class="glass-bubble" style="width:150px; height:150px; top:10%; left:-50px;"></div>
    <div class="glass-bubble" style="width:100px; height:100px; bottom:10%; right:-30px;"></div>
    <div class="gold-sparkle" style="width:25px; height:25px; top:20%; right:10%;"></div>
    <div class="gold-sparkle" style="width:15px; height:15px; bottom:20%; left:10%;"></div>
</div>

<div class="navbar">
    <div class="logo">H7 Studio</div>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="booking_customer.php">Booking</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h2>Riwayat Booking Saya</h2>
    <?php 
    while($d = mysqli_fetch_array($data)){ 
        $st = strtolower(trim($d['status']));
        $status_tampil = empty($st) ? 'pending' : $st;
        $warna = ($status_tampil == 'dikonfirmasi') ? '#27ae60' : (($status_tampil == 'ditolak') ? '#c0392b' : '#f39c12');
    ?>
    <div class="card">
        <div class="info"><b>Paket</b><span><?php echo $d['paket']; ?></span></div>
        <div class="info"><b>Tanggal</b><span><?php echo $d['tanggal']; ?></span></div>
        <div class="info"><b>Jam</b><span><?php echo $d['jam']; ?></span></div>
        <div class="status-box" style="background:<?php echo $warna; ?>;">
            <?php echo strtoupper($status_tampil); ?>
        </div>
    </div>
    <?php } ?>
</div>

</body>
</html>