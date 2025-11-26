<?php
session_start();
require_once "../models/m_koneksi.php"; // ini menghasilkan variabel $koneksi
require_once "../models/m_user.php";

$userModel = new User($koneksi); // tinggal pakai variabel koneksi langsung

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $user = $userModel->login($username, $password);

    if ($user) {

        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['role']    = $user['role'];

        if ($user['role'] == "admin") {
            header("Location: ../views/dasboard_admin.php");
            exit;
        }

        if ($user['role'] == "user") {
            header("Location: ../views/dasboard_user.php");
            exit;
        }

        echo "<script>alert('Role tidak dikenali!');window.location='../views/login.php';</script>";

    } else {
        echo "<script>
            alert('Username atau password salah!');
            window.location='../views/login.php';
        </script>";
    }
}
