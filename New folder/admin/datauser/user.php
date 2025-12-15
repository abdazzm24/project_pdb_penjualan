<?php
require_once '../../dbconnection_oop.php';

class User extends DBconnection {

    public function __construct() {
        $this->init_connect();
    }
    
    //create
    public function create($nama, $email, $password, $retype) {
        // validasi
        if ($password !== $retype) {
            return ['status' => false, 'message' => 'Password tidak sama'];
        }
        // cek email sudah digunakan
        $sqlCheck = "SELECT iduser FROM user WHERE email = ?";
        $stmtCheck = $this->getConnection()->prepare($sqlCheck);
        $stmtCheck->bind_param("s", $email);
        $stmtCheck->execute();
        $result = $stmtCheck->get_result();

        if ($result->num_rows > 0) {
            return ['status' => false, 'message' => 'Email sudah digunakan'];
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO user (nama, email, password) VALUES (?, ?, ?)";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param("sss", $nama, $email, $hash);
        
        if ($query->execute()) {
        return ['status' => true, 'message' => 'User berhasil dibuat'];
        } else {
            return ['status' => false, 'message' => 'Gagal membuat user: ' . $query->error];
        }
    }

    // ambil semua user
    public function getAll() {
        $sql = "SELECT u.iduser, u.nama, u.email, GROUP_CONCAT(r.nama_role SEPARATOR ', ') AS roles
                FROM user u
                LEFT JOIN role_user ru ON u.iduser = ru.iduser
                LEFT JOIN role r ON ru.idrole = r.idrole
                GROUP BY u.iduser, u.nama, u.email";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getByid($id) {
        $sql = "SELECT u.iduser, u.nama, u.email, r.idrole, r.nama_role, ru.status
                FROM user u
                LEFT JOIN role_user ru ON u.iduser = ru.iduser
                LEFT JOIN role r ON ru.idrole = r.idrole
                WHERE u.iduser = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param("i", $id);
        $query->execute();
        $result = $query->get_result();
        return $result->fetch_assoc();
    }

    //update (nama)
    public function update($id, $nama) {
        $sql = "UPDATE user SET nama = ? WHERE iduser = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param("si", $nama, $id);
        return $query->execute();
    }

    //update password
    public function updatePassword($id, $newPassword) {
        $hash = password_hash($newPassword, PASSWORD_BCRYPT);

        $sql = "UPDATE user SET password = ? WHERE iduser = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param("si", $hash, $id);
        return $query->execute();
    }

    //delete
    public function delete($id) {
        $sqlRole = "DELETE FROM role_user WHERE iduser = ?";
        $queryRole = $this->getConnection()->prepare($sqlRole);
        $queryRole->bind_param("i", $id);
        $queryRole->execute();

        $sqlPemilik = "DELETE FROM pemilik WHERE iduser = ?";
        $queryPemilik = $this->getConnection()->prepare($sqlPemilik);
        $queryPemilik->bind_param('i', $id);
        $queryPemilik->execute();

        $sql = "DELETE FROM user WHERE iduser = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param("i", $id);
        return $query->execute();
    }
}
