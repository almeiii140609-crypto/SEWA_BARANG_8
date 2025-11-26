<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#c084fc,#f9a8d4);
    height:100vh;display:flex;justify-content:center;align-items:center;
}
form {
    background:#fff;padding:40px;border-radius:20px;text-align:center;
    width:400px;box-shadow:0 10px 25px rgba(0,0,0,0.1);
}
h2 {color:#a855f7;margin-bottom:20px;}
input {
    width:90%;padding:10px;margin:6px 0;border:1px solid #ddd;border-radius:10px;
}
button {
    background:#a855f7;color:white;border:none;padding:10px 20px;
    border-radius:10px;cursor:pointer;transition:0.3s;
}
button:hover {background:#9333ea;}
a {color:#a855f7;text-decoration:none;font-size:14px;}
</style>
</head>
<body>
<form action="../controllers/c_auth.php?aksi=register" method="post">

<h2><i class="fa fa-user-plus"></i> Register</h2>
<input type="text" name="nama" placeholder="Nama Lengkap" required><br>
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
</select><br><br>
<button type="submit">Daftar</button><br><br>
<a href="login.php">Sudah punya akun? Login</a>
</form>
</body>
</html>
