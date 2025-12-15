<?php
session_start();
require_once '../dbconnection_oop.php';

// ambil data dari form
$idras = intval($_POST['idras_hewan']);
$namaRas = trim($_POST['nama_ras']);

$db = new DBconnection();
$conn= $db->init_connect();

// update data ras hewan
$query = $conn->prepare("UPDATE ras_hewan SET nama_ras = ? WHERE idras_hewan = ?");
$query->bind_param("si", $namaRas, $idras);
$query->execute();

$query->close();
$db->close_connection();

header("Location: rashewan.php");
exit();