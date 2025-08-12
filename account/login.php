<?php
session_start();
// error_reporting(0);

function ambil_ip() {
foreach (array('HTTP_CLIENT_IP', 'HTTP_X_REAL_IP', 'REMOTE_ADDR', 'HTTP_FORWARDED_FOR', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED') as $key) {
if (array_key_exists($key, $_SERVER) === true) {
  foreach (explode(',', $_SERVER[$key]) as $ip) {
    if (filter_var($ip, FILTER_VALIDATE_IP) !== false) {
      return $ip;
    }
  }
}
}
}


require'../config.php';



if(!empty($_POST['pass'])){
if(!empty($_POST['mail'])){
$username = $_POST['mail'];
$username = str_ireplace("'", '', $username);
$username = str_ireplace('"', '', $username);
$username = str_ireplace('#', '', $username);
$username = str_ireplace('/', '', $username);
$username = str_ireplace('=', '', $username);
$username = filter_var($username, FILTER_SANITIZE_EMAIL);
$username = filter_var($username, FILTER_SANITIZE_SPECIAL_CHARS);
// echo $username;
$username = mysqli_real_escape_string($conexion, $username);


function get_hash($password, $cost = 11) {
    // Genera sal de forma aleatoria
    $salt=substr(base64_encode(openssl_random_pseudo_bytes(17)),0,22);
    // reemplaza caracteres no permitidos
    $salt=str_replace("+",".",$salt);
    // genera una cadena con la configuración del algoritmo
    $param='$'.implode('$',array(
        "2y", // versión más segura de blowfish (>=PHP 5.3.7)
        str_pad($cost,2,"0",STR_PAD_LEFT), // costo del algoritmo
        $salt // añade la sal
    ));

    // obtiene el hash de la contraseña
    return crypt($password,$param);
}

function validate_pass($hash, $pass) {
    // verifica la contraseña con el hash
    return crypt($pass, $hash) == $hash;
}

$pass = $_POST['pass'];
$pass = str_ireplace("'", '', $pass);
$pass = str_ireplace('"', '', $pass);
$pass = str_ireplace('#', '', $pass);
$pass = str_ireplace('/', '', $pass);
$pass = str_ireplace('=', '', $pass);
$pass = filter_var($pass, FILTER_SANITIZE_SPECIAL_CHARS);
// echo '<br>'. $pass;exit();
$pass = md5($pass);
// echo $pass; exit();
// echo $pass; exit;
// echo $hash . '<br />'; //      $2y$11$VWjsiQG3cwASWxcDu4XQyOKifKFSWxoAVIL0yd8KJ4laPfDsWz20.

// $isValid = validate_pass($hash, $pass);

// echo $isValid ?  'valida' : 'no valida';

// exit;


    # code...



$cekuser = mysqli_query($conexion, "SELECT * FROM user WHERE email = '$username'");
$jumlah = mysqli_num_rows($cekuser);
$hasil = mysqli_fetch_array($cekuser);
$ip = ambil_ip();
if($jumlah == 0) {
    header('location: ../account/?msgr=Email '.$username.' no esta registrado!!');
}   else if ($pass <> $hasil['password']) {
    header('location: ../account/?msgr=La contraseña que ingresó es incorrecta!');
}   else {
    $k = mysqli_query($conexion, "UPDATE `user` SET `ip`='$ip' WHERE email='$username'");
    $_SESSION['email'] = $username;
    // echo $username .' ' .$hasil['email']; 
    header('location: '.$_SESSION['DOCUMENT ROOT'].'/');
    // if (isset($_SESSION['email'])) {
        // echo $_SESSION['email'];
    // }
}   
}
}else{
    header('location: ../account/?msgr=Por favor rellene todos los campos');
}



?>