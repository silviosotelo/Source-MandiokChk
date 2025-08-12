<?php
include'../header.php';
?>
<html lang="en">
  
<!-- Mirrored from endlesstheme.com/Perfect_Admin/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 26 Aug 2017 08:21:43 GMT -->
<head><meta http-equiv="Content-Type" content="text/html; charset=gb18030">
    
    <title>Proxy Chk - GodChecker</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Bootstrap core CSS -->
    <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet">
	
	<!-- Font Awesome -->
	<link href="../css/font-awesome.min.css" rel="stylesheet">
	
	<!-- Pace -->
	<link href="../css/pace.css" rel="stylesheet">
	
	<!-- Color box -->
	<link href="../css/colorbox/colorbox.css" rel="stylesheet">
	
	<!-- Morris -->
	<link href="../css/morris.css" rel="stylesheet"/>	
	
	<!-- Perfect -->
	<link href="../css/app.min.css" rel="stylesheet">
	<link href="../css/app-skin.css" rel="stylesheet">
	    <script src="path/js/custom.js"></script>
    <script src="path/js/priv8explicitchk.js"></script>
    <link href="path/css/animate.css" rel='stylesheet' type='text/css'>


  </head>

  <body class="overflow-hidden">
	<!-- Overlay Div -->
	<div id="overlay" class="transparent"></div>
	
	<a href="#" id="theme-setting-icon"><i class="fa fa-cog fa-lg"></i></a>
	<div id="theme-setting">
		<div class="title">
			<strong class="no-margin">Cambiar Color</strong>
		</div>
		<div class="theme-box">
			<a class="theme-color" style="background:#323447" id="default"></a>
			<a class="theme-color" style="background:#efefef" id="skin-1"></a>
			<a class="theme-color" style="background:#a93922" id="skin-2"></a>
			<a class="theme-color" style="background:#3e6b96" id="skin-3"></a>
			<a class="theme-color" style="background:#635247" id="skin-4"></a>
			<a class="theme-color" style="background:#3a3a3a" id="skin-5"></a>
			<a class="theme-color" style="background:#495B6C" id="skin-6"></a>
		</div>
		<div class="title">
			<strong class="no-margin">Menu Deslizante</strong>
		</div>
		<div class="theme-box">
			<label class="label-checkbox">
				<input type="checkbox" checked id="fixedSidebar">
				<span class="custom-checkbox"></span>
				Fjar Menu
			</label>
		</div>
	</div><!-- /theme-setting -->

	<div id="wrapper" class="preload">
		<div id="top-nav" class="fixed skin-6">
			<a href="#" class="brand">
				<span>God</span>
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
				<marquee><?php echo $news;?></marquee></p>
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
								<span class="m-left-xs">Inauguracion 1/09/2017.</span>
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
?>
<?php
						$email = strtoupper($email);
						$email = explode("@",$email);
						$email = explode(".",$email[0]);
						echo ''.$email[0].'';
						?></strong><span class="badge badge-danger m-left-xs bounceIn animation-delay4"><?php echo $type;?></span>
						<ul class="list-inline">
							<li><a href="../profile.php">Perfil</a></li>
							<li><a href="../inbox.php" class="no-margin">Mensajes</a></li>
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
					<ul>
						<li class="text">
							<a href="../">
								<span class="menu-icon">
									<i class="fa fa-desktop fa-lg"></i> 
								</span>
								<span class="text">
									Escritorio
								</span>
								<span class="menu-hover"></span>
							</a>
						</li>
						<li class="openable">
							<a href="#">
								<span class="menu-icon">
									<i class="fa fa-rocket fa-lg"></i> 
								</span>
								<span class="text">
									Gates
								</span>
								<span class="menu-hover"></span>
							</a>
							<ul class="submenu">
								<li><a href="../ccn1"><span class="submenu-label">Gate 1 | Zeus</span></a></li>
								<li><a href="../ccn2"><span class="submenu-label">Gate 2 | Monster</span></a></li>
								<li><a href="#"><span class="submenu-label">Gate 3 | Xprime</span></a></li>
								<li><a href="#"><span class="submenu-label">Gate 4 | DeathExtinger</span></a></li>
							</ul>
						</li>
						<li class="openable active">
							<a href="#">
								<span class="menu-icon">
									<i class="fa fa-bolt fa-lg"></i> 
								</span>
								<span class="text">
									Herramientas
								</span>
								<span class="badge badge-success bounceIn animation-delay5">3</span>
								<span class="menu-hover"></span>
							</a>
							<ul class="submenu">
								<li><a href="../gen"><span class="submenu-label">CCGen</span></a></li>
								<li><a href="../proxy"><span class="submenu-label">Chequear Proxy</span></a></li>
								<li><a href="../correo"><span class="submenu-label">Correo Temporal</span></a></li>
							</ul>
						</li>
						<li class="openable">
							<a href="#">
								<span class="menu-icon">
									<i class="fa fa-gift fa-lg"></i> 
								</span>
								<span class="text">
									Canjear Codigos
								</span>
								<span class="badge badge-success bounceIn animation-delay5">2</span>
								<span class="menu-hover"></span>
							</a>
							<ul class="submenu">
								<li><a href="../buy"><span class="submenu-label">Creditos</span></a></li>
								<li><a href="#"><span class="submenu-label">Codigo VIP</span></a></li>
							</ul>
						</li>
						<?php if($admin==1){ ?>
						<li class="openable">
							<a href="#">
								<span class="menu-icon">
									<i class="fa fa-bolt fa-lg"></i> 
								</span>
								<span class="text">
									Keys
								</span>
								<span class="badge badge-warning bounceIn animation-delay5">2</span>
								<span class="menu-hover"></span>
							</a>
							<ul class="submenu">
								<li><a href="../keyvip"><span class="submenu-label">Key VIP</span></a></li>
								<li><a href="../keyfree"><span class="submenu-label">Key Usuario Free</span></a></li>
							</ul>
						</li>
						<?php } ?>
						<li>
							<a href="../banned">
								<span class="menu-icon">
									<i class="fa fa-ban fa-lg"></i> 
								</span>
								<span class="text">
									Usuarios Baneados
								</span>
								<span class="badge badge-danger bounceIn animation-delay5"><?php echo $banned;?></span>
								<span class="menu-hover"></span>
						</li>
					</ul>
					
					<div class="alert alert-info">
						Bienvenidos a GodChecker
					</div>
				</div><!-- /main-menu -->
			</div><!-- /sidebar-inner -->
		</aside>
      
		<div id="main-container">
			<div id="breadcrumb">
				<ul class="breadcrumb">
					 <li><i class="fa fa-home"></i><a href="../"> Escritorio</a></li><li>Gates</li>
					 <li class="active">Monster Gate</li>	 
				</ul>
			</div><!-- /breadcrumb-->
			<div class="main-header clearfix">
				<div class="page-title">
					<h3 class="no-margin" style="color: Grey">Monster</h3>
				</div><!-- /page-title -->
				
				<ul class="page-stats">
			    	<li>
			    		<div class="value">
			    			<span>Creditos</span>
			    			<h4><?php echo $credits;?> <i class="fa fa-money"></i></h4>
			    		</div>
			    	</li>
			    	<li>
			    		<div class="value">
			    			<span>Direccion IP</span>
			    			<h4><strong><i class="fa fa-sitemap"></i> <?php echo $ip;?></strong></h4>
			    		</div>
			    	</li>
			    </ul><!-- /page-stats -->
			</div><!-- /sidebar-inner scrollable-sidebar -->
		</aside>

		<div class="col-md-16">	
						<h1 class="headline m-top-md" style="color: Grey">
							<center>GodChecker - Monster Gate</center>
							<span class="line"></span>
						</h1>
