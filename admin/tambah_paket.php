<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: ../login_admin.php");
    exit;
}
include "../koneksi.php";

if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    
    // Upload gambar
    $gambar = time().$_FILES['gambar']['name'];
    move_uploaded_file($_FILES['gambar']['tmp_name'], "../img/".$gambar);

    mysqli_query($conn, "INSERT INTO paket VALUES('', '$nama', '$harga', '$deskripsi', '$gambar', 'tersedia')");

    echo "<script>alert('Paket berhasil ditambah'); window.location='paket.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Paket - H7 Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
    /* Reset & Dasar */
    body { margin:0; font-family:'Poppins', sans-serif; background:#fdfbf7; display:flex; }
    
    /* Sidebar */
    .sidebar { width:260px; height:100vh; position:fixed; background:linear-gradient(180deg, #fffdf8 0%, #fff 100%); border-right:1px solid #efeae0; padding:20px; box-shadow: 2px 0 10px rgba(0,0,0,0.02); }
    .logo { color:#c89211; font-size:28px; font-weight:800; text-align:center; padding:30px 0; letter-spacing: 2px; text-transform: uppercase; }
    .menu a { display:flex; align-items:center; gap:12px; padding:16px 20px; margin-bottom:10px; border-radius:15px; color:#666; text-decoration:none; font-weight:500; transition: all 0.4s ease; }
    .menu a:hover, .menu a.active { background:#c89211; color:#fff; box-shadow: 0 6px 15px rgba(200, 146, 17, 0.3); }
    
    /* Konten */
    .content { margin-left:300px; padding:40px; width: calc(100% - 380px); }
    h1 { color: #2d2d2d; font-weight: 700; margin-bottom: 30px; border-left: 5px solid #c89211; padding-left: 15px; }
    
    /* Card - Menggunakan warna sedikit lebih gelap/abu agar putih form terlihat menonjol */
    .card-form { 
        background: #ffffff; 
        padding: 50px; 
        border-radius: 30px; 
        border: 1px solid #e0e0e0;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05); 
        position: relative;
    }
/* Input & Textarea - Dibuat dengan warna Cream Muda agar tidak putih polos */
input, textarea {
    width: 100%;
    padding: 18px;
    margin-bottom: 25px;
    
    /* Warna krem muda yang hidup */
    background-color: #fffaf0; 
    
    /* Border lebih tebal agar kotak terlihat jelas */
    border: 2px solid #eaddc7; 
    border-radius: 15px;
    box-sizing: border-box;
    
    transition: all 0.3s ease;
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    color: #5d4d30; /* Warna teks yang senada dengan emas */
}

/* Efek saat diklik agar tampil menonjol */
input:focus, textarea:focus {
    background: #fff; /* Saat diklik berubah jadi putih bersih untuk kontras */
    border-color: #c89211;
    outline: none;
    /* Bayangan lembut */
    box-shadow: 0 0 10px rgba(200, 146, 17, 0.2);
}

/* Label agar lebih match dengan warna krem */
label { 
    font-size: 13px; 
    font-weight: 700; 
    color: #a68953; /* Warna sedikit emas/cokelat muda */
    margin-bottom: 10px; 
    display: block; 
    text-transform: uppercase; 
}

    label { font-size: 13px; font-weight: 700; color: #777; margin-bottom: 10px; display: block; text-transform: uppercase; }

    /* Tombol */
    button { padding:18px; width:100%; background:#c89211; color:white; border:none; border-radius:15px; font-weight:700; cursor:pointer; font-size:16px; transition: 0.4s; }
    button:hover { background: #a6760d; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(200, 146, 17, 0.3); }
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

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
    <h1>Tambah Paket Baru</h1>
    <div class="card-form">
        <form method="POST" enctype="multipart/form-data">
            <label>Nama Paket</label>
            <input type="text" name="nama" required>
            
            <label>Harga</label>
            <input type="number" name="harga" required>
            
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4" required></textarea>
            
            <label>Gambar</label>
            <input type="file" name="gambar" required>
            
            <button name="simpan">Simpan Paket</button>
        </form>
    </div>
</div>

</body>
</html>