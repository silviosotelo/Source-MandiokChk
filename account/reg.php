<?php
require_once('../config.php');
$username = $_POST['email'];
if (strpos($username,'@') == false) {
header('location: ../account/?msg=Ups!! Please Use Real Email');
}
$username = mysqli_real_escape_string($conexion, $username);
// $username = $_POST['mail'];
$username = str_ireplace("'", '', $username);
$username = str_ireplace('"', '', $username);
$username = str_ireplace('#', '', $username);
$username = str_ireplace('/', '', $username);
$username = str_ireplace('=', '', $username);
$username = filter_var($username, FILTER_SANITIZE_EMAIL);
$username = filter_var($username, FILTER_SANITIZE_SPECIAL_CHARS);
// echo $username;
// $username = mysqli_real_escape_string($conexion, $username);
$password = $_POST['password'];
// $pass = $_POST['pass'];
$password = str_ireplace("'", '', $password);
$password = str_ireplace('"', '', $password);
$password = str_ireplace('#', '', $password);
$password = str_ireplace('/', '', $password);
$password = str_ireplace('=', '', $password);
$password = filter_var($password, FILTER_SANITIZE_SPECIAL_CHARS);
// echo '<br>'. $pass;exit();
$password = md5($password);

$ic = $_POST['invite_code'];
$cekuser = mysqli_query($conexion, "SELECT * FROM user WHERE email = '$username'");
if(mysqli_num_rows($cekuser) == 1) {
header('location: ../account/?msgr=Error: El usuario '.$username.' ya está registrado.');
} else {
if(!$username || !$password) {
header('location: ../account/?msgr=Error: Llene todos los campos correctamente.');
} else {
$simpan = 1;
if($simpan) {
header('location: ../account/reg1.php?email='.$username.'&password='.$password.'&invite_code='.$ic);
} else {
header('location: ../account/?msgr=Error');
}
}
}
?>