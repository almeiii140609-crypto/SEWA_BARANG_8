<?php
class Penyewaan {
    private $koneksi;

    public function __construct($db) {
        $this->koneksi = $db;
    }

    // Ambil semua data penyewaan (JOIN untuk nama user & barang)
    public function tampilData() {
        $query = "SELECT p.*, u.nama, b.nama_barang
                  FROM tb_penyewaan p
                  JOIN tb_user u ON p.id_user = u.id_user
                  JOIN tb_barang b ON p.id_barang = b.id_barang
                  ORDER BY p.id_sewa DESC";
        $result = mysqli_query($this->koneksi, $query);

        $data = [];
        while($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }

    // Ambil penyewaan berdasarkan ID
    public function getById($id) {
        $query = "SELECT * FROM tb_penyewaan WHERE id_sewa='$id'";
        $result = mysqli_query($this->koneksi, $query);
        return mysqli_fetch_assoc($result);
    }

    // Tambah data penyewaan
    public function tambah($data) {
        $id_user = $data['id_user'];
        $id_barang = $data['id_barang'];
        $tanggal_sewa = $data['tanggal_sewa'];
        $lama_sewa = $data['lama_sewa'];
        $tanggal_kembali = $data['tanggal_kembali'];
        $metode_pembayaran = $data['metode_pembayaran'];
        $total_bayar = $data['total_bayar'];
        $status_sewa = $data['status_sewa'];
        $denda = $data['denda'];

        $query = "INSERT INTO tb_penyewaan 
                  (id_user, id_barang, tanggal_sewa, lama_sewa, tanggal_kembali, metode_pembayaran, total_bayar, status_sewa, denda)
                  VALUES ('$id_user', '$id_barang', '$tanggal_sewa', '$lama_sewa', '$tanggal_kembali', '$metode_pembayaran', '$total_bayar', '$status_sewa', '$denda')";
        return mysqli_query($this->koneksi, $query);
    }

    // Update data penyewaan
    public function update($data) {
        $id = $data['id_sewa'];
        $id_user = $data['id_user'];
        $id_barang = $data['id_barang'];
        $tanggal_sewa = $data['tanggal_sewa'];
        $lama_sewa = $data['lama_sewa'];
        $tanggal_kembali = $data['tanggal_kembali'];
        $metode_pembayaran = $data['metode_pembayaran'];
        $total_bayar = $data['total_bayar'];
        $status_sewa = $data['status_sewa'];
        $denda = $data['denda'];

        $query = "UPDATE tb_penyewaan SET 
                    id_user='$id_user',
                    id_barang='$id_barang',
                    tanggal_sewa='$tanggal_sewa',
                    lama_sewa='$lama_sewa',
                    tanggal_kembali='$tanggal_kembali',
                    metode_pembayaran='$metode_pembayaran',
                    total_bayar='$total_bayar',
                    status_sewa='$status_sewa',
                    denda='$denda'
                  WHERE id_sewa='$id'";
        return mysqli_query($this->koneksi, $query);
    }

    // Hapus data penyewaan
    public function hapus($id) {
        $query = "DELETE FROM tb_penyewaan WHERE id_sewa='$id'";
        return mysqli_query($this->koneksi, $query);
    }
}
?>
