<?php error_reporting(0) ?>
<?php

session_start();
ob_start();

if (empty($_SESSION['email'])){
header('location: account');
// echo $_SESSION['email'];
// echo "hola"; die(); 
}
$card=3;
$free=3;
$acc=0;
include('config.php');
  $queryw = "SELECT * FROM news WHERE id IN(SELECT MAX(id) FROM news)";
                    $exew = mysqli_query($conexion, $queryw);
                    while($roww = mysqli_fetch_assoc($exew)){
                        $news = $roww['message']; 
                       
                    }
                    $email = $_SESSION['email'];
                    $query = "SELECT * FROM user WHERE email='$email'";
                    $exe = mysqli_query($conexion, $query);
                    $no = 1;
                    while($row = mysqli_fetch_assoc($exe)){
                        $invite = $row['regby']; 
                        $credits = $row['credits'];    
                        $banned = $row['banned'];
                        $ip = $row['ip']; 
                        $ipreg = $row['ip_reg']; 
                        $admin = $row['admin']; 
                        $orders = $row['orders'];
                        $facebook = $row['face'];
                    }
$cekuser = mysqli_query($conexion, "SELECT * FROM user WHERE email = '".$_SESSION["email"]."'");
$jumlah = mysqli_num_rows($cekuser);
if($jumlah == 0) {
session_destroy();
header('location: account/');
}
if ($banned == 1) {
session_destroy();
header('location: account/?banned');
}

?>
<?php
$date = date("d/m/Y");
?>

<?php

$totaluser = mysqli_query($conexion, "SELECT * FROM user");
$totaluser = mysqli_num_rows($totaluser);
$paiduser = mysqli_query($conexion, "SELECT * FROM user WHERE admin=2");
$paiduser = mysqli_num_rows($paiduser);
$freeuser = mysqli_query($conexion, "SELECT * FROM user WHERE admin=0");
$freeuser = mysqli_num_rows($freeuser);
$vendedor = mysqli_query($conexion, "SELECT * FROM user WHERE admin=3");
$vendedor = mysqli_num_rows($vendedor);
$donador = mysqli_query($conexion, "SELECT * FROM user WHERE admin=4");
$donador = mysqli_num_rows($donador);
$banned = mysqli_query($conexion, "SELECT * FROM user WHERE banned=1");
$banned = mysqli_num_rows($banned);
if($admin==0){
$type='Free User';
}
if($admin==1){
$type='SuperAdmin';
}
if($admin==2){
$type='PremiunMember';
}
if($admin==3){
$type='SuperSeller';
}
if($admin==4){
$type='Donor';
}
if($admin==5){
$type='Tester';
}
if($admin==6){
$type='VIP';
}
?>