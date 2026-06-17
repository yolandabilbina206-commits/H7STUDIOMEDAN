<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "h7pictures"
);

if(!$conn){
    die("Koneksi gagal");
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