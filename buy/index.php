<?php
include'../head.php';
?>
<html lang="en">
  
<!-- Mirrored from endlesstheme.com/Perfect_Admin/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 26 Aug 2017 08:21:43 GMT -->
<head>
  <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
    <meta charset="utf-8" />
    <title>Créditos | MandiokChk</title>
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
            <h3>Canjear Keys<span>
            	<!-- <h4><strong>Creditos:</strong>&nbsp;&nbsp;<?php echo $credits;?></h4></span></h3> -->
          </div> 
      </div>
    </div>
						<div class="panel panel-default">
<div id="accordion">
<div>
 <p>
    <div class="panel-heading">
    <i class="icon-gift"></i>
    <!-- <span>Canjear Key</span> -->
    </div>
    <div class="panel-body">
    <form action="redeem/" method="POST">
    <div class="form-group input-group">
    Introduzca la key: <br><br>
    <input name="redeem" class="form-control" pattern="[A-Za-z0-9_-]{9,20}" required placeholder="MANDIOK-XXXXXXXXXXXX" type="text"><br><br><br><br>    
    <button class="btn btn-primary" id="comprarfree" type="submit" onclick="return confirm('¿Estás seguro?');">Canjear</button>
    </div>
    
<?php
$msgc = $_GET['msgc'];
if ($msgc) {
echo '<div class="alert alert-warning">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
<b>Nota: </b>'.$msgc.' </div>';
}
$msg = $_GET['msg'];
if ($msg) {
echo '<div class="alert alert-warning">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
<b>Nota: </b>'.$msg.' </div>';
}

?>
    </div>
						
						
						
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