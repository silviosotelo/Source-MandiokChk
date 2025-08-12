
<?php
// session_start();
ob_start();
error_reporting(0);
if (isset($_SESSION['email'])) {
header('location: '.$_SESSION['DOCUMENT ROOT'].'/');
} 
require '../config.php';
if (isset($_POST['harusrespw']))  {
date_default_timezone_set("America/Mexico_City");
$pass="1A2B4HTjsk5kwhadbwlff"; $panjang='8'; $len=strlen($pass); 
$start=$len-$panjang; $xx=rand('0',$start); 
$yy=str_shuffle($pass); 
$passwordbaru=substr($yy, $xx, $panjang);

$email = $_POST['emailres'];
$email = str_ireplace("'", '', $email);
$email = str_ireplace('"', '', $email);
$email = str_ireplace('#', '', $email);
$email = str_ireplace('/', '', $email);
$email = str_ireplace('=', '', $email);
$email = filter_var($email, FILTER_SANITIZE_EMAIL);
$email = filter_var($email, FILTER_SANITIZE_SPECIAL_CHARS);


$email = trim(strip_tags($email));
$password = mysqli_real_escape_string(htmlentities($passwordbaru));
$datetime=date("Y/m/d");

// mencari alamat email si user
$query = "SELECT * FROM user WHERE email ='$email'";
$hasil = mysqli_query($conexion, $query);
$data  = mysqli_fetch_array($hasil);
$cek = mysqli_num_rows($hasil);
$alamatEmail = strip_tags($data['email']);
if ($cek == 1) {

// title atau subject email
$title  = "Recuperación de contraseña - BDeus CHK";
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
    
    <title>Ingresar | MandiokChk</title>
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
	
	<!-- Buttons -->
	<link href="css/botones.css" rel="stylesheet">

	        <script src="../css/sweetalert.min.js"></script>
    <link href="../css/sweetalert.css" rel="stylesheet" type="text/css"/>
	
	
     <style>

        body{
            background-color: #1f1f1f;
            }

</style>
    </style>
  </head>

  <body>
   	    <!--<script>
       swal({   title: "MandiokChk", 
             text: 'Mantenimieto: No intentes entrar, no nos hacemos responsables si pierdes tus créditos. ',
              timer: 5000,   
             confirmButtonColor:  "red",
             showConfirmButton: true });
    </script>-->
    <div id="fondo"></fondo>
	<div class="login-wrapper">
		<div class="text-center">
			<h2 class="fadeInUp animation-delay8" style="font-weight:bold; color: whitesmoke">
				
				<img src="../assets/img/mchk.png" width="750" height="120"/>
			</h2>
		</div>
		<div class="login-widget animation-delay1">	
			<div class="panel panel-default" style="color: transparent;">
				<div class="panel-heading clearfix" style="
border: #1f1f1f;
border-color: #1f1f1f;
color: whitesmoke!important;
background-color: #1f1f1f;
				">
					<div class="pull-left">
						<i class="fa fa-lock fa-lg"></i> Login
					</div>

					<div class="pull-right">
						<span style="font-size:11px;">¿Aún no tienes cuenta?   </span>
						<a class="btn btn-default btn-xs login-link" href="register.php" style="margin-top:-2px; margin-left: 4px; background-color: #1f1f1f; color: whitesmoke!important"><i class="fa fa-plus-circle"></i> Registrarse</a>
					</div>
				</div>
				<div class="panel-body" style="background-color: #1f1f1f; box-shadow: 5px 10px #888888;-webkit-box-shadow: 10px 18px 42px -15px rgba(0,0,0,0.75);
-moz-box-shadow: 10px 18px 42px -15px rgba(0,0,0,0.75);
box-shadow: 10px 18px 42px -15px rgba(0,0,0,0.75);
border: #1f1f1f!important;
border-color: #1f1f1f;

				">
					<form class="form-login" method="post" action="login.php" id="basicForm">
					    
					    
<?php
$invalid = $_GET['invalid'];
$success = $_GET['success'];
$bad = $_GET['bad'];
$msg = $_GET['msg'];
$ban = $_GET['banned'];
if (isset($invalid)) {
echo '<div class="alert alert-danger">
<a href="#" class="close" data-dismiss="alert">&times;</a>
Invalid Invite Code. </div>';
} else if (isset($success)) {
echo '<div class="alert alert-success">
<a href="#" class="close" data-dismiss="alert">&times;</a>
Tu cuenta ha sido registrada correctamente. ¡Bienvenido a MandiokChk! </div>';
} else if ($bad) {
echo '<div class="alert alert-danger">
<a href="#" class="close" data-dismiss="alert">&times;</a>
Usuario no registrado. </div>';
} else if ($msg) {
echo '<div class="alert alert-warning">';
echo '<a href="#" class="close" data-dismiss="alert">&times;</a>';
echo $msg.' </div>';
} else if (isset($ban)) {
echo '<div class="alert alert-danger">';
echo '<a href="#" class="close" data-dismiss="alert">&times;</a>';
echo 'Has sido baneado. Contacta al <a href="https://t.me/mandiokdev" target="_blank">administrador</a> si crees que es un error.</div>';
}
?>
<?php
$msgd = $_GET['msgr'];
if (isset($_GET['respw'])) {
echo '<div class="alert alert-success">
<button type="button" class="close" data-dismiss="alert">x/button>
<b>Nota: </b>Exito! Por favor, compruebe su bandeja de entrada.</div>';
}
if ($msgd) {
echo '<div class="alert alert-danger">
<button type="button" class="close" data-dismiss="alert"></button>
<b>Nota: </b>'.$msgd.' </div>';
}
?> 
					    
					    
						<div class="form-group">
							<label style="color: whitesmoke!important">Usuario</label>
							<input type="text" pattern="[A-Za-z0-9_-@.]{1,15}" placeholder="Ingresa tu usuario" name="mail" required class="form-control input-sm bounceIn animation-delay2" style="
							background-color: transparent;
							border: none;
							padding: 5px 0;
							margin: 5px 0;
							box-shadow: none;
							/*border-bottom: 1px solid #2A2E44;*/
							color: whitesmoke!important


							">
						</div>
						<div class="form-group">
							<label style="color: whitesmoke!important">Contraseña</label>
							<input type="password" pattern="[A-Za-z0-9_-@-.]{1,15}" placeholder="*********" name="pass" required class="form-control input-sm bounceIn animation-delay4" style="
							background-color: transparent;
							border: none;
							padding: 5px 0;
							margin: 5px 0;
							box-shadow: none;
							/*border-bottom: 1px solid #2A2E44;*/
							color: whitesmoke!important
							">
							<input name="do" value="login" type="hidden"><input name="key" value="14A9T3MMTTNAR0MA" type="hidden" style="
							background-color: transparent;
							border: none;
							padding: 5px 0;
							margin: 5px 0;
							box-shadow: none;
							/*border-bottom: 1px solid #2A2E44;*/
							color: whitesmoke!important
							">
						</div>
						<div class="form-group" style="color: whitesmoke!important">
							<label class="label-checkbox inline" style="color: whitesmoke!important">
								<input name="rememberme" value="1" type="checkbox" class="regular-checkbox chk-delete" >
								<span class="custom-checkbox info bounceIn animation-delay4"></span>
							</label>
							Recordarme	
						</div>
		
						<br/>
							
						<button type="submit" class="button button-inline button-small button-inverse">Ingresar</button>
					</form>
				</div>
				</div>
			</div><!-- /panel -->
		</div><!-- /login-widget -->
	</div><!-- /login-wrapper -->

    <!-- Le javascript
    ================================================== -->
    <!-- Placed at the end of the document so the pages load faster -->
    
    <!-- Jquery -->
	<script src="../js/jquery-1.10.2.min.js"></script>
    
    <!-- Bootstrap -->
    <script src="../bootstrap/js/bootstrap.min.js"></script>
   
	<!-- Modernizr -->
	<script src='../js/modernizr.min.js'></script>
   
    <!-- Pace -->
	<script src='../js/pace.min.js'></script>
   
	<!-- Popup Overlay -->
	<script src='../js/jquery.popupoverlay.min.js'></script>
   
    <!-- Slimscroll -->
	<script src='../js/jquery.slimscroll.min.js'></script>
   
	<!-- Cookie -->
	<script src='../js/jquery.cookie.min.js'></script>

	<!-- Perfect -->
	<script src="../js/app/app.js"></script>
	
	<script src='http://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script>

	<!--<script> alert('Mantenimiento.') </script>-->


  </body>


</html>
