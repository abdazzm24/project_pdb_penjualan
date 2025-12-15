<?php
session_start();
require_once '../dbconnection_oop.php';

$idjenis = intval($_POST['idjenis_hewan']);
$namaRas  = trim($_POST['nama_ras']);

$db = new DBconnection();
$conn = $db->init_connect();

$query = $conn->prepare('INSERT INTO ras_hewan (idjenis_hewan, nama_ras) VALUES (?, ?)');
$query->bind_param('is', $idjenis, $namaRas);
$query->execute();

$query->close();
$db->close_connection();

header("Location: rashewan.php");
exit();
