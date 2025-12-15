<?php
session_start();
require_once '../dbconnection_oop.php';

$namaJenis  = trim($_POST['nama_jenis_hewan']);

$db = new DBconnection();
$conn = $db->init_connect();

$query = $conn->prepare('INSERT INTO jenis_hewan (nama_jenis_hewan) VALUES (?)');
$query->bind_param('s', $namaJenis);
$query->execute();

$query->close();
$db->close_connection();

header("Location: jenishewan.php");
exit();
