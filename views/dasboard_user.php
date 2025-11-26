<?php
session_start();

// Jika user belum login, bisa diarahkan kembali ke login
// (opsional, kalau kamu pakai proteksi halaman login)
// if (!isset($_SESSION['nama'])) {
//     header("Location: ../views/v_login.php");
//     exit;
// }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard User</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
    font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#f9a8d4,#c084fc);
    height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;
}
.container {
    background:#fff;padding:30px;border-radius:20px;text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);width:350px;
}
h2{color:#a855f7;margin-bottom:20px;}
a.btn {
    display:block;background:#a855f7;color:white;text-decoration:none;
    margin:10px 0;padding:10px;border-radius:10px;transition:0.3s;
}
a.btn:hover {background:#9333ea;}
.logout{background:#f43f5e;}
.logout:hover{background:#e11d48;}
</style>
</head>
<body>
<div class="container">
<h2><i class="fa fa-user"></i> Selamat Datang, <?= $_SESSION['nama'] ?? 'User'; ?>!</h2>

<a href="v_tampil_barang.php" class="btn"><i class="fa fa-box"></i> Lihat Barang</a>
<a href="penyewaan.php" class="btn"><i class="fa fa-calendar"></i> Riwayat Penyewaan</a>
<a href="../controllers/c_user.php?aksi=logout" class="btn logout"><i class="fa fa-sign-out-alt"></i> Logout</a>
</div>
</body>
</html>
