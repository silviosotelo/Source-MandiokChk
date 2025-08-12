<?php
require 'header.php';

$ic = $_GET['ic'];
$msg = $_GET['msg'];

?>
<?php if ($admin==0||$admin==1 && $admin==2): ?>
    
<script type="text/javascript">
window.location = "../"
</script>

<?php endif ?>

<html lang="en">
  
<!-- Mirrored from endlesstheme.com/Perfect_Admin/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 26 Aug 2017 08:21:43 GMT -->
<head>
  <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
  <link rel="icon" type="image/png" href="../favicon.png" />
    <meta charset="utf-8" />
    <title>Keys (Free) | MandiokChk</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <meta content="" name="description" />
    <meta content="" name="author" />
    <link href="../assets/plugins/font-awesome/css/font-awesome.css" rel="stylesheet" type="text/css" />
    <link href="../assets/plugins/gritter/css/jquery.gritter.css" rel="stylesheet" type="text/css" />
    <link href="../assets/plugins/bootstrap-datepicker/css/datepicker.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="../assets/plugins/jquery-ricksaw-chart/css/rickshaw.css" type="text/css" media="screen">
    <link rel="stylesheet" href="../assets/plugins/jquery-morris-chart/css/morris.css" type="text/css" media="screen">
    <link href="../assets/plugins/bootstrap-select2/select2.css" rel="stylesheet" type="text/css" media="screen" />
    <link href="../assets/plugins/jquery-jvectormap/css/jquery-jvectormap-1.2.2.css" rel="stylesheet" type="text/css" media="screen" />
    <link href="../assets/plugins/pace/pace-theme-flash.css" rel="stylesheet" type="text/css" media="screen" />
    <link href="../assets/plugins/bootstrapv3/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="../assets/plugins/bootstrapv3/css/bootstrap-theme.min.css" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="../assets/plugins/animate.min.css" rel="stylesheet" type="text/css" />
    <link href="../assets/plugins/jquery-scrollbar/jquery.scrollbar.css" rel="stylesheet" type="text/css" />
    <link href="../webarch/css/webarch.css" rel="stylesheet" type="text/css" />
	
  </head>

    <?php
$msg = $_GET['msg'];
if ($msg) {
echo '<div class="alert alert-warning">
<button type="button" class="close" data-dismiss="alert"><div class="icon-remove"></div></button>
<b>Note: </b>'.$msg.' </div>';
}
$email=$_SESSION['email'];
$nick=$_SESSION['email'];
?>

  <body>
    <div class="loader"></div>
    <!-- CCSSSS  -->
<?php require "../menu.php"?>
	<div class="page-content">
        <div id="portlet-config" class="modal hide">
          <div class="modal-header">
            <button data-dismiss="modal" class="close" type="button"></button>
            <h3>Widget Settings</h3>
          </div>
          <div class="modal-body"> Widget settings form goes here </div>
        </div>
	<div class="clearfix"></div>
        <div class="content ">
          <div class="main-header clearfix">
          <div class="page-title">
            <h3>Key (Free)<span>
            	<!-- <h4><strong>Creditos:</strong>&nbsp;&nbsp;<?php echo $credits;?></h4></span></h3> -->
          </div> 
      </div>
    </div>
<div id="accordion">
<div>
 <p>
    <div class="panel-heading">
    <i class="icon-gift"></i>
    <!-- <span>KEYS USUARIOS GRATUITOS</span> -->
    </div>
    <div class="panel-body">
    <form action="alien07.php" method="POST">
    <div class="form-group input-group">
Cuando un usuario quiere crear una cuenta en el checker necesita una <b>Key</b>.<br>Puedes regalarla o venderla. <b style="color: red;">&nbsp;</b><br>Si utiliza tu Key para registrarse te aparecerá como referido automáticamente.<br><br>
El precio de la Key es de <b style="color: red;">20 créditos </b>(mismos que obtiene el referido).<br><br>
<b style="color: orange;">**No hay devoluciones de créditos, asegúrate de comprar lo que necesites.</b> <br><br>
    <button type="submit" class="btn btn-primary btn-round" id="comprarfree" name="submit">Comprar</button>
    </div>
</form> 
<?php
$ic = $_GET['ic'];
$msg = $_GET['msg'];
if ($ic) {
echo '<div class="alert alert-success">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>         
<b>Nota: </b>¡Compra de Key de invitación exitosa! Su Key es: '.$ic.' </div>';
}
if ($msg) {
echo '<div class="alert alert-warning">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>         
<b>Nota: </b>'.$msg.' </div>'; 
}
 // echo "Hola"; exit();
?>
    </div>
    
