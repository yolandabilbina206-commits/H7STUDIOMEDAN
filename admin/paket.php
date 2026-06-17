<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: ../login_admin.php");
    exit;
}
include '../koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM paket");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Paket - H7 Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { margin:0; font-family:'Poppins', sans-serif; background:#fdfbf7; display:flex; }
        .sidebar { width:260px; height:100vh; position:fixed; background:#fffdf8; border-right:1px solid #eee3c5; padding:20px; }
        .logo { color:#c89211; font-size:32px; font-weight:700; text-align:center; padding:35px 0 10px; }
        .menu a { display:block; padding:15px 20px; margin-bottom:10px; border-radius:15px; color:#333; text-decoration:none; font-weight:500; transition:.3s; }
        .menu a:hover, .menu a.active { background:#f8e6aa; color:#000; }
        
        .content { margin-left:300px; padding:40px; width: calc(100% - 340px); }
        .card-table { background: white; padding: 30px; border-radius: 25px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); }
        
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th { background:#fdf5f5; padding:20px; color:#c89211; text-align:center; border-bottom: 2px solid #f8e6aa; }
        td { padding:20px; border-bottom:1px solid #f9f9f9; text-align:center; color:#555; }
        
        .btn-tambah { background:#c89211; color:white; padding:10px 20px; border-radius:10px; text-decoration:none; display:inline-block; margin-bottom:15px; }
        .btn-action { padding: 6px 12px; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: 600; margin: 2px; }
        .btn-edit { background: #fff3cd; color: #856404; }
        .btn-hapus { background: #f8d7da; color: #721c24; }
        img { width: 80px; border-radius: 10px; }
    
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
</style>
    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo">H7 Studio</div>
    <div class="menu">
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="paket.php" class="active">📦 Paket</a>
        <a href="pesanan.php">📝 Pesanan</a>
        <a href="../logout.php" style="margin-top:50px; color:#d63031;">🚪 Logout</a>
    </div>
</div>

<div class="content">
    <h1>Kelola Paket</h1>
    <a href="tambah_paket.php" class="btn-tambah">+ Tambah Paket</a>
    
    <div class="card-table">
        <table>
            <tr><th>Gambar</th><th>Nama</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
            <?php while($d = mysqli_fetch_array($data)){ ?>
            <tr>
                <td><img src="../img/<?php echo $d['gambar']; ?>"></td>
                <td><?php echo $d['nama_paket']; ?></td>
                <td>Rp <?php echo number_format($d['harga']); ?></td>
                <td><?php echo $d['status']; ?></td>
                <td>
                    <a href="edit_paket.php?id=<?php echo $d['id_paket']; ?>" class="btn-action btn-edit">Edit</a>
                    <a href="hapus_paket.php?id=<?php echo $d['id_paket']; ?>" class="btn-action btn-hapus" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

</body>
</html>