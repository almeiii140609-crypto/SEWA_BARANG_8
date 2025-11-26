<?php
include '../models/m_koneksi.php';
include '../models/m_user.php';
$user = new User($koneksi);
$id = $_GET['id'];
$data = $user->getById($id);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Update User</title>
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
<form action="../controllers/c_user.php?aksi=update" method="post">
<h2><i class="fa fa-edit"></i> Update User</h2>
<input type="hidden" name="id_user" value="<?= $data['id_user']; ?>">
<input type="text" name="nama" value="<?= $data['nama']; ?>" required><br>
<input type="text" name="username" value="<?= $data['username']; ?>" required><br>
<input type="password" name="password" value="<?= $data['password']; ?>" required><br>
<input type="email" name="email" value="<?= $data['email']; ?>" required><br>
<input type="text" name="no_hp" value="<?= $data['no_hp']; ?>" required><br>
<input type="text" name="alamat" value="<?= $data['alamat']; ?>" required><br>
<input type="date" name="tanggal_lahir" value="<?= $data['tanggal_lahir']; ?>" required><br>
<select name="jenis_kelamin" required>
<option value="Laki-laki" <?= $data['jenis_kelamin']=='Laki-laki'?'selected':''; ?>>Laki-laki</option>
<option value="Perempuan" <?= $data['jenis_kelamin']=='Perempuan'?'selected':''; ?>>Perempuan</option>
</select><br>
<select name="role" required>
<option value="user" <?= $data['role']=='user'?'selected':''; ?>>User</option>
<option value="admin" <?= $data['role']=='admin'?'selected':''; ?>>Admin</option>
</select><br>
<button type="submit"><i class="fa fa-save"></i> Update</button><br>
<a href="v_tampil_user.php">Kembali</a>
</form>
</body>
</html>
