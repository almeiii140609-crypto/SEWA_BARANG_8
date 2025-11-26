<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login</title>

<!-- Icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Google Font Poppins -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    body{
        font-family:'Poppins',sans-serif;
        background:linear-gradient(135deg,#c084fc,#f9a8d4);
        display:flex;
        justify-content:center;
        align-items:center;
        height:100vh;
    }

    form{
        background:white;
        padding:30px;
        border-radius:20px;
        width:400px;
        text-align:center;
        box-shadow:0 10px 25px rgba(0,0,0,0.1);
    }

    h2{
        color:#a855f7;
        margin-bottom:20px;
    }

    input{
        width:90%;
        padding:10px;
        margin:8px 0;
        border:1px solid #ddd;
        border-radius:10px;
    }

    button{
        background:#a855f7;
        color:white;
        border:none;
        padding:10px 20px;
        border-radius:10px;
        cursor:pointer;
        transition:0.3s;
        margin-top:10px;
        width:95%;
    }

    button:hover{
        background:#9333ea;
    }

    a{
        color:#a855f7;
        text-decoration:none;
        display:block;
        margin-top:10px;
    }
</style>
</head>
<body>

<form action="../controllers/c_login.php" method="POST">
    <h2><i class="fa fa-user"></i> Login</h2>

    <input type="text" name="username" placeholder="Masukkan Username" required><br>
    <input type="password" name="password" placeholder="Masukkan Password" required><br>

    <button type="submit" name="login">
        <i class="fa fa-sign-in-alt"></i> Masuk
    </button>

    <a href="../views/register.php">Belum punya akun? Daftar</a>
</form>

</body>
</html>
