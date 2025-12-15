<?php
session_start();
require_once '../user.php';

$nama       = $_POST['nama'];
$email      = $_POST['email'];
$password   = $_POST['password'];
$retype     = $_POST['retype_password'];

if ($password !== $retype) {
    $_SESSION['flash_msg'] = 'Password tidak sama!';
    header('Location: tambahuser.php');
    exit();
}
if (empty($password)) {
    $_SESSION["flash_msg"] = "Password tidak boleh kosong";
    header("Location: tambahuser.php");
    exit();
}

$user = new User();
$insert = $user->addUser($nama, $email, $password);
header("Location: data_user.php");
exit();
