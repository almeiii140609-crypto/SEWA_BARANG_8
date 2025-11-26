<?php
session_start();
include '../models/m_koneksi.php';
include '../models/m_user.php';
$user = new User($koneksi);
$data = $user->tampilData();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data User</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#fbcfe8,#ddd6fe);}
.container{width:90%;margin:30px auto;text-align:center;}
h2{color:#9333ea;margin-bottom:20px;}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:15px;overflow:hidden;box-shadow:0 10px 20px rgba(0,0,0,0.1);}
th,td{padding:10px;border-bottom:1px solid #eee;}
th{background:#c084fc;color:#fff;}
tr:hover{background:#f9e8ff;}
a.btn{background:#c084fc;color:white;padding:6px 12px;border-radius:8px;text-decoration:none;margin:2px;transition:0.3s;}
a.btn:hover{background:#9333ea;}
.add{background:#ec4899;}
.add:hover{background:#db2777;}
.logout{background:#f43f5e;}
.logout:hover{background:#e11d48;}
</style>
</head>
<body>
<div class="container">
<h2><i class="fa fa-users"></i> Data User</h2>
<a href="form_tambah_user.php" class="btn add"><i class="fa fa-plus"></i> Tambah</a>
<a href="dasboard_admin.php" class="btn"><i class="fa fa-arrow-left"></i> Kembali</a>
<table>
<tr>
<th>ID</th><th>Nama</th><th>Username</th><th>Email</th><th>Jenis Kelamin</th><th>No HP</th><th>Aksi</th>
</tr>
<?php foreach ($data as $row): ?>
<tr>
<td><?= $row['id_user']; ?></td>
<td><?= $row['nama']; ?></td>
<td><?= $row['username']; ?></td>
<td><?= $row['email']; ?></td>
<td><?= $row['jenis_kelamin']; ?></td>
<td><?= $row['no_hp']; ?></td>

<td>
<a href="form_update_user.php?id=<?= $row['id_user']; ?>" class="btn"><i class="fa fa-edit"></i></a>
<a href="../controllers/c_user.php?aksi=hapus&id=<?= $row['id_user']; ?>" class="btn logout" onclick="return confirm('Yakin hapus?')"><i class="fa fa-trash"></i></a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>
</body>
</html>
