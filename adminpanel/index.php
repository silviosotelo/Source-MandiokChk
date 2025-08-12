<?php
include'../head.php';
?>
<?php
$ic = $_GET['ic'];
$msg = $_GET['msg'];
if ($ic) {
echo '<div class="alert alert-success">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>         
<b>Nota: </b>¡Compra de creditos exitosa! Su Key es: '.$ic.' </div>';
}
if ($msg) {
echo '<div class="alert alert-warning">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>         
<b>Nota: </b>'.$msg.' </div>';
}

$msg = $_GET['msg'];

if ($msg) {
echo '<div class="alert alert-success">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>         
<b>Nota: </b>'.$msg.' </div>';
}
if($admin==0||$admin==2){
?>
<script type="text/javascript">
window.location = "/?msg=JUST CHECK!"
</script>
<?

}


?>

<html lang="en">
  
<!-- Mirrored from endlesstheme.com/Perfect_Admin/profile.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 26 Aug 2017 08:23:02 GMT -->
<head>
    <meta charset="utf-8">
    <title>Admin Panel | MandiokChk</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="img/png" href="../img/keranachk.png">

    <!-- Bootstrap core CSS -->
    <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet">
	
	<!-- Font Awesome -->
	<link href="../css/font-awesome.min.css" rel="stylesheet">

	<!-- Pace -->
	<link href="../css/pace.css" rel="stylesheet">
	
	<!-- Perfect -->
	<link href="../css/app.min.css" rel="stylesheet">
	<link href="../css/app-skin.css" rel="stylesheet">
	
  </head>

  <body class="overflow-hidden">
	<!-- Overlay Div -->
	<div id="overlay" class="transparent"></div>
	
	<a href="#" id="theme-setting-icon"><i class="fa fa-cog fa-lg"></i></a>
	
		<div id="wrapper" class="preload">
		<div id="top-nav" class="fixed skin-6">
			<a href="../" class="brand">
				<span>MandiokChk</span>
				<span class="text-toggle">Checker</span>
			</a><!-- /brand -->					
			<button type="button" class="navbar-toggle pull-left" id="sidebarToggle">
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
			</button>
			<button type="button" class="navbar-toggle pull-left hide-menu" id="menuToggle">
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
			</button>
			
			<span class="col-sm-7"><h5><body>
  <p style="color:#ECF0F1";>
				<marquee><?=$news;?></marquee></p>
</body></h5></span>
			
			
			<ul class="nav-notification clearfix">
				<li class="dropdown">
					<a class="dropdown-toggle" data-toggle="dropdown" href="#">
						<i class="fa fa-envelope fa-lg"></i>
						<span class="notification-label bounceIn animation-delay4">0</span>
					</a>
					<ul class="dropdown-menu message dropdown-1">
						<li><a>No tienes mensajes nuevos</a></li>					  
						<li><a href="#">Ver todos los mensajes.</a></li>					  
					</ul>
				</li>
				<li class="dropdown hidden-xs">
					<a href="#" class="dropdown-toggle" data-toggle="dropdown">
						<i class="fa fa-globe fa-lg"></i>
						<span class="notification-label bounceIn animation-delay5">0</span>
					</a>
					<ul class="dropdown-menu task dropdown-2">
						<li><a href="#">No tienes ninguna notificacion</a></li>					  
						<li><a href="#">Ver todas las notificaciones</a></li>					  
					</ul>
				</li>
				<li class="dropdown">
					<a class="dropdown-toggle" data-toggle="dropdown" href="#">
						<i class="fa fa-bell fa-lg"></i>
						<span class="notification-label bounceIn animation-delay6">1</span>
					</a>
					<ul class="dropdown-menu notification dropdown-3">
						<li><a href="#">Anuncios</a></li>					  
						<li>
							<a href="#">
								<span class="notification-icon bg-success">
									<i class="fa fa-plus"></i>
								</span>
								<span class="m-left-xs">GloriousChecker2019</span>
								<span class="time text-muted">.</span>
							</a>
						</li>
						<li><a href="#">Ver todos los anuncios</a></li>					  
					</ul>
				</li>
				<li class="profile dropdown">
					<a class="dropdown-toggle" data-toggle="dropdown" href="#">
						<strong><?php
						$email = strtoupper($email);
						$email = explode("@",$email);
						$email = explode(".",$email[0]);
						echo ''.$email[0].'';
						?></strong>
						<span><i class="fa fa-chevron-down"></i></span>
					</a>
					<ul class="dropdown-menu">
						<li>
							<a class="clearfix" href="#">
								<img src="../img/user5.jpg" alt="User Avatar">
								<div class="detail">
									<strong><?php
