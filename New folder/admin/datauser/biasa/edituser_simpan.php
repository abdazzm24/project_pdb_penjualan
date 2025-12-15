<?php
session_start();
error_reporting(E_ALL);
ini_set("display_errors",1);

require_once '../user.php';

// ambil data dari form
$iduser = intval($_POST['iduser']);
$nama = trim($_POST['nama']);

$userbaru = new User();
$userbaru->init_connect();
$conn = $userbaru->getConnection();

// update data user
$query = $conn->prepare("UPDATE user SET nama = ? WHERE iduser = ?");
$query->bind_param("si", $nama, $iduser);
$query->execute();

$query->close();
$userbaru->close_connection();

header("Location: datauser.php");
exit();