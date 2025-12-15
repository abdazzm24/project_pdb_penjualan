<?php
require_once '../../dbconnection_oop.php';

class User extends DBconnection {

    public function __construct() {
        $this->init_connect();
    }

    public function getAll() {
        $sql = "SELECT * FROM userrole_v";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getById($id) {
        $sql = "SELECT * FROM userrole_v WHERE iduser = ?";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function add($username, $password, $idrole) {
        try {
            $stmt = $this->getConnection()->prepare("CALL user_add(?, ?, ?)");
            $stmt->bind_param("ssi", $username, $password, $idrole);
            $stmt->execute();
            return ['status' => true, 'message' => 'User berhasil ditambahkan'];
        } catch (Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function update($id, $username, $password, $idrole) {
        try {
            $stmt = $this->getConnection()->prepare("CALL user_update(?, ?, ?, ?)");
            $stmt->bind_param("issi", $id, $username, $password, $idrole);
            return $stmt->execute();
        } catch (Exception $e) {
            return false;
        }
    }

    public function delete($id) {
        try {
            $stmt = $this->getConnection()->prepare("CALL user_delete(?)");
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (Exception $e) {
            return false;
        }
    }
}
