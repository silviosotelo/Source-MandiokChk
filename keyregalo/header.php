<?php error_reporting(0) ?>
<?php

session_start();

if (empty($_SESSION['email'])){
header('location: ../account'); 
}
$card=3;
$free=3;
$acc=0;
include('../config.php');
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
                    }
$cekuser = mysqli_query($conexion, "SELECT * FROM user WHERE email = '".$_SESSION["email"]."'");
$jumlah = mysqli_num_rows($cekuser);
if($jumlah == 0) {
session_destroy();
header('location: ../account/');
}
if ($banned == 1) {
session_destroy();
header('location: ../account/?banned');
}

?>
<html>
<head><meta http-equiv="Content-Type" content="text/html; charset=gb18030">

<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"/>
<meta name="apple-mobile-web-app-capable" content="yes"/>
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent"/>
<meta name="robots" content="noindex"/>
<!--[if IE]>
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<![endif]-->
<!-- <script type="text/javascript" src="../assets/alien07/js/jquery.min.js"></script>
<script type="text/javascript" src="../assets/alien07/js/jquery.easing.min.js"></script>
<script type="text/javascript" src="../assets/alien07/js/bootstrap.min.js"></script>
<script type="text/javascript" src="../assets/alien07/js/jquery.nicescroll.min.js"></script>
<script type="text/javascript" src="../assets/alien07/js/jquery.gritter.min.js"></script>
<script type="text/javascript" src="../assets/alien07/js/eakroko.min.js"></script>
<script type="text/javascript" src="../assets/alien07/js/application.min.js"></script>
<script type="text/javascript" src="../assets/alien07/checkers.js"></script>
<script type="text/javascript" src="../assets/alien07/extrap.js"></script>
<link rel="stylesheet" href="../assets/plugins/bootstrap/css/bootstrap.css" />
<link rel="stylesheet" href="../assets/css/style.css" />
<link rel="stylesheet" href="../assets/css/main.css" />
<link rel="stylesheet" href="../assets/css/MoneAdmin.css" />
<link rel="stylesheet" href="../assets/plugins/Font-Awesome/css/font-awesome.css" />
<link href="../assets/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
<link href="../assets/css/layout2.css" rel="stylesheet" />
<link href="../assets/plugins/flot/examples/examples.css" rel="stylesheet" />
<link rel="stylesheet" href="../assets/plugins/timeline/timeline.css" /> -->
<!--[if lt IE 9]>
<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
<script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
<![endif]-->

