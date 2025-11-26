<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Tambah User</title>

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

<form action="../controllers/c_user.php?aksi=tambah" method="post">

<h2><i class="fa fa-user-plus"></i> Tambah User</h2>

<input type="text" name="nama" placeholder="Nama" required><br>

<input type="text" name="username" placeholder="Username" required><br>

<input type="password" name="password" placeholder="Password" required><br>

<input type="email" name="email" placeholder="Email" required><br>

<input type="text" name="no_hp" placeholder="No HP" required><br>

<input type="text" name="alamat" placeholder="Alamat" required><br>

<input type="date" name="tanggal_lahir" required><br>

<select name="jenis_kelamin" required>

<option value="">Pilih Jenis Kelamin</option>

<option value="Laki-laki">Laki-laki</option>

<option value="Perempuan">Perempuan</option>

</select><br>

<select name="role" required>

<option value="user">User</option>

<option value="admin">Admin</option>

</select><br>

<button type="submit"><i class="fa fa-save"></i> Simpan</button><br>

<a href="v_tampil_user.php">Kembali</a>

</form>

</body>

</html>
