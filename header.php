<?php error_reporting(0) ?>
<?php

session_start();

if (empty($_SESSION['email'])){
header('location: ../account'); 
}
$card=3;
$free=3;
$acc=0;
include('config.php');
  $queryw = "SELECT * FROM news WHERE id IN(SELECT MAX(id) FROM news)";
                    $exew = mysql_query($queryw);
                    while($roww = mysql_fetch_assoc($exew)){
                        $news = $roww['message']; 
                       
                    }
                    $email = $_SESSION['email'];
                    $query = "SELECT * FROM user WHERE email='$email'";
                    $exe = mysql_query($query);
                    $no = 1;
                    while($row = mysql_fetch_assoc($exe)){
                        $invite = $row['regby']; 
                        $credits = $row['credits'];    
                        $banned = $row['banned'];
                        $ip = $row['ip']; 
                        $ipreg = $row['ip_reg']; 
                        $admin = $row['admin']; 
                        $orders = $row['orders']; 
                    }
$cekuser = mysql_query("SELECT * FROM user WHERE email = '".$_SESSION["email"]."'");
$jumlah = mysql_num_rows($cekuser);
if($jumlah == 0) {
session_destroy();
header('location: account/');
}
if ($banned == 1) {
session_destroy();
header('location: account/?banned');
}

?>
