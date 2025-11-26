<?php
session_start();
include '../models/m_koneksi.php';
include '../models/m_user.php';

$user = new User($koneksi);

// Tambahkan pengecekan dulu
$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

if ($aksi == 'login') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $data = $user->login($username, $password);

    if ($data) {
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] == 'admin') {
            header("location:../views/dashboard_admin.php");
        } else {
            header("location:../views/dashboard_user.php");
        }
    } else {
        echo "<script>alert('Username atau Password salah!');window.location='../views/login.php';</script>";
    }

} elseif ($aksi == 'register') {
    $user->register($_POST);
    echo "<script>alert('Akun berhasil dibuat! Silakan login.');window.location='../views/login.php';</script>";

} elseif ($aksi == 'logout') {
    session_destroy();
    header("location:../views/login.php");
}
?>
