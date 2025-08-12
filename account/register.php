<?php
session_start();
error_reporting(0);
if ($_SESSION['email']) {
header('location: ../');
} 
include'../config.php';
if ($_POST['harusrespw'])  {
date_default_timezone_set("America/Mexico_City");
$pass="1A2B4HTjsk5kwhadbwlff"; $panjang='8'; $len=strlen($pass); 
$start=$len-$panjang; $xx=rand('0',$start); 
$yy=str_shuffle($pass); 
$passwordbaru=substr($yy, $xx, $panjang);

$email = trim(strip_tags($_POST['emailres']));
$email = str_ireplace("'", '', $email);
$email = str_ireplace('"', '', $email);
$email = str_ireplace('#', '', $email);
$email = str_ireplace('/', '', $email);
$email = str_ireplace('=', '', $email);
$email = filter_var($email, FILTER_SANITIZE_EMAIL);

$email = filter_var($email, FILTER_SANITIZE_SPECIAL_CHARS);
$password = mysqli_real_escape_string($conexion, htmlentities(($passwordbaru)));
$password = str_ireplace("'", '', $password);
$password = str_ireplace('"', '', $password);
$password = str_ireplace('#', '', $password);
$password = str_ireplace('/', '', $password);
$password = str_ireplace('=', '', $password);

$password = md5(md5(md5(md5(md5(md5(md5(md5(md5(md5(md5($password)))))))))));

$datetime=date("h:i:s-j-M-Y");

// mencari alamat email si user
$query = "SELECT * FROM user WHERE email ='$email'";
$hasil = mysqli_query($conexion, $query);
$data  = mysqli_fetch_array($hasil);
$cek = mysqli_num_rows($hasil);
$alamatEmail = strip_tags($data['email']);
if ($cek == 1) {

// title atau subject email
$title  = "Una nueva contraseña para su cuenta CCH-ID";
// isi pesan email disertai password
$pesan  = "Tenemos que restablecer su cuenta CCH-ID: ".$email." Y puede volver a conectarse a nuestra web \n\n 
Detalles de tu cuenta :\n  \n 
Su nueva contraseña es : ".$passwordbaru."\n\n";
// header email berisi alamat pengirim
$header = "From: CCH <noreply@CCH-ID.NET>";
// mengirim email
$kirimEmail = mail($alamatEmail, $title, $pesan, $header);
// cek status pengiriman email
if ($kirimEmail) { 

    // update password baru ke database (jika pengiriman email sukses)
    $query = "UPDATE user SET password='$password' WHERE email = '$email'";
    $hasil = mysqli_query($conexion, $query);

if ($hasil) {
header('location: ../account/?respw');
}else{
header('location: ../account/?msgr=Error');
}
}else{
header('location: ../account/?msgr=Email Not Found!');
}
}
}
?>
<!DOCTYPE html>
<html lang="en">
  

<head><meta http-equiv="Content-Type" content="text/html; charset=euc-jp">
	<link rel="icon" type="image/png" href="../favicon.png" />

    
    <title>Registro | MandiokChk</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Bootstrap core CSS -->
    <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet">

	<!-- Font Awesome -->
	<link href="../css/font-awesome.min.css" rel="stylesheet">
	<link href="../assets/plugins/font-awesome/css/font-awesome.css" rel="stylesheet" type="text/css" />
	
	<!-- Perfect -->
	<link href="../css/app.min.css" rel="stylesheet">
	
	<!-- BOTONES -->
	<link href="css/botones.css" rel="stylesheet">
	
	<style>

        body{
            background: #131A22;
            }
    </style>
  </head>

  <body>
      <div id="fondo"></fondo>
	<div class="login-wrapper">
		<div class="text-center">
			<h2 class="fadeInUp animation-delay10" style="font-weight:bold; color: whitesmoke">
				<img src="../assets/img/mchk.png" width="500" height="95"/>
			</h2>
	    </div>
		<div class="login-widget animation-delay1">	
			<div class="panel panel-default" style="color: #A6A6A7!important;">
				<div class="panel-heading" style="background-color: #0D1218!important; color: whitesmoke;">
					<i class="fa fa-plus-circle fa-lg"></i> Registro
				</div>
				<div class="panel-body" style="background-color: #1F262D; box-shadow: 5px 10px #888888;-webkit-box-shadow: 10px 18px 42px -15px rgba(0,0,0,0.75);
