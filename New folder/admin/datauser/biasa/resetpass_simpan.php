<?php
session_start();
require_once("../dbconnection_oop.php");

$iduser = intval($_POST["iduser"]);
$newPassword = $_POST["password"];
$retype = $_POST["retype_password"];

// validasi password
if ($newPassword !== $retype) {
    $_SESSION["flash_msg"] = "Password tidak sama!";
    header("Location: resetpass.php?id=$iduser");
    exit();
}
if (empty($newPassword)) {
    $_SESSION["flash_msg"] = "Password tidak boleh kosong";
    header("Location: resetpass.php?id=$iduser");
    exit();
}

// hash password 
// fungsinya adalah mengacak dari pw asli agar jika db bocor tidak bisa diintip
$hash = password_hash($newPassword, PASSWORD_DEFAULT);

// koneksi DB
$db = new DBconnection();
$db->init_connect();
$conn = $db->getConnection();

// update password
$query = $conn->prepare("UPDATE user SET password = ? WHERE iduser = ?");
$query->bind_param("si", $hash, $iduser);
$query->execute();

$query->close();
$db->close_connection();

header("Location: data_user.php");
exit();
?>