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
$code2 = RandUnik('4');
$code3 = RandUnik('4');
$ic = 'TEST-MCHK-'.$code2.'-'.$code3;
if($admin == 0){
header("location: ../keytest/?msg=Error: Usted es un usuario Free");
exit;
}
if($credits < 100) { 
header("location: ../keytest/?msg=Error: Crédito insuficiente");
exit;
}else{
$date = date("Y/d/m");
mysqli_query($conexion, "INSERT INTO `invitecodefortest`(`Num`, `Author`, `Registered`, `Date`, `Regby`) VALUES ('$ic','$email','1','$date','0')");
mysqli_query($conexion, "UPDATE user SET credits=credits-100 WHERE email = '$email'");
header("location: ../keytest/?ic=$ic");
exit;
}
 
 ?>