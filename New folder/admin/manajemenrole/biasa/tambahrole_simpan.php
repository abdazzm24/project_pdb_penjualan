<?php
session_start();
require_once '../dbconnection_oop.php';

$iduser = intval($_POST['iduser']);
$selectedRoles = $_POST['roles'] ?? []; // role yg dipilih

$db = new DBconnection();
$conn = $db->init_connect();

// Ambil semua role yang ada di database (untuk validasi)
$result = $conn->query("SELECT idrole FROM role");
$allRoles = [];
while ($row = $result->fetch_assoc()) {
    $allRoles[] = $row['idrole'];
}

// loop semua role
foreach ($allRoles as $idrole) {
    $selected = in_array($idrole, $selectedRoles);

    // cek apakah user punya role ini
    $check = $conn->prepare('SELECT status FROM role_user WHERE iduser=? AND idrole=?');
    $check->bind_param('ii', $iduser, $idrole);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        if (!$selected) {
            // kalau role tidak dipilih hapus
            $delete = $conn->prepare('DELETE FROM role_user WHERE iduser=? AND idrole=?');
            $delete->bind_param('ii', $iduser, $idrole);
            $delete->execute();
            $delete->close();
            }
        } else if ($selected) {
            // kalau role belum dipilih & belum ada 
            $insert = $conn->prepare('INSERT INTO role_user (iduser, idrole) VALUES (?, ?)');
            $insert->bind_param('ii', $iduser, $idrole);
            $insert->execute();
            $insert->close();
        }
  
    $check->close();
}

$db->close_connection();
header('Location: manajemenrole.php');
exit();