include'../head.php';
?>
<?php
						$email = strtoupper($email);
						$email = explode("@",$email);
						$email = explode(".",$email[0]);
						echo ''.$email[0].'';
						?></strong>
									<p class="grey"><?php echo $type;?></p> 
								</div>
							</a>
						</li>
						<li><a tabindex="-1" href="#" class="main-link"><i class="fa fa-edit fa-lg"></i> Perfil</a></li>
						<li><a tabindex="-1" href="#" class="main-link"><i class="fa fa-eye fa-lg"></i> <?php echo $ip;?></a></li> 
						<li><a tabindex="-1" href="#" class="main-link"><i class="fa fa-credit-card fa-lg"></i> <?php echo $credits;?> Creditos</a></li>
						<?php if($admin==1){ ?><li><a tabindex="-1" href="../adminpanel" class="theme-setting"><i class="fa fa-cogs fa-lg"></i> Admin Panel</a></li><?php } ?>
						
						<li><a tabindex="-1" href="#" class="theme-setting"><i class="fa fa-cog fa-lg"></i> Configuracion</a></li>
						<li class="divider"></li>
						<li><a tabindex="-1" class="main-link logoutConfirm_open" href="#logoutConfirm"><i class="fa fa-lock fa-lg"></i> Salir</a></li>
					</ul>
				</li>
			</ul>
		</div><!-- /top-nav-->
		
		<aside class="fixed skin-6">
			<div class="sidebar-inner scrollable-sidebar">
				<div class="size-toggle">
					<a class="btn btn-sm" id="sizeToggle">
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</a>
					<a class="btn btn-sm pull-right logoutConfirm_open"  href="#logoutConfirm">
						<i class="fa fa-power-off"></i>
					</a>
				</div><!-- /size-toggle -->	
				<div class="user-block clearfix">
					<img src="../img/user5.jpg" alt="User Avatar">
					<div class="detail">
						<strong><?php
						include'../head.php';
						?><?php
						$email = strtoupper($email);
						$email = explode("@",$email);
						$email = explode(".",$email[0]);
						echo ''.$email[0].'';
						?></strong><span class="badge badge-danger m-left-xs bounceIn animation-delay4"><?php echo $type;?></span>
						<ul class="list-inline">
							<li><a href="profile.html">Perfil</a></li>
							<li><a href="inbox.html" class="no-margin">Mensajes</a></li>
						</ul>
					</div>
				</div><!-- /user-block -->
				<div class="search-block">
					<div class="input-group">
						<span class="input-group-btn">
						</span>
					</div><!-- /input-group -->
				</div><!-- /search-block -->
				<div class="main-menu">
					<?php
include'../menu.php';
?>
			</div><!-- /sidebar-inner -->
		</aside>

		<div id="main-container">
			<div id="breadcrumb">
				<ul class="breadcrumb">
					 <li><i class="fa fa-home"></i><a href="../"> Escritorio</a></li>
					 <li class="active">Admin Panel</li>	 
				</ul>
			</div><!--breadcrumb-->
			<ul class="tab-bar grey-tab">
				<li class="active">
					<a href="#overview" data-toggle="tab">
						<span class="block text-center">
							<i class="fa fa-home fa-2x"></i> 
						</span>
						Inicio
					</a>
				</li>
				<li>
					<a href="#edit" data-toggle="tab">
						<span class="block text-center">
							<i class="fa fa-edit fa-2x"></i> 
						</span>
						Editar Usuarios
					</a>
				</li>
				<li>
					<a href="#message" data-toggle="tab">
						<span class="block text-center">
							<i class="fa fa-envelope fa-2x"></i> 
						</span>	
						Editar Noticias
					</a>
				</li>
				<li>
					<a href="#gift" data-toggle="tab">
						<span class="block text-center">
							<i class="fa fa-gift fa-2x"></i> 
						</span>	
						Codigos De Creditos
					</a>
				</li>
			</ul>
			
			<div class="padding-md">
				<div class="row">
					<div class="col-md-3 col-sm-3">
						<div class="row">
							<div class="col-xs-6 col-sm-12 col-md-6 text-center">
								<a href="#">
									<img src="../img/user5.jpg" alt="User Avatar" class="img-thumbnail">
								</a>
								<div class="seperator"></div>
								<div class="seperator"></div>
							</div><!-- /.col -->
							<div class="col-xs-6 col-sm-12 col-md-6">
								<strong class="font-14"><?php
