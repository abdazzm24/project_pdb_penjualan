<?php
require_once '../dbconnection_oop.php';

class Role extends DBconnection {

   public function __construct() {
        $this->init_connect();
    }

    public function getAll() {
        $sql = "SELECT * FROM role";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function create($namarole) {
        $sql = "INSERT INTO role (nama_role) VALUES (?)";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param("s", $namarole,);
        return $query->execute();
    }

    public function update($idrole, $namarole) {
        $sql = "UPDATE role SET nama_role = ? WHERE idrole = ?";
        $query = $this->getConnection()->prepare(query: $sql);
        $query->bind_param('si', $namarole, $idrole);
        return $query->execute();
    }

    public function delete($idrole) {
        $sql = "DELETE FROM role WHERE idrole = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param('i', $idrole);
        return $query->execute();
    }

}