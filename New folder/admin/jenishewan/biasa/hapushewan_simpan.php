<?php
require_once '../dbconnection_oop.php';

$idjenis = intval($_POST['idjenis_hewan']);

$db = new DBconnection();
$db->init_connect();
$conn = $db->getConnection();

// hapus data anak ras
$query = $conn->prepare('DELETE FROM ras_hewan WHERE idjenis_hewan = ?');
$query->bind_param('i', $idjenis);
$query->execute();
$query->close();

// hapus data jenis
$query1 = $conn->prepare('DELETE FROM jenis_hewan WHERE idjenis_hewan = ?');
$query1->bind_param('i', $idjenis);
$query1->execute();
$query1->close();

$db->close_connection();

header('Location: jenishewan.php');
exit();