<?php
session_start();
require_once '../dbconnection_oop.php';

$iduser = intval($_POST['iduser']);
$noWA  = trim($_POST['no_wa']);
$alamat  = trim($_POST['alamat']);

$db = new DBconnection();
$conn = $db->init_connect();

$query = $conn->prepare('INSERT INTO pemilik (i iduser, no_wa, alamat) VALUES (?, ?, ?, ?)');
$query->bind_param('iiss', $iduser, $noWA, $alamat);
$query->execute();

$query->close();
$db->close_connection();

header("Location: datapemilik.php");
exit();
