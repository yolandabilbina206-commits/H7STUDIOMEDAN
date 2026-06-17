<?php
session_start();
include 'koneksi.php';

$paket = isset($_GET['paket']) ? $_GET['paket'] : '';

// Membuat fitur dinamis mengikuti pilihan paket user
if($paket=="ok"){
    $nama_paket="Paket OK";
    $harga="350.000";
    $gambar="img/ok.jpg";
    $fitur = ["Total 5 orang", "1 print semicanvas + frame 12\"", "Edit total 7 foto", "All file via Gdrive"];
}
elseif($paket=="plus"){
    $nama_paket="Paket Plus";
    $harga="600.000";
    $gambar="img/plus.jpg";
    $fitur = ["Total 8 orang", "2 print 12\" semicanvas", "Edit total 10 foto", "All file via Gdrive"];
}
elseif($paket=="big"){
    $nama_paket="Paket Big";
    $harga="900.000";
    $gambar="img/big.jpg";
    $fitur = ["Total 12 orang", "1 print frame 16\"", "Edit total 12 foto", "All file via Gdrive"];
}
elseif($paket=="prewedding"){
    $nama_paket="Prewedding";
    $harga="2.000.000";
    $gambar="img/prewedding.jpg";
    $fitur = ["2 sesi foto & include 2 kostum", "Sudah include MUA + Hairdo", "10 edited photos & photographer pro"];
}
elseif($paket=="indoor"){
    $nama_paket="Indoor Couple";
    $harga="2.000.000";
    $gambar="img/p.png";
    $fitur = ["3 sesi foto & 2 kostum + aksesoris", "Sudah include MUA + Hairdo", "All file via Google Drive"];
}
else{
    $nama_paket="Paket Tidak Ditemukan";
    $harga="0";
    $gambar="img/default.jpg";
    $fitur = ["Silakan pilih paket kembali di halaman utama."];
}

