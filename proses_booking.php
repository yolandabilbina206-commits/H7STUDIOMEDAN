<?php
session_start();
include 'koneksi.php';

// Pastikan tombol ditekan
if(isset($_POST['booking'])) {
    $id_user = $_SESSION['id_user'];
    $paket = isset($_GET['paket']) ? $_GET['paket'] : '';
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $metode = $_POST['metode'];
    $catatan = $_POST['catatan'];

    // Proses Upload File
    $namaFile = '';
    if($_FILES['bukti']['name'] != ''){
        $namaFile = time().$_FILES['bukti']['name'];
        move_uploaded_file($_FILES['bukti']['tmp_name'], "bukti/".$namaFile);
    }

    // Query Simpan
    $query = "INSERT INTO booking (id_user, paket, tanggal, jam, metode, bukti, status) 
              VALUES ('$id_user', '$paket', '$tanggal', '$jam', '$metode', '$namaFile', 'pending')";
    
    if(mysqli_query($conn, $query)) {
        echo "<script>
                alert('Booking berhasil! Silakan tunggu konfirmasi admin.');
                window.location.href = 'booking_saya.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal booking: " . mysqli_error($conn) . "');
                window.history.back();
              </script>";
    }
}
?>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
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