-moz-box-shadow: 10px 18px 42px -15px rgba(0,0,0,0.75);
box-shadow: 10px 18px 42px -15px rgba(0,0,0,0.75);
border: none!important;
border-color: transparent!important;">
					<form class="form-login" method="post" action="reg.php" id="basicForm" autocomplete="off">
						<div class="form-group">
							<label>Usuario</label>
							<input type="text" pattern="[A-Za-z0-9_-]{1,15}" required placeholder="Ingresa tu usuario" name="email" class="form-control input-sm bounceIn animation-delay2" style="
							background-color: #1F262D;
							border: none;
							padding: 5px 0;
							margin: 5px 0;
							box-shadow: none;
							border-bottom: 1px solid #131A22;
							color: whitesmoke;
							" required/>
						</div><!-- /form-group -->
						<div class="form-group">
							<label>Contraseña</label>
							<input type="password" pattern="[A-Za-z0-9_-]{1,20}" required placeholder="*********" name="password" class="form-control input-sm bounceIn animation-delay3" style="
							background-color: #1F262D;
							border: none;
							padding: 5px 0;
							margin: 5px 0;
							box-shadow: none;
							border-bottom: 1px solid #131A22;
							color: whitesmoke;" required/>
						</div><!-- /form-group -->
						<div class="form-group">
							<label>Key (Para obtener una contáctame en <a target="_blank" class="primary-font login-link" href="https://t.me/mandiokchk">Telegram</a>.)</label>
							<input type="text" name="invite_code" pattern="[A-Za-z0-9_-]{1,20}" required placeholder="MANDIOK-XXXXXXXXXXXX" class="form-control input-sm bounceIn animation-delay5" style="
							background-color: #1F262D;
							border: none;
							padding: 5px 0;
							margin: 5px 0;
							box-shadow: none;
							border-bottom: 1px solid #131A22;
							color: whitesmoke;">
						</div><!-- /form-group -->
						<div class="seperator"></div>
						<div class="form-group">
							<div class="controls">
								¿Ya tienes una cuenta? <a href="login.php" class="primary-font login-link">Ingresar</a>
							</div>
						</div><!-- /form-group -->
							
						<hr/>
						<div class="form-group">
							<div class="controls text-right">
								<button class="button button-inline button-small button-inverse">Registrarse</button>
							</div>
						</div><!-- /form-group -->
					</form>
				</div>
			</div><!-- /panel -->
		</div><!-- /login-widget -->
	</div><!-- /login-wrapper -->
	
    <!-- Le javascript
    ================================================== -->
    <!-- Placed at the end of the document so the pages load faster -->
    
    <!-- Jquery -->
	<script src="../js/jquery-1.10.2.min.js"></script>
    
    <!--Bootstrap-->
    <script src="../bootstrap/js/bootstrap.min.js"></script>
   
	<!-- Modernizr -->
	<script src='../js/modernizr.min.js'></script>
	
	<!-- Pace -->
	<script src='../js/pace.min.js'></script>
	
	<!-- Popup Overlay -->
	<script src='../js/jquery.popupoverlay.min.js'></script>
	
	<!-- Slimscroll -->
	<script src='../js/jquery.slimscroll.min.js'></script>
	
	<!--Cookie-->
	<script src='../js/jquery.cookie.min.js'></script>

	<!--Perfect-->
	<script src="../js/app/app.js"></script>
  </body>

</html>