if(isset($_POST['booking'])){
    $id_user = $_SESSION['id_user'];
    $paket_get = isset($_GET['paket']) ? $_GET['paket'] : ''; // Ambil dari URL
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $metode = $_POST['metode'];
    $catatan = isset($_POST['catatan']) ? $_POST['catatan'] : '';

    $cek = mysqli_query($conn, "SELECT * FROM booking WHERE tanggal='$tanggal' AND jam='$jam'");
    $total = mysqli_num_rows($cek);

    if($total >= 2){
        echo "<script>alert('Jadwal sudah penuh, pilih jam lain');</script>";
    } else {
        $namaFile = '';
        if($_FILES['bukti']['name'] != ''){
            $namaFile = time().$_FILES['bukti']['name'];
            move_uploaded_file($_FILES['bukti']['tmp_name'], "bukti/".$namaFile);
        }

// Pastikan variabel $catatan sudah diambil dari form, contoh: $catatan = $_POST['catatan'];

$query = "INSERT INTO booking(id_booking, id_user, paket, tanggal, jam, metode, bukti, status, catatan) 
          VALUES(NULL, '$id_user', '$paket_get', '$tanggal', '$jam', '$metode', '$namaFile', 'pending', '$catatan')";
        
        if(mysqli_query($conn, $query)){
            // MENGGUNAKAN JAVASCRIPT REDIRECT AGAR OTOMATIS PINDAH
            echo "<script>
                    alert('Booking berhasil!');
                    window.location.href = 'booking_saya.php';
                  </script>";
            exit(); // Penting: hentikan eksekusi script setelah redirect
        } else {
            echo "<script>alert('Gagal melakukan booking: " . mysqli_error($conn) . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Studio - H7 Studio</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #fffbef; 
            color: #333;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* --------------------------------------------------
           ✨ ANIMASI KEYFRAMES GERAK (CSS FIXED)
           -------------------------------------------------- */
        /* Efek kelap-kelip bintang berkilau */
        @keyframes sparklePulse {
            0% { opacity: 0.3; }
            50% { opacity: 1; filter: drop-shadow(0 0 12px #f4c430); }
            100% { opacity: 0.3; }
        }

        /* --------------------------------------------------
           🎈 DEKORASI BACKGROUND
           -------------------------------------------------- */
        .bg-decorations {
            position: fixed; 
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        /* Gelembung Efek Kaca 3D */
        .glass-bubble {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.95) 0%, rgba(255, 253, 240, 0.25) 50%, rgba(218, 165, 32, 0.15) 80%, rgba(218, 165, 32, 0.3) 100%);
            box-shadow: inset -10px -10px 25px rgba(184, 134, 11, 0.12), inset 10px 10px 20px rgba(255, 255, 255, 0.85), 0 15px 35px rgba(212, 160, 23, 0.08);
            /* Transisi transform yang smooth saat mouse digerakkan */
            transition: transform 0.3s cubic-bezier(0.1, 0.8, 0.3, 1); 
            will-change: transform;
        }
        .glass-bubble::after {
            content: '';
            position: absolute;
            top: 12%;
            left: 15%;
            width: 25%;
            height: 25%;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 50%;
            transform: rotate(-30deg);
        }
        
        /* Posisi Gelembung */
        .gb1 { width: 130px; height: 130px; top: 8%; left: -45px; }
        .gb2 { width: 170px; height: 170px; top: 35%; left: -55px; }
        .gb3 { width: 110px; height: 110px; top: 62%; left: -30px; }
        .gb4 { width: 140px; height: 140px; bottom: 5%; left: -40px; }

        .gb5 { width: 150px; height: 150px; top: 12%; right: -40px; }
        .gb6 { width: 100px; height: 100px; top: 40%; right: -25px; }
        .gb7 { width: 190px; height: 190px; bottom: 25%; right: -60px; }
        .gb8 { width: 120px; height: 120px; bottom: 2%; right: -35px; }

        /* Kilau Bintang Emas Segi Empat */
        .gold-sparkle {
            position: absolute;
            background: #f4c430;
            clip-path: polygon(50% 0%, 61% 39%, 100% 50%, 61% 61%, 50% 100%, 39% 61%, 0% 50%, 39% 39%);
            transition: transform 0.3s cubic-bezier(0.1, 0.8, 0.3, 1);
            will-change: transform;
        }
        
        /* Animasi Bintang Kiri */
        .sp1 { width: 32px; height: 32px; top: 5%; left: 12%; animation: sparklePulse 4s ease-in-out infinite; }
        .sp2 { width: 16px; height: 16px; top: 15%; left: 7%; animation: sparklePulse 3s ease-in-out infinite 0.5s; }
        .sp3 { width: 22px; height: 22px; top: 28%; left: 10%; animation: sparklePulse 5s ease-in-out infinite 1s; }
        .sp4 { width: 18px; height: 18px; top: 48%; left: 6%; animation: sparklePulse 3.5s ease-in-out infinite 0.2s; }
        .sp5 { width: 26px; height: 26px; bottom: 35%; left: 9%; animation: sparklePulse 4.2s ease-in-out infinite 1.5s; }
        .sp6 { width: 14px; height: 14px; bottom: 20%; left: 5%; animation: sparklePulse 3s ease-in-out infinite 0.8s; }
        .sp7 { width: 24px; height: 24px; bottom: 6%; left: 11%; animation: sparklePulse 4.8s ease-in-out infinite 0.4s; }
        
        /* Animasi Bintang Kanan */
        .sp8 { width: 28px; height: 28px; top: 7%; right: 11%; animation: sparklePulse 4.5s ease-in-out infinite; }
        .sp9 { width: 16px; height: 16px; top: 22%; right: 5%; animation: sparklePulse 3.2s ease-in-out infinite 0.7s; }
        .sp10 { width: 24px; height: 24px; top: 35%; right: 9%; animation: sparklePulse 5s ease-in-out infinite 0.3s; }
        .sp11 { width: 18px; height: 18px; bottom: 50%; right: 12%; animation: sparklePulse 3.8s ease-in-out infinite 1.1s; }
        .sp12 { width: 22px; height: 22px; bottom: 35%; right: 6%; animation: sparklePulse 4.3s ease-in-out infinite 0.6s; }
        .sp13 { width: 15px; height: 15px; bottom: 22%; right: 10%; animation: sparklePulse 3.4s ease-in-out infinite 1.3s; }
        .sp14 { width: 25px; height: 25px; bottom: 10%; right: 4%; animation: sparklePulse 4.7s ease-in-out infinite 0.2s; }
        .sp15 { width: 16px; height: 16px; bottom: 2%; right: 13%; animation: sparklePulse 3.1s ease-in-out infinite 0.9s; }

        /* --------------------------------------------------
           NAVBAR HEADER
           -------------------------------------------------- */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 8%;
            background: #ffffff;
            border-bottom: 1px solid #f2e9cf;
            position: relative;
            z-index: 100;
        }
        .logo { font-size: 24px; font-weight: 700; color: #d4a017; }
        .nav-links { display: flex; align-items: center; gap: 24px; }
        .nav-links a { color: #333; text-decoration: none; font-size: 13.5px; font-weight: 600; }
        .nav-links a:hover { color: #d4a017; }
        .btn-logout { display: flex; align-items: center; gap: 6px; color: #333; text-decoration: none; font-weight: 600; }
        .icon-circle-user { width: 22px; height: 22px; background: #d4a017; border-radius: 50%; color: white; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; }

        /* MAIN APP WRAPPER */
        .main-wrapper {
            max-width: 960px;
            margin: 30px auto 60px;
            padding: 0 15px;
            position: relative;
            z-index: 10;
        }

        /* CARD INFO PRODUK */
        .card-produk {
            background: #ffffff;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 24px rgba(212,160,23,0.04);
            display: flex;
            gap: 30px;
            margin-bottom: 24px;
            border: 1px solid rgba(242, 233, 207, 0.7);
        }
        .gallery-container { display: flex; gap: 12px; width: 52%; }
        .photo-main { width: 68%; height: 290px; object-fit: cover; border-radius: 12px; border: 1px solid #d4a017; }
        .photo-thumbs { display: flex; flex-direction: column; gap: 10px; width: 32%; }
        .photo-thumbs img { width: 100%; height: 90px; object-fit: cover; border-radius: 10px; border: 1px solid #f2e9cf; }
        .info-container { width: 48%; display: flex; flex-direction: column; justify-content: center; padding-left: 10px; }
        .info-container h2 { margin: 0 0 6px 0; font-size: 34px; color: #1a1a1a; font-weight: 700; }
        .gold-line-divider { display: flex; align-items: center; width: 240px; margin-bottom: 24px; }
        .gold-line-divider::before { content: ''; flex: 1; height: 2px; background: #e2b63e; }
        .gold-line-divider::after { content: '◆'; color: #cf971c; font-size: 11px; margin-left: -2px; }
        .harga-tag { color: #d4a017; font-size: 30px; font-weight: 700; margin-bottom: 20px; }
        .info-container p { margin: 12px 0; font-size: 14px; color: #333; display: flex; align-items: center; gap: 12px; }
        .bullet-check { width: 18px; height: 18px; background: #fff7db; color: #cf971c; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; font-weight: bold; }

        /* CARD FORMULIR PEMESANAN */
        .card-form-booking {
            background: #ffffff;
            border-radius: 16px;
            padding: 35px 40px;
            box-shadow: 0 4px 24px rgba(212,160,23,0.04);
            border: 1px solid rgba(242, 233, 207, 0.7);
            margin-bottom: 24px;
        }
        .title-form-box { text-align: center; margin: 0 0 35px 0; }
        .title-form-box h3 { font-size: 22px; font-weight: 700; color: #1a1a1a; margin: 0 0 6px 0; }
        .title-form-box::after { content: ''; display: block; width: 50px; height: 2px; background: #e2b63e; margin: 0 auto; }
        .row-inputs { display: flex; gap: 30px; margin-bottom: 18px; }
        .group-inputs { flex: 1; display: flex; flex-direction: column; }
        .group-full-inputs { width: 100%; display: flex; flex-direction: column; margin-bottom: 25px; }
        label { font-size: 13px; font-weight: 600; color: #333; margin-bottom: 8px; }
        input[type="date"], select, textarea { padding: 13px 16px; background: #fcfcfc; border: 1px solid #e5dfc9; border-radius: 8px; font-size: 14px; color: #444; box-sizing: border-box; outline: none; }
        input[type="date"]:focus, select:focus, textarea:focus { border-color: #cf971c; }
        .upload-file-container { background: #fcfcfc; border: 1px solid #e5dfc9; border-radius: 8px; padding: 8px 12px; display: flex; align-items: center; box-sizing: border-box; height: 47px; }
        .info-rekening-box { background: #fffdf5; border: 1px solid #f2e4b6; padding: 15px; border-radius: 8px; font-size: 13px; color: #555; margin-top: -5px; margin-bottom: 20px; line-height: 1.6; }
        
        .submit-btn-gold {
            width: 100%; padding: 15px; background: linear-gradient(to right, #cf971c, #ba8311); color: white; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; position: relative; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 14px rgba(186, 131, 17, 0.15); transition: all 0.2s ease;
        }
        .submit-btn-gold span { position: absolute; right: 25px; font-size: 16px; transition: transform 0.2s ease; }
        .submit-btn-gold:hover { opacity: 0.95; box-shadow: 0 6px 20px rgba(186, 131, 17, 0.25); }
        .submit-btn-gold:hover span { transform: translateX(4px); }

        /* FOOTER KEUNGGULAN */
        .cards-footer-features { background: #ffffff; border-radius: 12px; padding: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.01); border: 1px solid rgba(242, 233, 207, 0.7); display: flex; justify-content: space-around; align-items: center; }
        .item-feat { display: flex; align-items: center; gap: 14px; }
        .icon-feat { font-size: 26px; color: #cf971c; }
        .text-feat h4 { margin: 0; font-size: 13px; font-weight: 700; color: #1a1a1a; }
        .text-feat p { margin: 3px 0 0 0; font-size: 11px; color: #777; }
        .divider-line-vertical { width: 1px; height: 35px; background: #ebdcb9; }
    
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

    <div class="bg-decorations">
        <div class="glass-bubble gb1" data-speed="25"></div>
        <div class="glass-bubble gb2" data-speed="-35"></div>
        <div class="glass-bubble gb3" data-speed="30"></div>
        <div class="glass-bubble gb4" data-speed="-20"></div>
        <div class="gold-sparkle sp1" data-speed="15"></div>
        <div class="gold-sparkle sp2" data-speed="20"></div>
        <div class="gold-sparkle sp3" data-speed="-15"></div>
        <div class="gold-sparkle sp4" data-speed="12"></div>
        <div class="gold-sparkle sp5" data-speed="-18"></div>
        <div class="gold-sparkle sp6" data-speed="25"></div>
        <div class="gold-sparkle sp7" data-speed="-12"></div>
        
        <div class="glass-bubble gb5" data-speed="-30"></div>
        <div class="glass-bubble gb6" data-speed="40"></div>
        <div class="glass-bubble gb7" data-speed="-20"></div>
        <div class="glass-bubble gb8" data-speed="35"></div>
        <div class="gold-sparkle sp8" data-speed="18"></div>
        <div class="gold-sparkle sp9" data-speed="-22"></div>
        <div class="gold-sparkle sp10" data-speed="25"></div>
        <div class="gold-sparkle sp11" data-speed="-14"></div>
        <div class="gold-sparkle sp12" data-speed="22"></div>
        <div class="gold-sparkle sp13" data-speed="-28"></div>
        <div class="gold-sparkle sp14" data-speed="16"></div>
        <div class="gold-sparkle sp15" data-speed="-19"></div>
    </div>

    <div class="navbar">
        <div class="logo">H7 Studio</div>
        <div class="nav-links">
            <a href="booking_saya.php">Booking Saya</a>
            <a href="index.php">Booking</a>
            <a href="logout.php" class="btn-logout">
                <span class="icon-circle-user">👤</span> Logout
            </a>
        </div>
    </div>

    <div class="main-wrapper">

        <div class="card-produk">
            <div class="gallery-container">
                <img src="<?php echo $gambar; ?>" class="photo-main" alt="Main Product File">
                <div class="photo-thumbs">
                    <img src="<?php echo $gambar; ?>" alt="Thumb 1">
                    <img src="<?php echo $gambar; ?>" alt="Thumb 2">
                    <img src="<?php echo $gambar; ?>" alt="Thumb 3">
                </div>
            </div>

            <div class="info-container">
                <h2><?php echo $nama_paket; ?></h2>
                <div class="gold-line-divider"></div>
                <div class="harga-tag">Rp <?php echo $harga; ?></div>

                <?php foreach($fitur as $f) { ?>
                    <p><span class="bullet-check">✓</span> <?php echo $f; ?></p>
                <?php } ?>
            </div>
        </div>

        <div class="card-form-booking">
            <div class="title-form-box">
                <h3>Formulir Pemesanan</h3>
            </div>

<form action="" method="POST" enctype="multipart/form-data">
                <div class="row-inputs">
                    <div class="group-inputs">
                        <label>Tanggal Booking</label>
                        <input type="date" name="tanggal" id="tanggal" required>
                    </div>
                    <div class="group-inputs">
                        <label>Jam Booking</label>
                        <select name="jam" id="jam" required>
                            <option value="">Pilih jam booking</option>
                        </select>
                    </div>
                </div>

                <div class="row-inputs">
                    <div class="group-inputs">
                        <label>Metode Pembayaran</label>
                        <select name="metode" id="metode" required>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer BCA">Transfer BCA</option>
                            <option value="Transfer BRI">Transfer BRI</option>
                            <option value="Transfer Mandiri">Transfer Mandiri</option>
                            <option value="DANA">DANA</option>
                            <option value="OVO">OVO</option>
                            <option value="GoPay">GoPay</option>
                        </select>
                    </div>
                    <div class="group-inputs">
                        <label>Bukti Transfer DP</label>
                        <div class="upload-file-container">
                            <input type="file" name="bukti" required style="font-size: 13px; cursor: pointer; width:100%;">
                        </div>
                    </div>
                </div>

                <div class="info-rekening-box" id="infoPembayaran">
                    Pilih metode pembayaran terlebih dahulu untuk melihat nomor rekening.
                </div>

                <div class="group-full-inputs">
                    <label>Catatan (Opsional)</label>
                    <textarea name="catatan" rows="3" placeholder="Tulis catatan tambahan (jika ada)..."></textarea>
                </div>

                <button type="submit" name="booking" class="submit-btn-gold">
                    Konfirmasi & Booking Sekarang <span>➔</span>
                </button>
            </form>
        </div>

        <div class="cards-footer-features">
            <div class="item-feat">
                <span class="icon-feat">📷</span>
                <div class="text-feat">
                    <h4>Hasil Foto Berkualitas</h4>
                    <p>Dengan kamera profesional</p>
                </div>
            </div>
            <div class="divider-line-vertical"></div>
            <div class="item-feat">
                <span class="icon-feat">🪄</span>
                <div class="text-feat">
                    <h4>Edit Foto Premium</h4>
                    <p>Editing detail & natural</p>
                </div>
            <div class="divider-line-vertical"></div>
            <div class="item-feat">
                <span class="icon-feat">🕒</span>
                <div class="text-feat">
                    <h4>Fast Respon</h4>
                    <p>Admin siap membantu</p>
                </div>
            </div>
        </div>

    </div>

    <script>
    // 🚀 PERBAIKAN: Fungsi gerak responsif murni tanpa bentrokan CSS Keyframes
    document.addEventListener("mousemove", function(e) {
        const items = document.querySelectorAll(".glass-bubble, .gold-sparkle");
        
        // Dapatkan rasio koordinat pergerakan kursor di layar
        const x = (e.clientX - window.innerWidth / 2) / 30;
        const y = (e.clientY - window.innerHeight / 2) / 30;

        items.forEach(item => {
            const speed = item.getAttribute("data-speed") || 10;
            
            // Hitung kalkulasi pemindahan posisi objek
            const moveX = (x * speed) / 10;
            const moveY = (y * speed) / 10;

            // Gunakan inline style CSS transform translate agar eksekusinya instan & lancar
            item.style.transform = `translate(${moveX}px, ${moveY}px)`;
        });
    });

    // AJAX Cek Jam Booking
    document.getElementById('tanggal').addEventListener('change', function(){
        let tanggal = this.value;
        fetch('cek_jam.php?tanggal=' + tanggal)
        .then(response => response.text())
        .then(data => {
            document.getElementById('jam').innerHTML = data;
        });
    });

    // Info Rekening Otomatis
    document.getElementById('metode').addEventListener('change', function(){
        let box = document.getElementById('infoPembayaran');
        switch(this.value){
            case 'QRIS':
                box.innerHTML = `<b>Pembayaran QRIS</b><br><img src="img/qris.jpg" width="150" style="margin-top:10px; border-radius:6px;"><br>Silakan scan QRIS di atas lalu upload file bukti pembayarannya.`;
                break;
            case 'Transfer BCA':
                box.innerHTML = `<b>Transfer Bank BCA</b><br>No. Rekening: <b>1234567890</b><br>Atas Nama: <b>Andrio Simatupang</b>`;
                break;
            case 'Transfer BRI':
                box.innerHTML = `<b>Transfer Bank BRI</b><br>No. Rekening: <b>1234567890</b><br>Atas Nama: <b>Andrio Simatupang</b>`;
                break;
            case 'Transfer Mandiri':
                box.innerHTML = `<b>Transfer Bank Mandiri</b><br>No. Rekening: <b>1234567890</b><br>Atas Nama: <b>Andrio Simatupang</b>`;
                break;
            case 'DANA':
                box.innerHTML = `<b>E-Wallet DANA</b><br>Nomor Akun: <b>081234567890</b><br>Atas Nama: <b>Andrio Simatupang</b>`;
                break;
            case 'OVO':
                box.innerHTML = `<b>E-Wallet OVO</b><br>Nomor Akun: <b>081234567890</b><br>Atas Nama: <b>Andrio Simatupang</b>`;
                break;
            case 'GoPay':
                box.innerHTML = `<b>E-Wallet GoPay</b><br>Nomor Akun: <b>081234567890</b><br>Atas Nama: <b>Andrio Simatupang</b>`;
                break;
        }
    });
    </script>
</body>
</html>