include'../head.php';
?>
<?php
						$email = strtoupper($email);
						$email = explode("@",$email);
						$email = explode(".",$email[0]);
						echo ''.$email[0].'';
						?></strong>
								<div class="seperator"></div>
								<a class="btn btn-success btn-xs m-bottom-sm"><?php echo $type;?></a>
								<div class="seperator"></div>
							</div><!-- /.col -->
						</div><!-- /.row -->
						<div class="panel m-top-md">
							<div class="panel-body">
								<div class="row">
									<div class="col-xs-4 text-center">
										<span class="block font-14"><?php echo $totaluser;?></span>
										<small class="text-muted">Usuarios Registrados</small>
									</div><!-- /.col -->
									<div class="col-xs-4 text-center">
										<span class="block font-14"><?php echo $paiduser;?></span>
										<small class="text-muted">Usuarios VIP</small>
									</div><!-- /.col -->
									<div class="col-xs-4 text-center">
										<span class="block font-14"><?php echo $vendedor;?></span>
										<small class="text-muted">Vendedores</small>
									</div><!-- /.col -->
								</div><!-- /.row -->
							</div>
						</div><!-- /panel -->
						
						<dl>
							
						</dl>
					</div><!-- /.col -->
					<div class="col-md-9 col-sm-9">
						<div class="tab-content">
							<div class="tab-pane fade in active" id="overview">
								<div class="row">
									
								</div><!-- /panel -->
							</div><!-- /tab1 -->
							<div class="tab-pane fade" id="edit">
								
								<div class="panel panel-default table-responsive">
					<div class="panel-heading">
						Lista De Usuarios
						<span class="label label-info pull-right"><?php echo $totaluser;?> Usuarios</span>
					</div>
					<div class="padding-md clearfix">
						<table class="table table-striped" id="dataTable">
							<thead>
								<tr>
									<th class="center">No</th>
									<th class="center">Usuario</th>
									<th class="center">Estado</th>
									<th class="center">Creditos</th>
									<th class="center">Ip</th>
									<th class="center">Accion</th>
								</tr>
							</thead>
							<tbody>
<?php
             
                    $ndauser = mysql_query ("SELECT email, COUNT(email) FROM user");
$kutuser = mysql_fetch_array($ndauser);
$limituser=$kutuser['COUNT(email)'];
                    $query = "SELECT * FROM user ORDER BY email LIMIT 0,$limituser";
                    $exe = mysql_query($query);
                    $no = 1;
                    while($row = mysql_fetch_assoc($exe)){
                    $statusband=$row['banned'];
                    $mailuser=$row['email'];
                    $cre=$row['credits'];
                    $ip=$row['ip'];
          if($statusband==1){$statusnya='<span class="label label-danger">BANNED</span>';}else{$statusnya='<span class="label label-success">NORMAL</span>';}
                        echo '<tr>';
	                echo '<td class="center">'.$no.'</td>';
	                echo '<td class="center">'.$mailuser.'</td>';
	                echo '<td class="center">'.$statusnya.'</td>';
	                echo'<td class="center"><span class="label label-primary">'.$cre.' <i class="fa fa-money"></i></span></td>';
	                echo'<td class="center"><span class="label label-info"><i class="fa fa-sitemap fa-lg"> '.$ip.'</span></td>';
	                echo '<td class="center"><a class="btn btn-xs btn-success" href="edituser.php?user='.$mailuser.'"><i class="fa fa-edit fa-lg"></i>Editar</a></a></td>';
	                echo '</tr>';
                   
                    $no++;
                    }
?>
</tbody>
</table>
</div>
</div><!-- panel -->
							</div>
							
							
							
							
							<!-- /tab2 -->
							<div class="tab-pane fade" id="message">
								<?php

