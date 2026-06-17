<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>H7 Studio</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #fffdf8, #fbf8f0, #f5ebd6);
            color: #333;
            overflow-x: hidden;
            min-height: 100vh;
            position: relative;
        }

        /* BACKGROUND GLOW MEWAH */
        body::before {
            content: '';
            position: fixed;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,224,130,0.4) 0%, rgba(255,253,248,0) 70%);
            top: -100px;
            left: -100px;
            z-index: -2;
        }

        body::after {
            content: '';
            position: fixed;
            width: 550px;
            height: 550px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,236,179,0.4) 0%, rgba(255,253,248,0) 70%);
            bottom: -150px;
            right: -150px;
            z-index: -2;
        }

        /* NAVBAR STYLISH */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 8%;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(234, 217, 170, 0.4);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 26px;
            font-weight: 700;
            color: #c59210;
            letter-spacing: 0.5px;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .menu a {
            color: #555;
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            transition: .3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .menu a:hover {
            color: #d4a017;
        }

        /* HERO SECTION */
        .hero {
            text-align: center;
            padding: 90px 20px 50px;
            position: relative;
        }

        .hero h1 {
            font-size: 52px;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 15px;
            letter-spacing: -0.5px;
        }

        .hero p {
            color: #777;
            font-size: 16px;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 500;
            margin-bottom: 30px;
        }

        /* GLOBAL PREMIUM BUTTON */
        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(135deg, #e5b22d, #c59210);
            color: white;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(197, 146, 16, 0.2);
            transition: all .3s ease;
        }

        button:hover {
            background: linear-gradient(135deg, #f0c14b, #d4a017);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(197, 146, 16, 0.35);
        }

        .hero button {
            width: auto;
            padding: 14px 40px;
            font-size: 16px;
        }

        /* SECTION LAYOUT */
        .paket {
            padding: 50px 8% 60px;
        }

        .paket h2 {
            text-align: center;
            margin-bottom: 45px;
            font-size: 32px;
            font-weight: 700;
            color: #222;
            position: relative;
        }

        .paket h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: #d4a017;
            border-radius: 2px;
        }

        /* CARDS CONTAINER */
        .card-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        /* INDIVIDUAL PACK CARD */
        .card {
            width: 270px;
            padding: 35px 28px;
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid rgba(239, 226, 181, 0.5);
            box-shadow: 0 10px 35px rgba(212, 160, 23, 0.05);
            transition: all .3s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(197, 146, 16, 0.12);
            border-color: rgba(212, 160, 23, 0.5);
        }

        /* BADGE "BEST" UNTUK PAKET PLUS */
        .card.featured::before {
            content: 'BEST';
            position: absolute;
            top: 22px;
            right: -35px;
            background: linear-gradient(135deg, #e5b22d, #c59210);
            color: white;
            font-size: 11px;
            font-weight: bold;
            padding: 5px 40px;
            transform: rotate(45deg);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .card h3 {
            color: #c59210;
            margin: 0 0 10px 0;
            font-size: 20px;
            font-weight: 600;
        }

        .harga {
            font-size: 38px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 10px 0 25px 0;
            border-bottom: 1px solid #f5ebd6;
            padding-bottom: 15px;
        }

        .card-details {
            margin-bottom: 30px;
            flex-grow: 1;
        }

        .card p {
            color: #555;
            margin: 12px 0;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* IKON CENTANG EMAS */
        .card p::before {
            content: '✓';
            color: #c59210;
            font-weight: bold;
            font-size: 14px;
            background: rgba(255, 236, 179, 0.5);
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* LAYOUT LAYANAN LAINNYA (MENYAMPING HORIZONTAL) */
        .horizontal-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            width: 100%;
        }

        .card-horizontal {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid rgba(239, 226, 181, 0.5);
            padding: 25px 30px;
            display: flex;
            align-items: center;
            gap: 25px;
            width: 450px;
            box-shadow: 0 10px 35px rgba(212, 160, 23, 0.05);
            transition: all .3s ease;
        }

        .card-horizontal:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(197, 146, 16, 0.1);
            border-color: rgba(212, 160, 23, 0.4);
        }

        /* LINGKARAN IKON LAYANAN */
        .service-icon {
            width: 65px;
            height: 65px;
            background: #fff9e6;
            border: 1px solid #ffe082;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            flex-shrink: 0;
        }

        .service-info {
            flex-grow: 1;
        }

        .service-info h3 {
            margin: 0 0 4px 0;
            font-size: 18px;
            color: #1a1a1a;
        }

        .service-info .sub-harga {
            color: #c59210;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .service-info p {
            margin: 3px 0;
            color: #666;
            font-size: 13px;
        }

        .card-horizontal button {
            width: auto;
            padding: 10px 22px;
            font-size: 14px;
        }

        /* ===================================================
           ✨ SPARKLES (BINTANG TETAP BERKILAU)
           =================================================== */
        .sparkle-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            overflow: hidden;
        }

        .sparkle {
            position: absolute;
            background: #ffd54f;
            clip-path: polygon(50% 0%, 61% 39%, 100% 50%, 61% 61%, 50% 100%, 39% 61%, 0% 50%, 39% 39%);
            animation: blink 1.5s infinite ease-in-out;
            opacity: 0;
        }

        .s1 { width: 22px; height: 22px; top: 15%; left: 8%; animation-delay: 0s; }
        .s2 { width: 28px; height: 28px; top: 12%; left: 24%; animation-delay: 0.3s; }
        .s3 { width: 20px; height: 20px; top: 35%; left: 5%; animation-delay: 0.1s; }
        .s4 { width: 26px; height: 26px; top: 25%; left: 88%; animation-delay: 0.4s; }
        .s5 { width: 22px; height: 22px; top: 48%; left: 93%; animation-delay: 0.2s; }
        .s6 { width: 32px; height: 32px; top: 62%; left: 14%; animation-delay: 0.5s; }
        .s7 { width: 20px; height: 20px; top: 78%; left: 4%; animation-delay: 0.2s; }
        .s8 { width: 24px; height: 24px; top: 82%; left: 45%; animation-delay: 0.6s; }
        .s9 { width: 28px; height: 28px; top: 68%; left: 80%; animation-delay: 0.1s; }
        .s10 { width: 22px; height: 22px; top: 90%; left: 90%; animation-delay: 0.3s; }
        .s11 { width: 26px; height: 26px; top: 5%; left: 50%; animation-delay: 0.7s; }
        .s12 { width: 18px; height: 18px; top: 55%; left: 40%; animation-delay: 0.2s; }
        .s13 { width: 24px; height: 24px; top: 30%; left: 70%; animation-delay: 0.5s; }
        .s14 { width: 28px; height: 28px; top: 75%; left: 28%; animation-delay: 0.4s; }
        .s15 { width: 20px; height: 20px; top: 45%; left: 58%; animation-delay: 0.1s; }

        @keyframes blink {
            0%, 100% { opacity: 0; transform: scale(0.4); }
            50% { opacity: 0.95; transform: scale(1.2); }
        }

        /* ===================================================
           📸 FOTO ELEMEN (UKURAN JAUH LEBIH BESAR & IKON BARU)
           =================================================== */
        .photo-element {
            position: fixed;
            z-index: -1;
            pointer-events: none;
            color: #c59210; 
            opacity: 0;
            font-weight: bold;
            text-shadow: 0 0 12px rgba(255, 255, 255, 0.9), 0 3px 6px rgba(197, 146, 16, 0.4);
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Ukuran font dinaikkan drastis (kisaran 50px - 65px) agar lebih mantap kelihatan */
        .p1 { font-size: 55px; left: 6%; top: 100%; animation: naikFoto 7s linear infinite; animation-delay: 0s; }
        .p2 { font-size: 65px; left: 84%; top: 100%; animation: naikFoto 9s linear infinite; animation-delay: 1s; }
        .p3 { font-size: 50px; left: 46%; top: 100%; animation: naikFoto 6s linear infinite; animation-delay: 0.5s; }
        .p4 { font-size: 58px; left: 19%; top: 100%; animation: naikFoto 8s linear infinite; animation-delay: 2s; }
        .p5 { font-size: 62px; left: 72%; top: 100%; animation: naikFoto 10s linear infinite; animation-delay: 1.5s; }
        .p6 { font-size: 48px; left: 34%; top: 100%; animation: naikFoto 6.5s linear infinite; animation-delay: 2.5s; }
        .p7 { font-size: 64px; left: 59%; top: 100%; animation: naikFoto 7.5s linear infinite; animation-delay: 0.8s; }
        .p8 { font-size: 52px; left: 11%; top: 100%; animation: naikFoto 8.5s linear infinite; animation-delay: 3.5s; }
        .p9 { font-size: 65px; left: 81%; top: 100%; animation: naikFoto 7s linear infinite; animation-delay: 4s; }
        .p10 { font-size: 50px; left: 40%; top: 100%; animation: naikFoto 8s linear infinite; animation-delay: 1.2s; }

        @keyframes naikFoto {
            from { transform: translateY(0) rotate(0deg); opacity: 0; }
            10% { opacity: 0.70; } /* Sedikit dipertebal lagi tingkat kejelasannya */
            90% { opacity: 0.70; }
            to { transform: translateY(-120vh) rotate(85deg); opacity: 0; }
        }
    
    /* CONTAINER UTAMA */
.luxury-hanging-container {
    position: relative;
    display: inline-block;
    margin: 50px auto 30px;
    z-index: 10;
    transform-origin: top center;
    /* Ayunan anggun otomatis */
    animation: luxuryAutoSwing 3.5s ease-in-out infinite alternate;
}

/* PAKU EMAS BESAR */
.luxury-nail {
    width: 14px;
    height: 14px;
    background: radial-gradient(circle at 30% 30%, #f9d976, #b8860b);
    border: 1px solid #996f07;
    border-radius: 50%;
    margin: 0 auto;
    position: relative;
    z-index: 5;
    box-shadow: 0 3px 5px rgba(0,0,0,0.4);
}

/* TALI RANTAI EMAS ELEGAN */
.luxury-strings {
    position: absolute;
    top: 7px;
    left: 50%;
    transform: translateX(-50%);
    width: 220px; /* Lebar bentangan tali disesuaikan papan baru */
    height: 45px;
    border-left: 3px dotted #cf971c; /* Efek ulir rantai emas */
    border-right: 3px dotted #cf971c;
    z-index: 1;
}

/* WRAPPER PAPAN & RING PENGAIT */
.luxury-board-wrapper {
    position: relative;
    margin-top: 40px; /* Jarak dari paku */
}

/* RING PENGAIT LOGAM (IRON HOOK) */
.iron-hook {
    position: absolute;
    top: -12px;
    width: 14px;
    height: 14px;
    border: 3px solid #b8860b;
    border-radius: 50%;
    background: transparent;
    z-index: 4;
}
.hook-left { left: 25px; }
.hook-right { right: 25px; }

/* PAPAN KAYU EMAS LUXURY (UKURAN BESAR) */
.luxury-board {
    display: block;
    padding: 22px 65px; /* Jauh lebih besar dan lapang */
    background: linear-gradient(135deg, #dfac24 0%, #b8860b 50%, #996f07 100%);
    color: #ffffff !important;
    text-decoration: none;
    font-size: 19px; /* Ukuran teks dinaikkan agar tegas */
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    border-radius: 6px;
    box-shadow: 
        0 10px 0 #735303, /* Ketebalan kayu 3D bawah */
        0 20px 35px rgba(115, 83, 3, 0.35); /* Bayangan jatuh mewah */
    position: relative;
    z-index: 2;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    cursor: pointer;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

/* BINGKAI EMAS DALAM (DOUBLE FRAME EFFECT) */
.inner-frame {
    display: block;
    border: 2px dashed rgba(255, 255, 255, 0.7); /* Bingkai putus-putus mewah di dalam */
    padding: 6px 20px;
    border-radius: 4px;
    position: relative;
}

/* EFEK KILAUAN KACA (GLOSSY OVERLAY) */
.luxury-board::before {
    content: '';
    position: absolute;
    top: 0; left: 0; width: 100%; height: 50%;
    background: rgba(255, 255, 255, 0.12); /* Efek pantulan cahaya di separuh papan */
    pointer-events: none;
    border-radius: 4px 4px 0 0;
}

/* --------------------------------------------------
   🎭 INTERAKSI MOUSE (HOVER EFFECT)
   -------------------------------------------------- */
/* Ayunan makin berasa pas didekati mouse */
.luxury-hanging-container:hover {
    animation: luxuryUserSwing 1.4s ease-in-out infinite alternate;
}

/* Efek papan terangkat dan makin bersinar */
.luxury-hanging-container:hover .luxury-board {
    background: linear-gradient(135deg, #f3c239 0%, #cf971c 50%, #b8860b 100%);
    box-shadow: 
        0 10px 0 #8c6504, 
        0 25px 45px rgba(115, 83, 3, 0.5);
    transform: scale(1.03); /* Sedikit membesar halus */
}

/* --------------------------------------------------
   🎬 ANIMASI AYUNAN (KEYFRAMES)
   -------------------------------------------------- */
/* Goyang pelan bawaan (Sangat Anggun) */
@keyframes luxuryAutoSwing {
    0% { transform: rotate(-2.5deg); }
    100% { transform: rotate(2.5deg); }
}

/* Goyang interaktif pas di-hover */
@keyframes luxuryUserSwing {
    0% { transform: rotate(-6deg); }
    100% { transform: rotate(6deg); }
}
/* CONTAINER UTAMA - Dibuat lebih stabil */
.luxury-hanging-container {
    position: relative;
    display: inline-block;
    margin: 60px auto 40px;
    z-index: 10;
    transition: transform 0.3s ease;
}

/* PAKU LUXURY - Efek Diamond Cut */
.luxury-nail {
    width: 18px;
    height: 18px;
    background: linear-gradient(135deg, #fff9c4, #fbc02d, #f57f17);
    border: 1px solid #795548;
    border-radius: 50%;
    margin: 0 auto;
    position: relative;
    z-index: 5;
    box-shadow: 0 4px 6px rgba(0,0,0,0.3), inset 0 -2px 2px rgba(255,255,255,0.4);
}

/* RANTAI EMAS ELEGAN */
.luxury-strings {
    position: absolute;
    top: 9px;
    left: 50%;
    transform: translateX(-50%);
    width: 240px;
    height: 60px;
    border-left: 4px double #d4af37;
    border-right: 4px double #d4af37;
    z-index: 1;
}

/* PAPAN EMAS ROYAL - Konsep "Polished Gold" */
.luxury-board {
    display: block;
    padding: 28px 75px;
    background: linear-gradient(to bottom, #f7ef8a, #d4af37, #967417);
    color: #4a3500 !important; /* Warna teks gelap agar kontras */
    text-decoration: none;
    font-size: 22px; /* Lebih besar & berwibawa */
    font-weight: 900;
    letter-spacing: 3px;
    text-transform: uppercase;
    border-radius: 8px;
    border: 1px solid #fffdf5;
    
    /* Efek 3D yang sangat tebal */
    box-shadow: 
        0 15px 0 #735303, 
        0 20px 40px rgba(0,0,0,0.4),
        inset 0 2px 2px rgba(255,255,255,0.5);
    
    position: relative;
    z-index: 2;
    transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    text-shadow: 0 1px 1px rgba(255,255,255,0.3);
}

/* EFEK UKIRAN PADA TEKS */
.luxury-board::after {
    content: '';
    position: absolute;
    top: 5px; left: 5px; right: 5px; bottom: 5px;
    border: 1px solid rgba(139, 69, 19, 0.2);
    pointer-events: none;
}

/* HOVER EFFECT - Papan terasa "bergetar" mewah */
.luxury-hanging-container:hover .luxury-board {
    background: linear-gradient(to bottom, #fff8a6, #eec350, #b5891e);
    transform: translateY(10px); /* Papan seolah turun karena beban */
    box-shadow: 
        0 5px 0 #735303, 
        0 10px 20px rgba(0,0,0,0.3);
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

    <!-- CONTAINER SPARKLES -->
    <div class="sparkle-container">
        <div class="sparkle s1"></div>
        <div class="sparkle s2"></div>
        <div class="sparkle s3"></div>
        <div class="sparkle s4"></div>
        <div class="sparkle s5"></div>
        <div class="sparkle s6"></div>
        <div class="sparkle s7"></div>
        <div class="sparkle s8"></div>
        <div class="sparkle s9"></div>
        <div class="sparkle s10"></div>
        <div class="sparkle s11"></div>
        <div class="sparkle s12"></div>
        <div class="sparkle s13"></div>
        <div class="sparkle s14"></div>
        <div class="sparkle s15"></div>
    </div>

    <!-- CONTAINER FOTO ELEMEN (Kaca pembesar diganti Flash ⚡ dan Kamera alternatif 📸) -->
    <div class="photo-element p1">📷</div>
    <div class="photo-element p2">🎞️</div>
    <div class="photo-element p3">⚡</div>
    <div class="photo-element p4">📸</div>
    <div class="photo-element p5">🎞️</div>
    <div class="photo-element p6">⚡</div>
    <div class="photo-element p7">📷</div>
    <div class="photo-element p8">🎞️</div>
    <div class="photo-element p9">📸</div>
    <div class="photo-element p10">⚡</div>

    <div class="navbar">
        <div class="logo">H7 Studio</div>
      <div class="menu">
    <?php if(isset($_SESSION['status'])){ ?>
        <a href="booking_saya.php">Booking Saya</a>
        <a href="#pilihan-paket">Booking</a>
        <a href="logout.php">
            <span style="font-size:16px;">👤</span> Logout
        </a>
            <?php } else { ?>
                <a href="login.php">Login</a>
                <a href="<?php echo isset($_SESSION['status']) ? 'booking_customer.php' : 'register.php'; ?>">Register</a>
            <?php } ?>
        </div>
    </div>

<div class="hero">
    <h1>Booking Studio Foto Online</h1>
    <p>Graduation • Prewedding • Indoor Studio</p>
    
    <!-- 🪧 PAPAN GANTUNGAN SUPER MEWAH & BESAR -->
    <div class="luxury-hanging-container">
        <div class="luxury-nail"></div>
        <div class="luxury-strings"></div>
        
        <div class="luxury-board-wrapper">
            <!-- Ring Pengait Besi Kanan-Kiri -->
            <div class="iron-hook hook-left"></div>
            <div class="iron-hook hook-right"></div>
            
            <!-- Papan Utama -->
            <a href="#pilihan-paket" class="luxury-board">
                <span class="inner-frame">
                    Booking Sekarang
                </span>
            </a>
        </div>
    </div>
</div>

<div class="paket" id="pilihan-paket">
        <h2>Paket Graduation</h2>
        <div class="card-container">

            <div class="card">
                <h3>Paket OK</h3>
                <div class="harga">350 RB</div>
                <div class="card-details">
                    <p>Total 5 orang</p>
                    <p>1 print semicanvas + frame 12"</p>
                    <p>Edit total 7 foto</p>
                    <p>All file via Gdrive</p>
                </div>
                <a href="<?php echo isset($_SESSION['status']) ? 'booking_customer.php?paket=ok' : 'register.php'; ?>">
                    <button>Booking</button>
                </a>
            </div>

            <div class="card featured">
                <h3>Paket Plus</h3>
                <div class="harga">600 RB</div>
                <div class="card-details">
                    <p>Total 8 orang</p>
                    <p>2 print 12" semicanvas</p>
                    <p>Edit total 10 foto</p>
                    <p>All file via Gdrive</p>
                </div>
                <a href="<?php echo isset($_SESSION['status']) ? 'booking_customer.php?paket=plus' : 'register.php'; ?>">
                    <button>Booking</button>
                </a>
            </div>

            <div class="card">
                <h3>Paket Big</h3>
                <div class="harga">900 RB</div>
                <div class="card-details">
                    <p>Total 12 orang</p>
                    <p>1 print frame 16"</p>
                    <p>Edit total 12 foto</p>
                    <p>All file via Gdrive</p>
                </div>
                <a href="<?php echo isset($_SESSION['status']) ? 'booking_customer.php?paket=big' : 'register.php'; ?>">
                    <button>Booking</button>
                </a>
            </div>

        </div>
    </div>

    <div class="paket" style="padding-top: 10px;">
        <h2>Layanan Lainnya</h2>
        <div class="horizontal-container">

            <div class="card-horizontal">
                <div class="service-icon">💍</div>
                <div class="service-info">
                    <h3>Prewedding</h3>
                    <div class="sub-harga">2 JT</div>
                    <p>• 2 sesi foto & include 2 kostum</p>
                    <p>• Sudah include MUA + Hairdo</p>
                    <p>• 10 edited photos & photographer pro</p>
                </div>
                <a href="<?php echo isset($_SESSION['status']) ? 'booking_customer.php?paket=prewedding' : 'register.php'; ?>">
                    <button>Booking</button>
                </a>
            </div>

            <div class="card-horizontal">
                <div class="service-icon">💝</div>
                <div class="service-info">
                    <h3>Indoor Couple</h3>
                    <div class="sub-harga">2 JT</div>
                    <p>• 3 sesi foto & 2 kostum + aksesoris</p>
                    <p>• Sudah include MUA + Hairdo</p>
                    <p>• All file via Google Drive</p>
                </div>
                <a href="<?php echo isset($_SESSION['status']) ? 'booking_customer.php?paket=indoor' : 'register.php'; ?>">
                    <button>Booking</button>
                </a>
            </div>

        </div>
    </div>

</body>
</html>