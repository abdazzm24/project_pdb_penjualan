<?php
session_start();
require_once '../dbconnection_oop.php';

// ambil data dari form
$idjenis = intval($_POST['idjenis_hewan']);
$namaJenis = trim($_POST['nama_jenis_hewan']);

$db = new DBconnection();
$conn= $db->init_connect();

// update data jenis hewan
$query = $conn->prepare("UPDATE jenis_hewan SET nama_jenis_hewan = ? WHERE idjenis_hewan = ?");
$query->bind_param("si", $namaJenis, $idjenis);
$query->execute();

$query->close();
$db->close_connection();

header("Location: jenishewan.php");
exit();