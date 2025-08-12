<?php

session_start();

if (empty($_SESSION['email'])) {
header('location: ../account'); 
}

include('../config.php');
                      $email = mysqli_real_escape_string($conexion, $_SESSION['email']);
                    $query = "SELECT * FROM user WHERE email='$email'";
                    $exe = mysqli_query($conexion, $query);
                    $no = 1;
                    while($row = mysqli_fetch_assoc($exe)){
                        $invite = $row['regby']; 
                        $credits = $row['credits'];    
                        $banned = $row['banned'];                    
                        $admin = $row['admin']; 
                    }
function RandUnik($panjang) { 
   $pstring = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz"; 
   $plen = strlen($pstring); 
      for ($i = 1; $i <= $panjang; $i++) { 
          $start = rand(0,$plen); 
          $unik.= substr($pstring, $start, 1); 
      } 
 
    return $unik; 
} 
function RandUni($panjang) { 
   $pstring = "0123456789abcdefghijklmnopqrstuvwxyz"; 
   $plen = strlen($pstring); 
      for ($i = 1; $i <= $panjang; $i++) { 
          $start = rand(0,$plen); 
          $unik.= substr($pstring, $start, 1); 
      } 
 
    return $unik; 
} 
$code2 = RandUnik('6');
$code3 = RandUnik('6');
$ic = 'MANDIOK-'.$code2.''.$code3;
if($admin == 0){
header("location: ../keyvip/?msg=Error!!! Usted es un usuario Free");
exit;
}
if($credits < 500) { 
header("location: ../keyvip/?msg=Error. Crédito insuficiente");
exit;
}else{
$date = date("Y/d/m");
mysqli_query($conexion, "INSERT INTO `invitecodeforpaid`(`Num`, `Author`, `Registered`, `Date`, `Regby`) VALUES ('$ic','$email','1','$date','0')");
mysqli_query($conexion, "UPDATE user SET credits=credits-350 WHERE email = '$email'");
header("location: ../keyvip/?ic=$ic");
exit;
}
 
 ?>