<div class="row" style="background-color: #E3E3E3">	
<div class="col-md-16" >
<div class="panel blog-container">
<div class="panel-body" >
<div class="alert alert-success">
<button type="button" class="close" data-dismiss="alert">x</button>
<b>Nota: </b>CHK DE PROXYS. Chequea tus proxys u.u</div>

<?php
set_time_limit(0);

	if($_SERVER['REQUEST_METHOD'] == 'POST')
	{
		if(!empty($_POST['list']))
		{
		 $ipPorts = explode("\n", trim($_POST['list']));

		 echo "<table border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
		 <tr>
		 <td width=\"110\"><b>IP address</b></td>
		 <td width=\"50\"><b>Port</b></td>
		 <td width=\"50\"><b>Status</b></td>
		 </tr>
		 <tr>
		 <td height\"40\" width=\"110\">&nbsp;</td>
		 <td width=\"50\"></td>
		 <td width=\"50\"></td>
		 </tr>\n";

			foreach($ipPorts as $ipPortsValues)
			{
			 list($ip, $port) = explode(":", trim($ipPortsValues));

				if(@fsockopen($ip, $port, $errno, $errstr, 4))
				{
				 echo "<tr>
				 <td width=\"110\"><b>".$ip."</b></td>
				 <td width=\"50\"><b>".$port."</b></td>
				 <td width=\"50\"> Alive</td>
				 </tr>\n";
				}
				else
				{
				 echo "<tr>
				 <td width=\"110\">".$ip."</td>
				 <td width=\"50\">".$port."</td>
				 <td width=\"50\"> Dead</td>
				 </tr>\n";
				}

				flush();
			}

		 echo "</table>\n";
		}
	}

?>
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
Coloca tu lista de Proxys: (Ejemplo: 64.221.131.174:1080)
<br><textarea name="list" cols="50" rows="15"></textarea>
<p><input type="submit" value="Submit">
</form>


<?php

$listValue = "";

	if($_SERVER['REQUEST_METHOD'] == 'POST')
	{
		if(!empty($_POST['list']))
		$res = preg_match_all("/\d+\.\d+\.\d+\.\d+\:\d+/", $_POST['list'], $match);

		if($res)
		foreach($match[0] as $value)
		$listValue .= $value."\n";

	}

?>
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
Coloca tu lista de proxy a filtrar.
<br><textarea name="list" cols="50" rows="15"><?php echo trim($listValue); ?></textarea>
<p><input type="submit" value="Submit">
</form>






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
   
	<!-- Colorbox -->
	<script src='../js/jquery.colorbox.min.js'></script>	
	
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
		$(function()	{
			//Colorbox 
			$('.image-zoom').colorbox({
				maxWidth:'90%',
				width:'800px'
			});
		});
	</script>
	
  </body>

<!-- Mirrored from endlesstheme.com/Perfect_Admin/single_post.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 26 Aug 2017 08:26:39 GMT -->
</html>





