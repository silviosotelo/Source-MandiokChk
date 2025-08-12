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


<?php if ($admin==0||$admin==1 && $admin==3): ?>
    
<script type="text/javascript">
window.location = "../"
</script>

<?php endif ?>
<html lang="en">
  
<!-- Mirrored from endlesstheme.com/Perfect_Admin/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 26 Aug 2017 08:21:43 GMT -->
<head>
  <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
    <meta charset="utf-8" />
    <title>Admin | MandiokChk</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <link rel="icon" type="image/png" href="../favicon.png" />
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
    <!-- <script src="../loader.js"></script> -->
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.0/jquery.min.js"></script><script type="text/javascript" src="https://blockchain.info/Resources/js/pay-now-button.js"></script>

	
  </head>

  <body>
    <!-- CCSSSS  -->
    <!-- <div class="loader"></div> -->
    <div class="loader"></div>
<?php require ("../menu.php")?>
	<div class="page-content">
	<div class="clearfix"></div>
        <div class="content ">
          <div class="main-header clearfix">
          <div class="page-title">
            <h3>Admin Panel<span>
            	 </span></h3>
          </div> 
      </div>
    </div>
						<div class="panel panel-default">
<div id="accordion">
<div>
 <p>
<div class="panel panel-default table-responsive">
                    <div class="panel-heading">
                        Lista De Usuarios
                        <span class="label label-info pull-right">[<?php echo $totaluser;?> Usuarios Registrados]</span>
                        

                        <span class="label label-info pull-right">[<?php echo $paiduser;?> Usuarios VIP]</span>
                        

                        <span class="label label-info pull-right">[<?php echo $vendedor;?> Vendedores]</span>
                    </div>


<div class="panel-body table-responsive">
<table class="table table-nomargin table-hover table-responsive" style="background-color: transparent;">
<thead>
<tr id="referidos" style="text-align: center;">
<th width="5px" class="center" style="text-align: center;">#</th>
<th width="250px" class="center" style="text-align: center;">[ USER ]</th>
<th width="250px" style="text-align: center;">[ CREDITS ]</th>
<th width="500px" class="center" style="text-align: center;">[ INVITE CODE ]</th>
<th width="500px" class="center" style="text-align: center;">[ REGISTER BY ]</th>
<th width="250px" class="center" style="text-align: center;">[ STATUS ]</th>
<th width="250px" class="center" style="text-align: center;">[ ACTION ]</th>
<th width="250px" class="center" style="text-align: center;">[ ACTION ]</th>

</tr>
<?php

                    $email = $_SESSION['email'];
                    $query = "SELECT * FROM user WHERE regby='$email'";
                    $exe = mysqli_query($conexion, $query);
                    $no = 1;
                    while($row = mysqli_fetch_assoc($exe)){
                        $usuario = $row['email'];
                        $creditos= $row['credits'];
                        $regby = $row['regby'];
                        $icode = $row['invitecode'];
                        $ban = $row['banned'];
                        if($ban==1){$ban='<span class="label label-danger">BANNED</span>';}
                        else{$ban='<span class="label label-primary">NORMAL</span>';}
                        echo '<tr>';
                    echo '<td class="center" style="color: whitesmoke; text-align: center;">['.$no.']</td>';
                    echo '<td class="center" style="color: whitesmoke; text-align: center;">['.$usuario.']</td>';
                    echo '<td class="center" style="color: whitesmoke; text-align: center;"> ['.$creditos.']</td>';
                    echo '<td class="center" style="color: whitesmoke; text-align: center;"> ['.$icode.'] </td> ';
                    echo '<td class="center" style="color: whitesmoke; text-align: center;"> ['.$regby.'] </td> ';
                    echo '<td class="center" style="color: whitesmoke; text-align: center;"> ['.$ban.'] </td> ';
                    echo '<td class="center" style="color: black; text-align: center;"><button class="btn btn-xs label label-warning" onclick="eliminar(115288);"> <i class="fa far-trash"></i> <strong>[ BANEAR ]</strong></button></td> ';
                    echo '<td class="center" style="color: black; text-align: center;"><button class="btn btn-xs label label-danger" onclick="eliminar(115288);"> <i class="ti-trash"></i> <strong>[ DELET USER ]</strong></button></td> ';
                    echo '</tr>';
                        
                    $no++;
                    }
?>
</tbody>
</table>
</div>

<!-- panel -->
						
						
						
						<!-- /panel -->
		</div><!-- /main-container -->
	</div><!-- /wrapper -->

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
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.0/jquery.min.js"></script><script type="text/javascript" src="https://blockchain.info/Resources/js/pay-now-button.js"></script>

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