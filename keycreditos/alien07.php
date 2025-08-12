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
   $pstring = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz"; 
   $plen = strlen($pstring); 
      for ($i = 1; $i <= $panjang; $i++) { 
          $start = rand(0,$plen); 
          $unik.= substr($pstring, $start, 1); 
      } 
 
    return $unik; 
} 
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
                    $amount = $_POST['amount'];
                    if(empty($amount)){
                    header('location: ../keycreditos/?msg=El monto está vacío'); 
                    exit;
                    }
                    if($amount == 0){
                    header('location: ../keycreditos/?msg=Por favor introduzca un monto'); 
                    exit;
                    }
$code = RandUnik('4');
$code2 = RandUnik('4');
$code3 = RandUnik('4');
$gc = 'MANDIOK-'.$code.''.$code2.''.$code3;
  if ($credits < $amount) { 
header("location: ../keycreditos/?msg=Error: No tienes suficientes créditos");
exit;
   } else {
 $date = Date("Y/d/m");
mysqli_query($conexion, "INSERT INTO `giftcode`(`num`, `author`, `amount`, `registered`, `date`, `regby`) VALUES ('$gc','$email','$amount','1','$date','0')");
mysqli_query($conexion, "INSERT INTO `invitecodeforpaid`(`Num`, `Author`, `Registered`, `Date`, `Regby`) VALUES ('$ic','$email','1','$date','0')");
mysqli_query($conexion, "UPDATE user SET credits=credits-'$amount' WHERE email = '$email'");
header("location: ../keycreditos/?gc=$gc");
exit;
}?>