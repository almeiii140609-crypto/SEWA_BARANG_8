<?php
include '../models/m_koneksi.php';
include '../models/m_penyewaan.php';
$sewa = new Penyewaan($koneksi);
$id = $_GET['id'];
$data = $sewa->getById($id);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Update Penyewaan</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#f9a8d4,#c084fc);display:flex;justify-content:center;align-items:center;height:100vh;}
form{
background:white;padding:30px;border-radius:20px;width:400px;text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
}
h2{color:#a855f7;margin-bottom:20px;}
input,select{width:90%;padding:10px;margin:8px 0;border:1px solid #ddd;border-radius:10px;}
button{background:#a855f7;color:white;border:none;padding:10px 20px;border-radius:10px;cursor:pointer;transition:0.3s;}
button:hover{background:#9333ea;}
</style>
</head>
<body>
<form action="../controllers/c_penyewaan.php?aksi=update" method="post">
<h2><i class="fa fa-edit"></i> Update Penyewaan</h2>
<input type="hidden" name="id_sewa" value="<?= $data['id_sewa']; ?>">
<input type="number" name="id_user" value="<?= $data['id_user']; ?>" required><br>
<input type="number" name="id_barang" value="<?= $data['id_barang']; ?>" required><br>
<input type="date" name="tanggal_sewa" value="<?= $data['tanggal_sewa']; ?>" required><br>
<input type="number" name="lama_sewa" value="<?= $data['lama_sewa']; ?>" required><br>
<input type="date" name="tanggal_kembali" value="<?= $data['tanggal_kembali']; ?>" required><br>
<select name="metode_pembayaran" required>
<option value="Transfer" <?= $data['metode_pembayaran']=='Transfer'?'selected':''; ?>>Transfer</option>
<option value="COD" <?= $data['metode_pembayaran']=='COD'?'selected':''; ?>>COD</option>
</select><br>
<input type="number" name="total_bayar" value="<?= $data['total_bayar']; ?>" required><br>
<select name="status_sewa" required>
<option value="Disewa" <?= $data['status_sewa']=='Disewa'?'selected':''; ?>>Disewa</option>
<option value="Dikembalikan" <?= $data['status_sewa']=='Dikembalikan'?'selected':''; ?>>Dikembalikan</option>
</select><br>
<input type="text" name="denda" value="<?= $data['denda']; ?>"><br>
<button type="submit"><i class="fa fa-save"></i> Update</button><br>
<a href="v_tampil_penyewaan.php">Kembali</a>
</form>
</body>
</html>
