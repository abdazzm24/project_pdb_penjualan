<?php
require_once '../dbconnection_oop.php';

$iduser = intval($_POST['iduser']);

$db = new DBconnection();
$db->init_connect();
$conn = $db->getConnection();

// hapus role dulu
$query = $conn->prepare('DELETE FROM role_user WHERE iduser = ?');
$query->bind_param('i', $iduser);
$query->execute();
$query->close();

// hapus user
$query1 = $conn->prepare('DELETE FROM user WHERE iduser = ?');
$query1->bind_param('i', $iduser);
$query1->execute();
$query1->close();

$db->close_connection();

header('Location: data_user.php');
exit();