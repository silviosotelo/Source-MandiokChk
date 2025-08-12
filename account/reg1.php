<?php 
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
date_default_timezone_set("America/Mexico_City");

$hora = date("h") . ':' . date("i") . ':' . date("s") . ' ' . date("A");
$fecha = date('d/m/Y');

include("../config.php");
$email = $_GET['email'];
$email = mysqli_real_escape_string($conexion, $email);
$pass = mysqli_real_escape_string($conexion, $_GET['password']);
$pass = $pass;
$ic = mysqli_real_escape_string($conexion, $_GET['invite_code']);
$cekic=mysqli_query($conexion, "SELECT * FROM `invitecode` WHERE Num = '".$ic."' AND Registered = 1");
$ip = ambil_ip();
while($row = mysqli_fetch_assoc($cekic)){
                        $author = $row['Author'];                    
                        $berapa = $row['Registered'];                    
                    }
if ($berapa == 1) {
mysqli_query($conexion, "INSERT INTO user (email,password,credits,banned,admin,orders,regby,invitecode,registerdate) VALUES('$email','$pass',12,0,2,0,'$author','$ic','$fecha | $hora')");
mysqli_query($conexion, "UPDATE invitecode SET Registered=0, Regby='$email' WHERE Num='$ic'");
header('location: ../account/?success');
$k = mysqli_query($conexion, "UPDATE `user` SET `ip_reg`='$ip' WHERE email='$email'");
} else if ($berapa == 0) {
$cekicpaid=mysqli_query($conexion, "SELECT * FROM `invitecodepaid` WHERE Num = '".$ic."' AND Registered = 1");
while($rowpaid = mysqli_fetch_assoc($cekicpaid)){
                        $authorpaid = $rowpaid['Author'];                    
                        $berapapaid = $rowpaid['Registered'];                    
                    }
if ($berapapaid == 1) {
mysqli_query($conexion, "INSERT INTO user (email,password,credits,banned,admin,orders,regby,invitecode,registerdate) VALUES('$email','$pass',50,0,0,0,'$authorpaid','$ic','$fecha | $hora')");
mysqli_query($conexion, "UPDATE invitecodepaid SET Registered=0, Regby='$email' WHERE Num='$ic'");
header('location: account/?success');
$k = mysqli_query($conexion, "UPDATE `user` SET `ip_reg`='$ip' WHERE email='$email'");
} else if ($berapapaid == 0) {
$cekicforpaid=mysqli_query($conexion, "SELECT * FROM `invitecodeforpaid` WHERE Num = '".$ic."' AND Registered = 1");
while($rowforpaid = mysqli_fetch_assoc($cekicforpaid)){
                        $authorforpaid = $rowforpaid['Author'];                    
                        $berapaforpaid = $rowforpaid['Registered'];                    
                    }
                    
if($berapaforpaid == 1){
mysqli_query($conexion, "INSERT INTO user (email,password,credits,banned,admin,orders,regby,invitecode,registerdate) VALUES('$email','$pass',350,0,6,0,'$authorforpaid','$ic','$fecha | $hora')");
mysqli_query($conexion, "UPDATE invitecodeforpaid SET Registered=0, Regby='$email' WHERE Num='$ic'");
header('location: ../account/?success');
$k = mysqli_query($conexion, "UPDATE `user` SET `ip_reg`='$ip' WHERE email='$email'");
} else if ($berapaforpaid == 0) {
  $cekicfortest=mysqli_query($conexion, "SELECT * FROM `invitecodefortest` WHERE Num = '".$ic."' AND Registered = 1");
  while ($rowfortest = mysqli_fetch_assoc($cekicfortest)) {
                        $authorfortest = $rowfortest['Author'];                    
                        $berapafortest = $rowfortest['Registered'];
                    }
}

if ($berapafortest == 1) {
mysqli_query($conexion, "INSERT INTO user (email,password,credits,banned,admin,orders,regby,invitecode,registerdate) VALUES('$email','$pass',40,0,5,0,'$authorfortest','$ic','$fecha | $hora')");
mysqli_query($conexion, "UPDATE invitecodefortest SET Registered=0, Regby='$email' WHERE Num='$ic'");
header('location: ../account/?success');
$k = mysqli_query($conexion, "UPDATE `user` SET `ip_reg`='$ip' WHERE email='$email'");
  
}



else if($berapaforpaid == 0){
header('location: ../account/?invalid');
} else if (empty($berapaforpaid)) {
header('location: ../account/?invalid');
}
} else if (empty($berapapaid)) {
header('location: ../account/?invalid');
}
} else if (empty($berapa)) {
header('location: ../account/?invalid');
} else if (empty($berapafortest)) {
header('location: ../account/?invalid');
}
?>