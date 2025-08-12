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
                        $credits = $row['credits'];
                    }
                    // echo $credits; exit();
                    
function RandUnik($panjang) { 
   $pstring = "0123456789ABCDEFGHIJKLMZ"; 
   $plen = strlen($pstring); 
      for ($i = 1; $i <= $panjang; $i++) { 
          $start = rand(0,$plen); 
          $unik.= substr($pstring, $start, 1); 
      } 
 
    return $unik; 
} 
function RandUni($panjang) { 
   $pstring = "0123456789ABCDEFGHIJKLMZ"; 
   $plen = strlen($pstring); 
      for ($i = 1; $i <= $panjang; $i++) { 
          $start = rand(0,$plen); 
          $unik.= substr($pstring, $start, 1); 
      } 
 
    return $unik; 
} 
$code = RandUnik('4');
$code2 = RandUnik('4');
$code3 = RandUnik('4');
$ic = 'GIFT-MCHK-'.$code.'-'.$code2.'-'.$code3;
  if ($credits < 12) { 
header("location: ../keyfree/?msg=Error. Tus créditos son insuficientes");
   } else {
 $date = Date("Y/m/d");
mysqli_query($conexion, "INSERT INTO `invitecode`(`Num`, `Author`, `Registered`, `Date`, `Regby`) VALUES ('$ic','$email','1','$date','0')");
mysqli_query($conexion, "UPDATE user SET credits=credits-12 WHERE email = '$email'");
header("location: ../keyfree/?ic=$ic");
exit;
}?>