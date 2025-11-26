<?php
class Barang {
    private $koneksi;

    public function __construct($db) {
        $this->koneksi = $db;
    }

    // === METHOD YANG DIPAKAI DI VIEW ===
    public function tampilData() {
        $result = mysqli_query($this->koneksi, "SELECT * FROM tb_barang");
        
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }

    public function getAll() {
        return mysqli_query($this->koneksi, "SELECT * FROM tb_barang");
    }

   public function getById($id) {
    $result = mysqli_query($this->koneksi, "SELECT * FROM tb_barang WHERE id_barang='$id'");
    return mysqli_fetch_assoc($result);
}

    public function tambah($data, $file) {
        $nama_barang = $data['nama_barang'];
        $jenis_barang = $data['jenis_barang'];
        $stok = $data['stok'];
        $harga_sewa = $data['harga_sewa'];
        $status_barang = $data['status_barang'];
        $deskripsi = $data['deskripsi'];

        $gambar = $file['gambar']['name'];
        $tmp = $file['gambar']['tmp_name'];

        if ($gambar != "") {
            move_uploaded_file($tmp, "../uploads/" . $gambar);
        }

        $query = "INSERT INTO tb_barang (nama_barang, jenis_barang, stok, harga_sewa, status_barang, deskripsi, gambar)
                  VALUES ('$nama_barang', '$jenis_barang', '$stok', '$harga_sewa', '$status_barang', '$deskripsi', '$gambar')";
        return mysqli_query($this->koneksi, $query);
    }

    public function update($data, $file) {
        $id = $data['id_barang'];
        $nama_barang = $data['nama_barang'];
        $jenis_barang = $data['jenis_barang'];
        $stok = $data['stok'];
        $harga_sewa = $data['harga_sewa'];
        $status_barang = $data['status_barang'];
        $deskripsi = $data['deskripsi'];

        $gambar = $file['gambar']['name'];
        $tmp = $file['gambar']['tmp_name'];

        if ($gambar != "") {
            move_uploaded_file($tmp, "../uploads/" . $gambar);
            $query = "UPDATE tb_barang SET 
                      nama_barang='$nama_barang', jenis_barang='$jenis_barang', stok='$stok',
                      harga_sewa='$harga_sewa', status_barang='$status_barang',
                      deskripsi='$deskripsi', gambar='$gambar'
                      WHERE id_barang='$id'";
        } else {
            $query = "UPDATE tb_barang SET 
                      nama_barang='$nama_barang', jenis_barang='$jenis_barang', stok='$stok',
                      harga_sewa='$harga_sewa', status_barang='$status_barang',
                      deskripsi='$deskripsi'
                      WHERE id_barang='$id'";
        }

        return mysqli_query($this->koneksi, $query);
    }

    public function hapus($id) {
        return mysqli_query($this->koneksi, "DELETE FROM tb_barang WHERE id_barang='$id'");
    }
}
?>
