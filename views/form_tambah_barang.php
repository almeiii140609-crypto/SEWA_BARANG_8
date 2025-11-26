<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Barang</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#c084fc,#f9a8d4);display:flex;justify-content:center;align-items:center;height:100vh;}
form{
background:white;padding:30px;border-radius:20px;width:400px;text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
}
h2{color:#a855f7;margin-bottom:20px;}
input,select,textarea{width:90%;padding:10px;margin:8px 0;border:1px solid #ddd;border-radius:10px;}
button{background:#a855f7;color:white;border:none;padding:10px 20px;border-radius:10px;cursor:pointer;transition:0.3s;}
button:hover{background:#9333ea;}
a{color:#a855f7;text-decoration:none;}
</style>
</head>
<body>
<form action="../controllers/c_barang.php?aksi=tambah" method="post" enctype="multipart/form-data">
<h2><i class="fa fa-box"></i> Tambah Barang</h2>
<input type="text" name="nama_barang" placeholder="Nama Barang" required><br>
<input type="text" name="jenis_barang" placeholder="Jenis Barang" required><br>
<input type="number" name="stok" placeholder="Stok" required><br>
<input type="number" name="harga_sewa" placeholder="Harga Sewa" required><br>
<select name="status_barang" required>
<option value="Tersedia">Tersedia</option>
<option value="Tidak Tersedia">Tidak Tersedia</option>
</select><br>
<textarea name="deskripsi" rows="3" placeholder="Deskripsi Barang" required></textarea><br>
<input type="file" name="gambar"><br>
<button type="submit"><i class="fa fa-save"></i> Simpan</button><br>
<a href="v_tampil_barang.php">Kembali</a>
</form>
</body>
</html>
