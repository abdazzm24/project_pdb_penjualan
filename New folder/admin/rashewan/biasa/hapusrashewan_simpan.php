<?php
require_once '../dbconnection_oop.php';

$idras = intval($_POST['nama_ras']);

$db = new DBconnection();
$db->init_connect();
$conn = $db->getConnection();

$query = $conn->prepare('DELETE FROM ras_hewan WHERE idras_hewan = ?');
$query->bind_param('i', $idras);
$query->execute();
$query->close();


$db->close_connection();

header('Location: rashewan.php');
exit();