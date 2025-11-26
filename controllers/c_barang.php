<?php
include '../models/m_koneksi.php';
include '../models/m_barang.php';

$barang = new Barang($koneksi);
$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

if ($aksi == "tambah") {

    $barang->tambah($_POST, $_FILES);
    header("Location: ../views/kelola_barang.php?page=barang");
    exit;

} elseif ($aksi == "update") {

    $barang->update($_POST, $_FILES);
    header("Location: ../views/kelola_barang.php?page=barang");
    exit;

} elseif ($aksi == "hapus") {

    if (!isset($_GET['id'])) {
        die("ID tidak ditemukan!");
    }

    $id = $_GET['id']; // ✔ sesuai dengan yang dikirim dari view
    $barang->hapus($id);

    header("Location: ../views/kelola_barang.php?page=barang");
    exit;
}
?>