</div>
</div>
<div class="panel panel-default" style="text-align: center;">
<div class="panel-heading">
<i class="icon-table"></i>
<span style="text-align: center;">Lista de referidos</span>
</div>
<div class="panel-body">
<table class="table table-nomargin table-hover table-bordered" style="color: #E8840D">
<thead>
<tr id="referidos" style="background: #313131; text-align: center;">
<th width="5px" class="center" style="background: #313131; text-align: center;">#</th>
<th width="120px" style="background: #313131; text-align: center;">Key (Free):</th>
<th width="150px" class="center" style="background: #313131; text-align: center;">Fecha:</th>
<th width="80px" class="center" style="background: #313131; text-align: center;">Referido:</th>
<th width="150px" class="center" style="background: #313131; text-align: center;">IP:</th>
</tr>
<?php
                  
                    $email = $_SESSION['email'];
                    $query = "SELECT * FROM invitecode WHERE Author='$email'";
                    $exe = mysqli_query($conexion, $query);
                    $no = 1;
                    while($row = mysqli_fetch_assoc($exe)){
                        $code = $row['Num'];
                        $date = $row['Date'];
                        $registered = $row['Registered'];
                        $usedby = $row['Regby'];
                        $ip=$row['ip'];
                        if ($registered == 0) {
                        $code = '<strike>'.$code.'</strike>';
                        echo '<tr>';
	                echo '<td class="center" style="color: whitesmoke; text-align: center;">'.$no.'</td>';
	                echo '<td class="center" style="color: whitesmoke; text-align: center;">'.$code.'</td>';
	                echo '<td class="center" style="color: whitesmoke; text-align: center;">'.$date.'</td>';
	                echo '<td class="center" style="color: whitesmoke; text-align: center;">'.$usedby.'</td>';
	                echo '<td class="center" style="color: whitesmoke; text-align: center;">'.$ip.'</td>';
	                echo '</tr>';
                        } else {
                        $code = $code;
	                echo '<tr>';
	                echo '<td class="center" style="color: whitesmoke; text-align: center;">'.$no.'</td>';
	                echo '<td class="center" style="color: whitesmoke; text-align: center;">'.$code.'</td>';
	                echo '<td class="center" style="color: whitesmoke; text-align: center;">'.$date.'</td>';
	                echo '<td class="center" style="color: whitesmoke; text-align: center;">*Sin usar*</td>';
	                echo '<td class="center" style="color: whitesmoke; text-align: center;">'.$ip.'</td>';
	                echo '</tr>';
                        }
                    $no++;
                    }
?>
</tbody>
</table>
</div>
</div>
						
						
						
						<!-- /panel -->
		</div><!-- /main-container -->
	</div><!-- /wrapper -->
<!-- ABAJITO -->

<!-- FIN -->
	<a href="#" id="scroll-to-top" class="hidden-print"><i class="fa fa-chevron-up"></i></a>
	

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
	
	<script>
		$(function()	{
			$('#invoicePrint').click(function()	{
				window.print();
			});
		});
	</script>
	<script src="../assets/plugins/pace/pace.min.js" type="text/javascript"></script>
    <!-- BEGIN JS DEPENDECENCIES-->
    <script src="../assets/plugins/jquery/jquery-1.11.3.min.js" type="text/javascript"></script>
    <script src="../assets/plugins/bootstrapv3/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="../assets/plugins/jquery-block-ui/jqueryblockui.min.js" type="text/javascript"></script>
    <script src="../assets/plugins/jquery-unveil/jquery.unveil.min.js" type="text/javascript"></script>
    <script src="../assets/plugins/jquery-scrollbar/jquery.scrollbar.min.js" type="text/javascript"></script>
    <script src="../assets/plugins/jquery-numberAnimate/jquery.animateNumbers.js" type="text/javascript"></script>
    <script src="../assets/plugins/jquery-validation/js/jquery.validate.min.js" type="text/javascript"></script>
    <script src="../assets/plugins/bootstrap-select2/select2.min.js" type="text/javascript"></script>
    <!-- END CORE JS DEPENDECENCIES-->
    <!-- BEGIN CORE TEMPLATE JS -->
    <script src="../webarch/js/webarch.js" type="text/javascript"></script>
    <script src="../assets/js/chat.js" type="text/javascript"></script>
    <!-- END CORE TEMPLATE JS -->
    <!-- BEGIN PAGE LEVEL JS -->
    <script src="../assets/plugins/jquery-ui/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script>
    <script src="../assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js" type="text/javascript"></script>
    <script src="../assets/plugins/jquery-block-ui/jqueryblockui.js" type="text/javascript"></script>
    <script src="../assets/plugins/bootstrap-select2/select2.min.js" type="text/javascript"></script>
    <script src="../assets/plugins/jquery-ricksaw-chart/js/raphael-min.js"></script>
    <script src="../assets/plugins/jquery-ricksaw-chart/js/d3.v2.js"></script>
    <script src="../assets/plugins/jquery-ricksaw-chart/js/rickshaw.min.js"></script>
    <script src="../assets/plugins/jquery-morris-chart/js/morris.min.js"></script>
    <script src="../assets/plugins/jquery-easy-pie-chart/js/jquery.easypiechart.min.js"></script>
    <script src="../assets/plugins/jquery-slider/jquery.sidr.min.js" type="text/javascript"></script>
    <script src="../assets/plugins/jquery-jvectormap/js/jquery-jvectormap-1.2.2.min.js" type="text/javascript"></script>
    <script src="../assets/plugins/jquery-jvectormap/js/jquery-jvectormap-us-lcc-en.js" type="text/javascript"></script>
    <script src="../assets/plugins/jquery-sparkline/jquery-sparkline.js"></script>
    <script src="../assets/plugins/jquery-flot/jquery.flot.min.js"></script>
    <script src="../assets/plugins/jquery-flot/jquery.flot.animator.min.js"></script>
    <script src="../assets/plugins/skycons/skycons.js"></script>
    <!-- END PAGE LEVEL PLUGINS   -->
    <!-- PAGE JS -->
    <script src="../assets/js/dashboard.js" type="text/javascript"></script>
    <script src="../loader.js"></script>
  </body>

<!-- Mirrored from endlesstheme.com/Perfect_Admin/invoice.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 26 Aug 2017 08:30:30 GMT -->
</html>