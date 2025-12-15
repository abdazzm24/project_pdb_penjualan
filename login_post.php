<?php
session_start();
require_once 'dbconnection_oop.php';

class Loginpost extends DBconnection {

    public function __construct() {
        $this->init_connect();
    }
    public function login(string $username, string $password) : array {
        $sql = "SELECT u.iduser, u.username, u.password, r.idrole, r.nama_role
                FROM users u
                LEFT JOIN role r ON u.idrole = r.idrole
                WHERE u.username = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param("s", $username);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows === 0) {
            return ["status"=>"error", "message"=>"username tidak terdaftar"];
        }

        $row = $result->fetch_assoc();

        if ($password !== $row['password']) {
            return ["status"=>"error", "message"=>"password salah"];
        }

        return [
            "status"=>"success",
            "data"=> [
                "iduser" => $row['iduser'],
                "username" => $row['username'],
                "idrole" => $row['idrole'],
                "nama_role" => $row['nama_role']
            ]
        ];
    }
}

//controller logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginpost = new Loginpost();
    $result = $loginpost->login($_POST['username'], $_POST['password']);

    if ($result['status'] === "success") {
        $user = $result['data'];

        $_SESSION['user'] = [
            'id'        => $user['iduser'],
            'username'  => $user['username'],
            'role'      => $user['idrole'],
            'logged_in' => true
        ];

        switch ($user['idrole']) {
            case '1': header("Location: superadmin/dashboard.php"); exit;
            case '2': header("Location: adminpenjualan/dashboard.php"); exit;
            default : echo "Role tidak ditemukan"; exit;
        }
    } else {
        $_SESSION['flash_msg'] = $result['message'];
        header("Location: login.php");
        exit;
    }
}








