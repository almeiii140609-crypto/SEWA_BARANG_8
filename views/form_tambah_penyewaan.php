<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Penyewaan</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#c084fc,#f9a8d4);display:flex;justify-content:center;align-items:center;height:100vh;}
form{
background:white;padding:30px;border-radius:20px;width:400px;text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
}
h2{color:#a855f7;margin-bottom:20px;}
input,select{width:90%;padding:10px;margin:8px 0;border:1px solid #ddd;border-radius:10px;}
button{background:#a855f7;color:white;border:none;padding:10px 20px;border-radius:10px;cursor:pointer;transition:0.3s;}
button:hover{background:#9333ea;}
a{color:#a855f7;text-decoration:none;}
</style>
</head>
<body>
<form action="../controllers/c_penyewaan.php?aksi=tambah" method="post">
<h2><i class="fa fa-calendar-plus"></i> Tambah Penyewaan</h2>
<input type="number" name="id_user" placeholder="ID User" required><br>
<input type="number" name="id_barang" placeholder="ID Barang" required><br>
<input type="date" name="tanggal_sewa" required><br>
<input type="number" name="lama_sewa" placeholder="Lama Sewa (hari)" required><br>
<input type="date" name="tanggal_kembali" required><br>
<select name="metode_pembayaran" required>
<option value="">Pilih Pembayaran</option>
<option value="Transfer">Transfer</option>
<option value="COD">COD</option>
</select><br>
<input type="number" name="total_bayar" placeholder="Total Bayar" required><br>
<select name="status_sewa" required>
<option value="Disewa">Disewa</option>
<option value="Dikembalikan">Dikembalikan</option>
</select><br>
<input type="text" name="denda" placeholder="Denda"><br>
<button type="submit"><i class="fa fa-save"></i> Simpan</button><br>
<a href="v_tampil_penyewaan.php">Kembali</a>
</form>
</body>
</html>
