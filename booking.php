<?php

session_start();

if($_SESSION['status'] != "login"){

    header("Location: login.php");

}

include 'koneksi.php';

$data = mysqli_query($conn,
"SELECT * FROM booking");

?>

<!DOCTYPE html>
<html>
<head>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Booking</title>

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

        body{
            margin:0;
            font-family:Arial;
            background:#111;
            color:white;
        }

        .navbar{
            background:#1a1a1a;
            padding:20px 50px;

            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .logo{
            color:gold;
            font-size:25px;
            font-weight:bold;
        }

        .navbar a{
            color:white;
            text-decoration:none;
        }

        .container{
            padding:40px;
        }

        h2{
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:#1f1f1f;
        }

        th{
            background:gold;
            color:black;
            padding:15px;
        }

        td{
            padding:15px;
            border-bottom:1px solid #333;
            text-align:center;
        }

        tr:hover{
            background:#2a2a2a;
        }

    </style>

</head>
<body>

<div class="navbar">

    <div class="logo">
        H7 Studio Admin
    </div>

    <a href="logout.php">
        Logout
    </a>

</div>

<div class="container">

    <h2>Data Booking Customer</h2>

    <table>

        <tr>

            <th>No</th>
            <th>Paket</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Status</th>

        </tr>

        <?php
        $no = 1;

        while($d = mysqli_fetch_array($data)){
        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td><?= $d['paket']; ?></td>

            <td><?= $d['tanggal']; ?></td>

            <td><?= $d['jam']; ?></td>

            <td><?= $d['status']; ?></td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>