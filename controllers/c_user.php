<?php
session_start();
include '../models/m_koneksi.php';
include '../models/m_user.php';

$user = new User($koneksi);
$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

if ($aksi == "tambah") {

    $user->tambah($_POST);
    header("Location: ../views/v_tampil_user.php?page=user");
    exit;

} elseif ($aksi == "update") {

    $user->update($_POST);
    header("Location: ../views/v_tampil_user.php?page=user");
    exit;

} elseif ($aksi == "hapus") {

    if (!isset($_GET['id'])) {
        die("ID user tidak ditemukan!");
    }

    $id = $_GET['id'];
    $user->hapus($id);

    header("Location: ../views/v_tampil_user.php?page=user");
    exit;

} elseif ($aksi == "logout") {

    // ★ ★ ★ A K S I   L O G O U T ★ ★ ★
    session_start();
    session_unset();  // hapus semua session
    session_destroy(); // hancurkan session

    header("Location: ../views/login.php");
    exit;
}
?>
