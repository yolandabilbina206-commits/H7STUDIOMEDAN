<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: ../login_admin.php");
    exit;
}
include '../koneksi.php';

$total_booking = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM booking"));
$pending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM booking WHERE status='pending'"));
$dikonfirmasi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM booking WHERE status='dikonfirmasi'"));
$ditolak = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM booking WHERE status='ditolak'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<title>Dashboard Admin - H7 Studio</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

    /* ANIMASI & GLOBAL STYLING */
    @keyframes slideDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.02); } 100% { transform: scale(1); } }
    
    body { margin:0; font-family:'Poppins', sans-serif; background:#fdfbf7; color:#333; overflow-x:hidden; }

    /* SIDEBAR */
    .sidebar { width:260px; height:100vh; position:fixed; left:0; top:0; background:#fffdf8; border-right:1px solid #eee3c5; padding:20px; box-shadow: 2px 0 10px rgba(0,0,0,0.03); }
    .logo { color:#c89211; font-size:32px; font-weight:700; text-align:center; padding:35px 0 10px; cursor: pointer; transition: 0.3s; }
    .logo:hover { transform: scale(1.05); }
    .admin-panel { font-size:12px; color:#888; text-align:center; margin-bottom:30px; letter-spacing:3px; font-weight: 600; }
    
    .menu { margin-top: 20px; }
    .menu a { display:block; padding:16px 20px; margin-bottom:12px; border-radius:15px; color:#333; text-decoration:none; font-weight:500; transition:.4s ease; display: flex; align-items: center; gap: 10px; }
    .menu a:hover { background:#f8e6aa; color:#000; padding-left: 25px; }
    .menu a.active { background:#f8e6aa; color:#000; box-shadow: 0 4px 10px rgba(248, 230, 170, 0.4); }

    /* CONTENT */
    .content { margin-left:300px; padding:40px; animation: slideDown 0.6s ease; }
    h1 { font-size: 32px; margin-bottom: 30px; font-weight: 700; }

    /* STATS CARD */
    .card-container { display:flex; gap:25px; flex-wrap:wrap; margin-bottom: 50px; }
    .card { background:white; width:220px; padding:30px 25px; border-radius:25px; box-shadow:0 8px 25px rgba(0,0,0,0.05); border: 1px solid #fdf5f5; transition: 0.4s; position: relative; overflow: hidden; }
    .card:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(0,0,0,0.08); }
    .card h2 { margin:0; font-size:40px; color:#c89211; }
    .card p { color:#888; font-size:14px; margin-top:5px; font-weight: 500; }

    /* TABLE */
    .table-section { background: white; padding: 30px; border-radius: 25px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); }
    table { width:100%; border-collapse:collapse; margin-top:20px; }
    th { background:#fdf5f5; padding:20px; color:#c89211; font-weight:600; text-align:center; border-bottom: 2px solid #f8e6aa; }
    td { padding:20px; border-bottom:1px solid #f9f9f9; text-align:center; color:#555; transition: 0.3s; }
    tr:hover td { background:#fffdf5; }
    
    .status-tag { padding: 6px 15px; border-radius: 20px; font-size: 12px; font-weight: 600; background: #fff5e6; color: #c89211; }
</style>
</head>
<body>

<div class="sidebar">
    <div class="logo">H7 Studio</div>
    <div class="admin-panel">ADMIN PANEL</div>
    <div class="menu">
        <a href="dashboard.php" class="active">🏠 Dashboard</a>
        <a href="paket.php">📦 Paket</a>
        <a href="pesanan.php">📝 Pesanan</a>
        <a href="../logout.php" style="margin-top:50px; color:#d63031;">🚪 Logout</a>
    </div>
</div>

<div class="content">
    <h1>Dashboard Admin</h1>

    <div class="card-container">
        <div class="card"><h2><?php echo $total_booking; ?></h2><p>Total Booking</p></div>
        <div class="card"><h2><?php echo $pending; ?></h2><p>Pending</p></div>
        <div class="card"><h2><?php echo $dikonfirmasi; ?></h2><p>Dikonfirmasi</p></div>
        <div class="card"><h2><?php echo $ditolak; ?></h2><p>Ditolak</p></div>
    </div>

    <div class="table-section">
        <h2 style="margin-bottom:20px;">Booking Terbaru</h2>
        <table>
            <tr>
                <th>Customer</th><th>Paket</th><th>Tanggal</th><th>Jam</th><th>Status</th>
            </tr>
            <?php
            $data = mysqli_query($conn, "SELECT booking.*, users.nama FROM booking JOIN users ON booking.id_user = users.id_user ORDER BY booking.id_booking DESC LIMIT 5");
            while($d=mysqli_fetch_array($data)){
            ?>
            <tr>
                <td><?php echo $d['nama']; ?></td>
                <td><?php echo $d['paket']; ?></td>
                <td><?php echo $d['tanggal']; ?></td>
                <td><?php echo $d['jam']; ?></td>
                <td><span class="status-tag"><?php echo ucfirst($d['status']); ?></span></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</body>
</html>