<?php 
session_start();
include("../../config.php");
$email = $_SESSION['email'];
if(empty($email)){
header('location: /account'); 
}
$gc = trim($_POST['redeem']);
if(empty($gc)){
header('location: ../'); 
}
$cekgc = mysqli_query($conexion, 'SELECT * FROM `giftcode` WHERE num = "'.mysqli_real_escape_string($conexion, $gc).'"');
 while($row = mysqli_fetch_assoc($cekgc)){
                        $author = $row['author'];                    
                        $reg = $row['registered'];                    
                        $amount = $row['amount'];                    
                    }
if ($reg == 1) {
mysqli_query($conexion, "UPDATE user SET credits=credits+'$amount' WHERE email='$email'");
mysqli_query($conexion, "UPDATE giftcode SET registered=0, amount=0, regby='$email' WHERE num='".mysqli_real_escape_string($conexion, $gc)."'");
header('location: ../');
}else if ($reg == 0) {
header('location: ../');
}else if(empty($reg)) {
header('location: ../');
}
?>