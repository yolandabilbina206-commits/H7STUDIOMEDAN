 <?php

session_start();

include 'koneksi.php';


if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $password = $_POST['password'];


    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");

    $data = mysqli_fetch_array($query);

   

    if($data){

        $_SESSION['status'] = "login";

        $_SESSION['id_user'] = $data['id_user'];

        $_SESSION['nama'] = $data['nama'];

        $_SESSION['role'] = $data['role'];


        if($data['role'] == "admin"){

            header("Location: admin/dashboard.php");

        } else {

            header("Location: index.php");

        }

        exit();

    } else {

        $error = "Email atau password salah!";

    }

}

?>


<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Login - H7 Studio</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>

        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins', sans-serif; }

        body { min-height:100vh; display:flex; justify-content:center; align-items:center; background: linear-gradient(135deg, #fdfbf7, #f3ede0); position: relative; overflow: hidden; }


        /* BUBBLES & CIRCLES */

        @keyframes float { 0% { transform: translateY(0px) rotate(0deg) scale(1); } 50% { transform: translateY(-30px) rotate(15deg) scale(1.1); } 100% { transform: translateY(0px) rotate(0deg) scale(1); } }

        .bubble { position: absolute; border-radius: 50%; background: radial-gradient(circle, rgba(255,255,255,0.8), rgba(255,236,179,0.3)); z-index: 1; animation: float 6s infinite ease-in-out; }

        .b1 { width: 300px; height: 300px; top: -50px; left: -50px; }

        .b2 { width: 200px; height: 200px; bottom: 50px; left: 100px; animation-delay: 2s; }

        .b3 { width: 150px; height: 150px; top: 100px; right: 50px; animation-delay: 4s; }

        .b4 { width: 250px; height: 250px; bottom: -50px; right: -50px; }


        /* CARD LOGIN */

        .login-box { width: 450px; background: rgba(255, 255, 255, 0.4); backdrop-filter: blur(20px); padding: 50px; border-radius: 30px; border: 1px solid rgba(255, 255, 255, 0.5); box-shadow: 0 20px 50px rgba(0,0,0,0.1); text-align: center; z-index: 10; position: relative; animation: fadeUp 1s ease; }

        .login-box::before { content:''; position:absolute; inset:-4px; border-radius:35px; background:linear-gradient(45deg, rgba(255,215,0,.4), rgba(255,255,255,.1), rgba(255,215,0,.4)); filter:blur(20px); z-index:-1; }

       

        .logo { font-family: 'Playfair Display', serif; font-size: 36px; color: #b8860b; margin-bottom: 10px; }

        .sub-logo { font-size: 14px; color: #b8860b; margin-bottom: 25px; }


        /* INPUT GROUPS */

        .input-group { margin-bottom: 20px; position: relative; }

        .input-group i.left-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #b8860b; font-size: 16px; }

       

        input { width: 100%; padding: 15px 45px; border-radius: 15px; border: 1px solid #d4a017; background: rgba(255,255,255,0.5); outline: none; transition: 0.3s; }

        input:focus { background: #fff; transform: scale(1.02); }

       

        /* HATI DI UJUNG KANAN */

        .toggle-heart { position: absolute; right: 20px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #e74c3c; font-size: 18px; transition: 0.3s; }

       

        .login-btn { width: 100%; padding: 15px; border: none; border-radius: 15px; background: #c59210; color: white; font-weight: 600; cursor: pointer; transition: 0.3s; }

        .login-btn:hover { background: #a67a0d; }


        /* SPARKLES */

        @keyframes twinkle { 0%,100%{ opacity:.2; transform:scale(.7); } 50%{ opacity:1; transform:scale(1.5); } }

        .sparkle { position:absolute; width:8px; height:8px; background:#ffd700; border-radius:50%; z-index:2; animation:twinkle 2s infinite; box-shadow: 0 0 10px #ffd700, 0 0 20px #ffd700; }

       

        @keyframes fadeUp { from{ opacity:0; transform:translateY(50px); } to{ opacity:1; transform:translateY(0); } }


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


    <div class="bubble b1"></div><div class="bubble b2"></div><div class="bubble b3"></div><div class="bubble b4"></div>

    <div class="sparkle" style="top:15%; left:10%;"></div>

    <div class="sparkle" style="top:25%; right:15%; animation-delay:.5s;"></div>

    <div class="sparkle" style="top:70%; left:20%; animation-delay:1s;"></div>

    <div class="sparkle" style="bottom:20%; right:10%; animation-delay:1.5s;"></div>


    <div class="login-box">

        <div class="logo">H7 Studio</div>

        <p class="sub-logo">✨ Abadikan Momen Terbaikmu ✨</p>


        <form method="POST">

            <?php if(isset($error)) echo "<p style='color:#e74c3c; font-size:12px; margin-bottom:10px;'>$error</p>"; ?>

           

            <div class="input-group">

                <i class="fas fa-user left-icon"></i>

                <input type="email" name="email" placeholder="Email Anda" required>

            </div>

           

            <div class="input-group">

                <i class="fas fa-lock left-icon"></i>

                <input type="password" name="password" id="password" placeholder="Password" required>

                <i class="fas fa-heart toggle-heart" id="heartIcon" onclick="togglePass()"></i>

            </div>

           

            <button type="submit" name="login" class="login-btn">Login Sekarang</button>

            <p style="margin-top:15px; font-size: 13px;">Belum punya akun? <a href="register.php" style="color:#b8860b;">Daftar di sini</a></p>

        </form>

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

<meta name="viewport" content="width=device-width, initial-scale=1.0">
</body>

</html> 