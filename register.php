<?php
include 'koneksi.php';

if(isset($_POST['register'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; // Disarankan untuk di-hash di project sebenarnya
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);

    mysqli_query($conn, "INSERT INTO users VALUES('', '$nama', '$email', '$password', 'customer', '$no_hp')");
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="id">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Sparkles -->
<div class="sparkle s1"></div>
<div class="sparkle s2"></div>
<div class="sparkle s3"></div>
<div class="sparkle s4"></div>
<div class="sparkle s5"></div>
<div class="sparkle s6"></div>

<!-- Floating Circles -->
<div class="circle c1"></div>
<div class="circle c2"></div>
<div class="circle c3"></div>

<head>
    <meta charset="UTF-8">
    <title>Daftar Akun - H7 Studio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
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
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins', sans-serif; }
        body { 
            min-height:100vh; display:flex; justify-content:center; align-items:center; 
            background: linear-gradient(135deg, #fdfbf7 0%, #f3ede0 100%); 
        }

        .reg-box {
            width: 400px;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            text-align: center;
        }

        .logo { font-size: 28px; font-weight: 700; color: #b8860b; margin-bottom: 25px; }
        
        .input-group { margin-bottom: 20px; position: relative; }
        input { 
            width: 100%; padding: 15px 45px; border-radius: 15px; border: 1px solid #e0d5c1; 
            background: rgba(255,255,255,0.6); outline: none; transition: 0.3s;
        }
        input:focus { border-color: #b8860b; background: #fff; box-shadow: 0 0 10px rgba(184,134,11,0.1); }
        
        /* Ikon-ikon */
        .input-group i.fa-user, 
        .input-group i.fa-envelope, 
        .input-group i.fa-lock, 
        .input-group i.fa-phone { 
            position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #b8860b; 
        }
        
        /* Hati Retak */
        .toggle-heart { 
            position: absolute; right: 18px; top: 50%; transform: translateY(-50%); 
            cursor: pointer; color: #e74c3c; font-size: 16px; 
            text-shadow: 0 0 8px rgba(231,76,60,0.3);
        }
        
        .reg-btn {
            width: 100%; padding: 15px; border: none; border-radius: 15px;
            background: #b8860b; color: white; cursor: pointer; margin-top: 10px;
            font-weight: 600; transition: 0.3s;
        }
        .reg-btn:hover { background: #966e09; box-shadow: 0 5px 15px rgba(184,134,11,0.3); transform: translateY(-2px); }
        
        .link { margin-top: 15px; font-size: 13px; color: #555; }
        .link a { color: #b8860b; text-decoration: none; font-weight: 600; }

        /* Animasi Card */
@keyframes fadeUp {
    from{
        opacity:0;
        transform:translateY(40px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.reg-box{
    animation:fadeUp 1s ease;
}

/* Sparkle */
@keyframes twinkle {
    0%,100%{
        opacity:0.2;
        transform:scale(0.8);
    }
    50%{
        opacity:1;
        transform:scale(1.4);
    }
}

.sparkle{
    position:absolute;
    width:8px;
    height:8px;
    background:#f4d03f;
    border-radius:50%;
    box-shadow:
        0 0 10px #f4d03f,
        0 0 20px #f4d03f,
        0 0 30px #f4d03f;
    animation:twinkle 2s infinite;
    z-index:2;
}

.s1{top:15%;left:10%;}
.s2{top:25%;right:15%;animation-delay:.5s;}
.s3{top:70%;left:20%;animation-delay:1s;}
.s4{bottom:20%;right:10%;animation-delay:1.5s;}
.s5{top:50%;left:5%;animation-delay:2s;}
.s6{top:40%;right:5%;animation-delay:2.5s;}

/* Floating Circle */
@keyframes floatCircle{
    0%{
        transform:translateY(0);
    }
    50%{
        transform:translateY(-40px);
    }
    100%{
        transform:translateY(0);
    }
}

.circle{
    position:absolute;
    border-radius:50%;
    backdrop-filter:blur(10px);
    background:rgba(255,255,255,0.15);
    border:1px solid rgba(255,255,255,0.4);
    z-index:1;
}

.c1{
    width:120px;
    height:120px;
    top:10%;
    right:8%;
    animation:floatCircle 8s infinite ease-in-out;
}

.c2{
    width:80px;
    height:80px;
    bottom:12%;
    left:10%;
    animation:floatCircle 6s infinite ease-in-out;
}

.c3{
    width:60px;
    height:60px;
    top:60%;
    right:20%;
    animation:floatCircle 7s infinite ease-in-out;
}

/* Glow sekitar card */
.reg-box{
    position:relative;
}

.reg-box::before{
    content:'';
    position:absolute;
    inset:-3px;
    border-radius:32px;
    background:linear-gradient(
        45deg,
        rgba(255,215,0,.4),
        rgba(255,255,255,.1),
        rgba(255,215,0,.4)
    );
    z-index:-1;
    filter:blur(15px);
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

    <div class="reg-box">
        <div class="logo">Daftar Akun</div>
        <form method="POST">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="nama" placeholder="Nama Lengkap" required>
            </div>
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <i class="fas fa-heart toggle-heart" id="heartIcon" onclick="togglePass()"></i>
            </div>
            <div class="input-group">
                <i class="fas fa-phone"></i>
                <input type="text" name="no_hp" placeholder="No HP" required>
            </div>
            
            <button type="submit" name="register" class="reg-btn">Register Sekarang</button>
        </form>
        <div class="link">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </div>
    </div>

    <script>
        function togglePass() {
            const pass = document.getElementById('password');
            const heart = document.getElementById('heartIcon');
            if (pass.type === "password") {
                pass.type = "text";
                heart.classList.remove('fa-heart');
                heart.classList.add('fa-heart-broken');
            } else {
                pass.type = "password";
                heart.classList.remove('fa-heart-broken');
                heart.classList.add('fa-heart');
            }
        }
    </script>
</body>
</html>