<?php
session_start();
include '../koneksi.php';

// PROSES UPDATE STATUS
if(isset($_GET['status']) && isset($_GET['id'])){
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    
    // Kita gunakan query yang lebih spesifik
    $sql = "UPDATE booking SET status = '$status' WHERE id_booking = '$id'";
    $query = mysqli_query($conn, $sql);
    
    // Cek apakah database benar-benar berubah
    if(mysqli_affected_rows($conn) > 0){
        // Berhasil update, redirect kembali
        echo "<script>window.location='pesanan.php';</script>";
        exit();
    } else {
        // Jika tidak ada perubahan, mungkin status sudah sama atau ID salah
        // Kita paksa reload saja
        echo "<script>window.location='pesanan.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - H7 Studio</title>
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
        body { margin:0; font-family:'Poppins', sans-serif; background:#fdfbf7; display:flex; }
        .sidebar { width:260px; height:100vh; position:fixed; background:#fffdf8; border-right:1px solid #eee3c5; padding:20px; }
        .logo { color:#c89211; font-size:32px; font-weight:700; text-align:center; padding:35px 0 10px; }
        .menu a { display:block; padding:15px 20px; margin-bottom:10px; border-radius:15px; color:#333; text-decoration:none; font-weight:500; }
        .menu a.active { background:#f8e6aa; color:#000; }
        .content { margin-left:300px; padding:40px; width: 100%; }
        .card-table { background: white; padding: 30px; border-radius: 25px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); }
        table { width:100%; border-collapse:collapse; }
        th { background:#fdf5f5; padding:20px; color:#c89211; text-align:center; }
        td { padding:20px; border-bottom:1px solid #f9f9f9; text-align:center; }
        .badge { padding: 6px 15px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: capitalize; }
        .pending { background: #fff3cd; color: #856404; }
        .dikonfirmasi { background: #d4edda; color: #155724; }
        .ditolak { background: #f8d7da; color: #721c24; }
        .btn-action { cursor: pointer; border: none; padding: 8px 15px; border-radius: 10px; font-weight: 600; margin: 2px; text-decoration: none; display: inline-block; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo">H7 Studio</div>
    <div class="menu">
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="paket.php">📦 Paket</a>
        <a href="pesanan.php" class="active">📝 Pesanan</a>
        <a href="../logout.php" style="margin-top:50px; color:#d63031;">🚪 Logout</a>
    </div>
</div>

<div class="content">
    <h1>Kelola Pesanan</h1>
    <div class="card-table">
        <table>
            <tr>
                <th>No</th><th>Customer</th><th>Paket</th><th>Tanggal</th><th>Catatan</th><th>Status</th><th>Aksi</th>
            </tr>
            <?php
            $no = 1;
            $data = mysqli_query($conn, "SELECT booking.*, users.nama FROM booking JOIN users ON booking.id_user = users.id_user ORDER BY booking.id_booking DESC");
            while($d = mysqli_fetch_array($data)){
                $status = strtolower(trim($d['status']));
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $d['nama']; ?></td>
                <td><?php echo $d['paket']; ?></td>
                <td><?php echo $d['tanggal']; ?></td>
                <td><?php echo $d['catatan']; ?></td>
                <td><span class="badge <?php echo $status; ?>"><?php echo $d['status']; ?></span></td>
                <td>
                    <?php if ($status == 'pending' || $status == '') { ?>
                        <a href="pesanan.php?id=<?php echo $d['id_booking']; ?>&status=dikonfirmasi" class="btn-action" style="background:#d4edda; color:#155724;">✓</a>
                        <a href="pesanan.php?id=<?php echo $d['id_booking']; ?>&status=ditolak" class="btn-action" style="background:#f8d7da; color:#721c24;" onclick="return confirm('Yakin ingin menolak pesanan ini?')">✕</a>
                    <?php } else { 
                        echo $d['status']; 
                    } ?>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

</body>
</html>