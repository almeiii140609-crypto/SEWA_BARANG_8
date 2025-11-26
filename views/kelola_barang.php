<?php
session_start();
include '../models/m_koneksi.php';
include '../models/m_barang.php';
$barang = new Barang($koneksi);
$data = $barang->tampilData();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Barang</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#f9a8d4,#ddd6fe);}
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
img{width:80px;height:80px;object-fit:cover;border-radius:10px;}
</style>
</head>
<body>
<div class="container">
<h2><i class="fa fa-box"></i> Data Barang</h2>

<a href="form_tambah_barang.php" class="btn add"><i class="fa fa-plus"></i> Tambah</a>
<a href="dasboard_admin.php" class="btn"><i class="fa fa-arrow-left"></i> Kembali</a>

<table>
<tr>
<th>ID</th>
<th>Nama</th>
<th>Jenis</th>
<th>Stok</th>
<th>Harga</th>
<th>Status</th>
<th>Gambar</th>
<th>Aksi</th>
</tr>

<?php foreach ($data as $row): ?>
<tr>
<td><?= $row['id_barang']; ?></td>
<td><?= $row['nama_barang']; ?></td>
<td><?= $row['jenis_barang']; ?></td>
<td><?= $row['stok']; ?></td>
<td>Rp<?= number_format($row['harga_sewa']); ?></td>
<td><?= $row['status_barang']; ?></td>

<td>
<?php if ($row['gambar']): ?>
<img src="../uploads/<?= $row['gambar']; ?>" alt="Gambar Barang">
<?php else: ?>
<i>Tidak ada</i>
<?php endif; ?>
</td>

<td>
    <a href="form_update_barang.php?id=<?= $row['id_barang']; ?>" class="btn">
        <i class="fa fa-edit"></i> Edit
    </a>

    <a href="../controllers/c_barang.php?aksi=hapus&id=<?= $row['id_barang']; ?>" 
       class="btn logout"
       onclick="return confirm('Yakin ingin menghapus barang ini?')">
       <i class="fa fa-trash"></i> Hapus
    </a>
</td>

</tr>
<?php endforeach; ?>

</table>
</div>
</body>
</html>
