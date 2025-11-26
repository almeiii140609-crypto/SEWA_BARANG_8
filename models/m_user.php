<?php
class User {
    private $koneksi;

    public function __construct($db) {
        $this->koneksi = $db;
    }

    // LOGIN USER (AMAN HASH)
    public function login($username, $password) {
        $stmt = $this->koneksi->prepare("SELECT * FROM tb_user WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }

    // REGISTER USER
    public function register($data) {
        $role = 'user';
        $hashed = password_hash($data['password'], PASSWORD_DEFAULT);

        $stmt = $this->koneksi->prepare("INSERT INTO tb_user 
            (nama, username, password, email, no_hp, alamat, tanggal_lahir, jenis_kelamin, role)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param(
            "sssssssss",
            $data['nama'],
            $data['username'],
            $hashed,
            $data['email'],
            $data['no_hp'],
            $data['alamat'],
            $data['tanggal_lahir'],
            $data['jenis_kelamin'],
            $role
        );

        $stmt->execute();
        $stmt->close();
        return true;
    }

    // TAMPIL DATA
    public function tampilData() {
        $stmt = $this->koneksi->prepare("SELECT * FROM tb_user");
        $stmt->execute();
        $result = $stmt->get_result();

        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }

        $stmt->close();
        return $users;
    }

    // GET USER BY ID
    public function getById($id) {
        $stmt = $this->koneksi->prepare("SELECT * FROM tb_user WHERE id_user = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }

    // TAMBAH USER (ADMIN)
    public function tambah($data) {
        $hashed = password_hash($data['password'], PASSWORD_DEFAULT);

        $stmt = $this->koneksi->prepare("INSERT INTO tb_user 
            (nama, username, password, email, no_hp, alamat, tanggal_lahir, jenis_kelamin, role)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param(
            "sssssssss",
            $data['nama'],
            $data['username'],
            $hashed,
            $data['email'],
            $data['no_hp'],
            $data['alamat'],
            $data['tanggal_lahir'],
            $data['jenis_kelamin'],
            $data['role']
        );

        $stmt->execute();
        $stmt->close();
        return true;
    }

    // UPDATE
    public function update($data) {
        $hashed = password_hash($data['password'], PASSWORD_DEFAULT);

        $stmt = $this->koneksi->prepare("UPDATE tb_user SET 
            nama = ?, username = ?, password = ?, email = ?, no_hp = ?, alamat = ?, 
            tanggal_lahir = ?, jenis_kelamin = ?, role = ? WHERE id_user = ?");

        $stmt->bind_param(
            "sssssssssi",
            $data['nama'],
            $data['username'],
            $hashed,
            $data['email'],
            $data['no_hp'],
            $data['alamat'],
            $data['tanggal_lahir'],
            $data['jenis_kelamin'],
            $data['role'],
            $data['id_user']
        );

        $stmt->execute();
        $stmt->close();
        return true;
    }

    // HAPUS
    public function hapus($id) {
        $stmt = $this->koneksi->prepare("DELETE FROM tb_user WHERE id_user = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        return true;
    }
}
?>