if(isset($_POST['editnews']) && isset($_POST['message']) && $_POST['message'] != NULL){
$datenya = gmdate("d/m/Y H:i" , time() +3600*7);
mysql_query('UPDATE `news` SET `message` = "'.mysql_real_escape_string($_POST['message']).'", `date` = "'.mysql_real_escape_string($datenya).'" WHERE `id` = "'.mysql_real_escape_string($_GET['id']).'"');
echo '<div class="alert alert-success">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>         
<b>Nota: </b>¡La noticia ha sido editada!</div>';}
if(isset($_POST['posting']) && isset($_POST['message']) && $_POST['message'] != NULL){
$datenya = gmdate("d/m/Y H:i" , time() +3600*7);
mysql_query('INSERT INTO `news` SET `message` = "'.mysql_real_escape_string($_POST['message']).'", `date` = "'.mysql_real_escape_string($datenya).'"');
echo '<div class="alert alert-success">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>         
<b>Note: </b>¡La noticia ha sido creada!</div>';}
if(isset($_GET['delete']) && isset($_GET['id']) && $_GET['id'] != NULL && mysql_result(mysql_query('SELECT COUNT(*) FROM `news` WHERE `id` = "'.mysql_real_escape_string($_GET['id']).'"'), 0)){
mysql_query('DELETE FROM `news` WHERE `id` = "'.mysql_real_escape_string($_GET['id']).'"');
echo '<div class="alert alert-success">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>         
<b>Note: </b>¡La noticia ha sido borrada!</div>';}
?>
<div class="panel panel-default">
<div class="panel-heading">
<i class="icon-table"></i>
<span>Últimas noticias</span>
</div>
<div class="panel-body">
<table class="table table-nomargin table-hover table-bordered">
<thead>
<tr>
<th width="40px" class="center">#</th>
<th>Contenido</th>
<th width="120px" class="center">Fecha (GMT)</th>
<th width="40px" class="center">Accion</th>
</tr>
<?php
             
                    $allnews = mysql_query ("SELECT message, COUNT(message) FROM news");
                    $newsnews = mysql_fetch_array($allnews);
                    $limitnews=$newsnews['COUNT(message)'];
                    $query07 = "SELECT * FROM news ORDER BY id DESC LIMIT $limitnews";
                    $exe07 = mysql_query($query07);
                    $no07 = 1;
                    while($row07 = mysql_fetch_assoc($exe07)){
                    $idnews=$row07['id'];
                    $isipesan=$row07['message'];
                    $datenya=$row07['date'];
                        echo '<tr>';
	                echo '<td class="center">'.$no07.'</td>';
	                echo '<td class="center">'.$isipesan.'</td>';
	                echo '<td class="center">'.$datenya.'</td>';	               
	                echo '<td class="center"><a href="?id='.$idnews.'&edit" onclick="return confirm(\'Estas seguro de Editar?\');">Editar</a>|<a href="?id='.$idnews.'&delete" onclick="return confirm(\'Estas seguro de borrar?\');">Borrar</a></td>';
	                echo '</tr>';
                   
                    $no07++;
                    }
?>
</tbody>
</table>
</div>
</div>
<?php if(isset($_GET['edit']) && isset($_GET['id']) && $_GET['id'] != NULL && mysql_result(mysql_query('SELECT COUNT(*) FROM `news` WHERE `id` = "'.mysql_real_escape_string($_GET['id']).'"'), 0)){ ?>
<div class="panel panel-default">
<div class="panel-heading">
<i class="icon-table"></i>
<span>Editar Noticias</span>
</div>
<div class="panel-body">
<form action="/adminpanel/editnews.php?id=<?php echo $_GET['id'];?>" class="form-horizontal form-bordered form-validate" method="POST">
<div class="form-group input-group">
<span class="input-group-addon">Mensaje</span>
<textarea name="message" class="form-control" placeholder="Type Your Message Here" MAXLENGHT="300"/></textarea>
</div>
<div class="form-actions">
<input type="submit" name="editnews" value="Add News" class="btn btn-danger btn-round" onclick="return confirm(\'Estas seguro de editar?\');"/>
</div>
</form>
</div>
</div>
<?php }
?>
<div class="panel panel-default">
<div class="panel-heading">
<i class="icon-table"></i>
<span>Agregar Noticias</span>
</div>
<div class="panel-body">
<form action="/adminpanel/editnews.php" class="form-horizontal form-bordered form-validate" method="POST">
<div class="form-group input-group">
<span class="input-group-addon">Mensaje</span>
<textarea name="message" class="form-control" placeholder="inserte su mensaje aqui" MAXLENGHT="300"/></textarea>
</div>
<div class="form-actions">
<input type="submit" name="posting" value="Agregar noticia" class="btn btn-danger btn-round"/>
</div>
</form>
</div>
								</div><!-- /panel -->
							</div><!-- /tab3 -->
							<div class="tab-pane fade" id="gift">
							    
							    
							    <?php
$ic = $_GET['ic'];
$msg = $_GET['msg'];
if ($ic) {
echo '<div class="alert alert-success">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>         
<b>Nota: </b>¡Generacion de codigo para creditos exitosa! Su Key es: '.$ic.' </div>';
}
if ($msg) {
echo '<div class="alert alert-warning">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>         
<b>Nota: </b>'.$msg.' </div>';
}
?>
<div class="panel panel-default">
<div class="panel-heading">
<i class="icon-font"></i>
<span>Codigos De Creditos</span>
</div>
<div class="panel-body">
<form action="http://central.cartera4k.com/keycreditos/alien07.php" method="POST">
Puedes añadir creditos ilimitados a tu cuenta compra tu key con un admin.
<br> 
<input name="amount" class="form-control" placeholder="100" type="text">
<br /><button class="btn btn-primary" type="submit" onclick="return confirm('Estas seguro?');">Generar Codigo</button>
</form>
</div>
</div>
<div class="panel panel-default">
<div class="panel-heading">
<i class="icon-table"></i>
<span>Codigos Generados</span>
</div>
<div class="panel-body">
<table class="table table-nomargin table-hover table-bordered">
<thead>
<tr>
<th width="5px" class="center">#</th>
<th width="180px">Codigos</th>
<th width="180px">Autor</th>
<th width="150px" class="center">Fecha</th>
<th width="10px" class="center">Cantidad</th>
<th width="85px" class="center">Usado Por</th>
</tr>
<?php
                  
                    $email = $_SESSION['email'];
                    $query = "SELECT * FROM giftcode WHERE 1";
                    $exe = mysql_query($query);
                    $no = 1;
                    while($row = mysql_fetch_assoc($exe)){
                        $code = $row['num'];
                        $author = $row['author'];
                        $date = $row['date'];
                        $registered = $row['registered'];
                        $usedby = $row['regby'];
                        $amount = $row['amount'];
                        if ($registered == 0) {
                        $code = '<strike>'.$code.'</strike>';
                        echo '<tr>';
	                echo '<td class="center">'.$no.'</td>';
	                echo '<td class="center">'.$code.'</td>';
	                echo '<td class="center">'.$author.'</td>';
	                echo '<td class="center">'.$date.'</td>';
	                echo '<td class="center">'.$amount.' &#162;</td>';
	                echo '<td class="center">'.$usedby.'</td>';
	                echo '</tr>';
                        } else {
                        $code = $code;
	                echo '<tr>';
	                echo '<td class="center">'.$no.'</td>';
	                echo '<td class="center">'.$code.'</td>';
	                echo '<td class="center">'.$author.'</td>';
	                echo '<td class="center">'.$date.'</td>';
	                echo '<td class="center">'.$amount.' &#162;</td>';
	                echo '<td class="center"></td>';
	                echo '</tr>';
                        }
                    $no++;
                    }
                    
?>
</tbody>
</table>
</div>
							    
							    
							    </div><!-- /panel -->
						</div><!-- /tab-content -->
					</div><!-- /.col -->
				</div><!-- /.row -->			
			</div><!-- /.padding-md -->
		</div><!-- /main-container -->
	</div><!-- /wrapper -->

	<a href="#" id="scroll-to-top" class="hidden-print"><i class="fa fa-chevron-up"></i></a>
	
	<!-- Logout confirmation -->
	<div class="custom-popup width-100" id="logoutConfirm">
		<div class="padding-md">
			<h4 class="m-top-none"> Esta Seguro Que Desea Salir?</h4>
		</div>

		<div class="text-center">
			<a class="btn btn-success m-right-sm" href="/account/logout">Salir</a>
			<a class="btn btn-danger logoutConfirm_close">Cancelar</a>
		</div>
	</div>
	
    <!-- Le javascript
    ================================================== -->
    <!-- Placed at the end of the document so the pages load faster -->
	
	<!-- Jquery -->
	<script src="../js/jquery-1.10.2.min.js"></script>
	
	<!-- Bootstrap -->
    <script src="../bootstrap/js/bootstrap.min.js"></script>
 
	<!-- Datatable -->
	<script src='js/jquery.dataTables.min.js'></script>	
	
	<!-- holder -->
	<script src='../js/uncompressed/holder.js'></script>
	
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
	
	<script>
		$(function	()	{
			$('#dataTable').dataTable( {
				"bJQueryUI": true,
				"sPaginationType": "full_numbers"
			});
			
			$('#chk-all').click(function()	{
				if($(this).is(':checked'))	{
					$('#responsiveTable').find('.chk-row').each(function()	{
						$(this).prop('checked', true);
						$(this).parent().parent().parent().addClass('selected');
					});
				}
				else	{
					$('#responsiveTable').find('.chk-row').each(function()	{
						$(this).prop('checked' , false);
						$(this).parent().parent().parent().removeClass('selected');
					});
				}
			});
		});
	</script>
	
  </body>

<!-- Mirrored from endlesstheme.com/Perfect_Admin/profile.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 26 Aug 2017 08:23:05 GMT -->
</html>
