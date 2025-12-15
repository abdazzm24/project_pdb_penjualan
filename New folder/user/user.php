<?php
require_once '../dbconnection_oop.php';

class User extends DBconnection {

   public function __construct() {
        $this->init_connect();
    }

    public function getAll() {
        $sql = "SELECT u.iduser, u.username, r.nama_role 
                FROM user u
                LEFT JOIN role r ON u.idrole = r.idrole";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function create($username, $password) {
        $sql = "INSERT INTO user (username, password) VALUES (?, ?)";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param("ss", $username, $password);
        return $query->execute();
    }

    public function update($iduser, $username) {
        $sql = "UPDATE user SET username = ? WHERE iduser = ?";
        $query = $this->getConnection()->prepare(query: $sql);
        $query->bind_param('si', $username, $iduser);
        return $query->execute();
    }

    public function delete($iduser) {
        $sql = "DELETE FROM user WHERE iduser = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param('i', $iduser);
        return $query->execute();
    }

}