<?php
session_start();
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
include'config.php';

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

$hash = get_hash($_POST['pass']);
echo $hash . '<br />'; //      $2y$11$VWjsiQG3cwASWxcDu4XQyOKifKFSWxoAVIL0yd8KJ4laPfDsWz20.

$isValid = validate_pass($hash, "miPassword");
echo $isValid ? 'válida' : 'no válida'; // válida
exit;

// if(!empty($_POST['pass'])){
// if(!empty($_POST['mail'])){
// $username = $_POST['mail'];
// $username = mysql_real_escape_string($username);
// $pass = $_POST['pass'];
// $pass = $pass;
// $cekuser = mysql_query("SELECT * FROM user WHERE email = '$username'");
// $jumlah = mysql_num_rows($cekuser);
// $hasil = mysql_fetch_array($cekuser);
// $ip = ambil_ip();
// if($jumlah == 0) {
// header('location: ../account/login/?msgr=Ups!! Email '.$username.' Is Not Registered!!');
// } else {
// if($pass <> $hasil['password']) {
// header('location: ../account/login/?msgr=Ups!! Password You Enter Is Wrong!');
// } else {
// $_SESSION['email'] = $username;
// $k = mysql_query("UPDATE `user` SET `ip`='$ip' WHERE email='$username'");
// header('location: /');
// }
// }
// }else{
// header('location: ../account/login/?msgr=Ups!! Email Is Empty!');
// }
// }else{
// header('location: ../account/login/?msgr=Ups!! Password Is Empty!');
// }
?>