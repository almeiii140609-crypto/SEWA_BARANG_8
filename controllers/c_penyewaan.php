<?php
include '../models/m_koneksi.php';
include '../models/m_penyewaan.php';

$penyewaan = new Penyewaan($koneksi);

// Ambil aksi dari URL
$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

switch ($aksi) {

    case 'tambah':
        $data = [
            'id_user' => $_POST['id_user'],
            'id_barang' => $_POST['id_barang'],
            'tanggal_sewa' => $_POST['tanggal_sewa'],
            'lama_sewa' => $_POST['lama_sewa'],
            'tanggal_kembali' => $_POST['tanggal_kembali'],
            'metode_pembayaran' => $_POST['metode_pembayaran'],
            'total_bayar' => $_POST['total_bayar'],
            'status_sewa' => 'Sedang Diproses',
            'denda' => 0
        ];
        $penyewaan->tambah($data);
        header("Location: ../views/v_tampil_penyewaan.php");
        break;

    case 'update':
        $data = [
            'id_sewa' => $_POST['id_sewa'],
            'id_user' => $_POST['id_user'],
            'id_barang' => $_POST['id_barang'],
            'tanggal_sewa' => $_POST['tanggal_sewa'],
            'lama_sewa' => $_POST['lama_sewa'],
            'tanggal_kembali' => $_POST['tanggal_kembali'],
            'metode_pembayaran' => $_POST['metode_pembayaran'],
            'total_bayar' => $_POST['total_bayar'],
            'status_sewa' => $_POST['status_sewa'],
            'denda' => $_POST['denda']
        ];
        $penyewaan->update($data);
        header("Location: ../views/v_tampil_penyewaan.php");
        break;

    case 'hapus':
        $id_sewa = $_GET['id'];
        $penyewaan->hapus($id_sewa);
        header("Location: ../views/v_tampil_penyewaan.php");
        break;

    default:
        echo "Aksi tidak ditemukan!";
        break;
}
?>
