<?php
require 'head.php';
?>
<!DOCTYPE html>
<html>
  <head>
    <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
    <meta charset="utf-8" />
    <title>Dashboard | MandiokChk</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <link rel="icon" type="image/png" href="../favicon.png" />
    <meta content="" name="description" />
    <meta content="" name="author" />
    <meta http-equiv="Expires" content="0">
  <meta http-equiv="Last-Modified" content="0">
  <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
  <meta http-equiv="Pragma" content="no-cache">
    <link href="assets/plugins/font-awesome/css/font-awesome.css" rel="stylesheet" type="text/css" />
    <link href="styleadmin.css" rel="stylesheet" type="text/css" />
    <link href="assets/plugins/gritter/css/jquery.gritter.css" rel="stylesheet" type="text/css" />
    <link href="assets/plugins/bootstrap-datepicker/css/datepicker.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="assets/plugins/jquery-ricksaw-chart/css/rickshaw.css" type="text/css" media="screen">
    <link rel="stylesheet" href="assets/plugins/jquery-morris-chart/css/morris.css" type="text/css" media="screen">
    <link href="assets/plugins/bootstrap-select2/select2.css" rel="stylesheet" type="text/css" media="screen" />
    <link href="assets/plugins/jquery-jvectormap/css/jquery-jvectormap-1.2.2.css" rel="stylesheet" type="text/css" media="screen" />
    <link href="assets/plugins/pace/pace-theme-flash.css" rel="stylesheet" type="text/css" media="screen" />
    <link href="assets/plugins/bootstrapv3/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/plugins/bootstrapv3/css/bootstrap-theme.min.css" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="assets/plugins/animate.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/plugins/jquery-scrollbar/jquery.scrollbar.css" rel="stylesheet" type="text/css" />
    <link href="webarch/css/webarch.css" rel="stylesheet" type="text/css" />
    <link href="assets/animate.css" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet"> 
    <link href="assets/dist/sweetalert2.css" rel="stylesheet" type="text/css"/>
        <script src="assets/dist/sweetalert2.min.js"></script>

  </head>
  <?php
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
$msg = $_GET['msg'];
if ($msg) {
echo '<div class="alert alert-warning">
<button type="button" class="close" data-dismiss="alert"><div class="icon-remove"></div></button>
<b>Note: </b>'.$msg.' </div>';
}
$email=$_SESSION['email'];
$nick=$_SESSION['email'];
?>
  <body class="" style="background-color: #1f1f1f;">
    <!--  <script>
       swal({   title: "MandiokChk | Aviso", 
             text: "Estamos en MANTENIMIENTO, no ingreses a nigún gate porque puede que pierdas más créditos, puedes ingresar a tu panel de lives.",
              timer: 5000,   
             confirmButtonColor:  "#027b7f",
             showConfirmButton: true });
    </script>-->
    <!--<script>


//      swal({
//  title: 'MandiokChk | Aviso:',
//  text: 'Estamos en MANTENIMIENTO, no ingreses a nigún gate porque puede que pierdas más créditos, puedes ingresar a tu panel de lives.',
//  imageUrl: '/assets/gif2.gif',
//  imageHeight: 200,
//  imageAlt: 'Custom image',
//  animation: false,
//    backdrop:

//  confirmButtonColor:  "#0ccb2c",
//})
        swal({
title: 'MandiokChk | Aviso',
text: "Estamos en MANTENIMIENTO, no ingreses a nigún gate porque puede que pierdas más créditos, puedes ingresar a tu panel de lives.",
timer: 5000, 
  width: 600,
   padding: '3em',
   //background: '#fff url(/assets/background.jpg)',
   backdrop: `
     rgba(0,0,123,0.4)
     url("/assets/img/pilsen.gif")
     center top
     no-repeat
     imageHeight: 200
   `
})
    </script>-->

    <div class="loader"></div>
    <!-- CCSSSS  -->
<?php require ("menu.php")?>
      <div class="page-content" style="background-color: #1f1f1f;">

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
            <h3>Dashboard</h3>
          </div>
        </div>
          <div id="container">
            <div class="row 2col">
              <div class="col-md-3 col-sm-6 spacing-bottom-sm spacing-bottom">
                <div class="tiles blue added-margin">
                  <div class="tiles-body">                    
                    <div class="tiles-title"><b>TOTAL LIVES </b></div>
                    <div class="heading information"> <span class="animate-number" data-value="
                      <?php 
$server = "localhost";
$user = "u879629294_mchk";
$passmysql = "Mandiok2k19#";
$dbname = "u879629294_mchk";
                  // Conectar
                  $conexion = mysqli_connect($server, $user, $passmysql, $dbname);
                  $consulta = "SELECT count(id) AS total FROM lives";
                  $lives = mysqli_query($conexion,$consulta);
                  $valores = mysqli_fetch_assoc($lives);
                  $num_rows = $valores['total'];
                  echo $num_rows;
                  ?>" data-animation-duration="1200">


                    </span></div>
                    <div class="description"><i class="icon-custom-up"></i><span class="text-white mini-description ">&nbsp; Aumentando esta semana. <span class="blend">  </span></span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-3 col-sm-6 spacing-bottom-sm spacing-bottom">
                <div class="tiles green added-margin">
                  <div class="tiles-body">
                    <div class="tiles-title"><b> MIS CREDITOS </b></div>
                    <div class="heading"> <span class="animate-number" data-value="
                      <?php
 echo $credits;

                       ?>" data-animation-duration="1000"></span> </div>
                    <div class="description"><i class="icon-custom-up"></i><span class="text-white mini-description ">&nbsp; Necesita <a href="https://t.me/mandiokdev" target="_blank">Recargarse. <span class="blend"> </span></a></span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-3 col-sm-6 spacing-bottom" >
                <div class="tiles red added-margin" >
                  <div class="tiles-body">                 
                    <div class="tiles-title"><b> USUARIOS ACTIVOS </b></div>
                    <div class="heading"><span class="animate-number" data-animation-duration="1200"><?php 
$server = "localhost";
$user = "u879629294_mchk";
$passmysql = "Mandiok2k19#";
$dbname = "u879629294_mchk";
                  // Conectar
                  $conexion = mysqli_connect($server, $user, $passmysql, $dbname);
                  $consulta = "SELECT count(email) AS total FROM user";
                  $lives = mysqli_query($conexion,$consulta);
                  $valores = mysqli_fetch_assoc($lives);
                  $num_rows = $valores['total'];
                  echo $num_rows;
                  ?></span> </div>                 
                    <div class="description"><i class="icon-custom-up"></i><span class="text-white mini-description ">&nbsp; Aumentando esta semana.<span class="blend"></span></span>
                    </div>
                  </div>
                </div>
              </div>
              
            </div>
            
<br>
<br>
<br>
<div class="row">
        <div class="col-md-12">
          
          <ul class="timeline">
         
            <li class="time-label">
                  <span class="bg-red2">
                      <a href="">UPDATES</a>
                  </span>
            </li>
            <!-- /.timeline-label -->
                        <li>
              <i class="fa fa-envelope bg-blue"></i>

              <div class="timeline-item">
                <span class="time"><i class="fa fa-clock-o"></i> 00:00</span>

                <h3 class="timeline-header"><a style="color: lime" href="#">MandiokChk - ¡Importante!</a></h3>
               <div class="timeline-body">
                  Se agregaron nuevos gates <a style="color: orange">Sin Cargo</a>  estas lives no siempre seran efectivas, ya que <a style="color: red">NO</a> realizan ningun cargo a la ccgen.
<br>

¡Te deseamos buenos shippeds!
           
                </div>
                
              </div>
            </li>
     
            <!--  -->
            <li>
              <i class="fa fa-envelope bg-blue"></i>

              <div class="timeline-item">
                <span class="time"><i class="fa fa-clock-o"></i> 00:00</span>

                <h3 class="timeline-header"><a href="#">MandiokChk</a></h3>

                <div class="timeline-body">
                  Bienvenido de vuelta, <?php
            include('head.php');
            ?><?php
            $email = strtoupper($email);
            $email = explode("@",$email);
            $email = explode(".",$email[0]);
            echo ''.$email[0].'';
            ?>.  
                </div>
                
              </div>
            </li>
            <!--  -->
            <li class="time-label">
                  <span class="bg-green">
                    MandiokChk V0.1
                  </span>
            </li>
        <!-- /.col -->
      </div>
      </div><!-- br-pagebody -->
          </div>
        </div>
      </div>

      <div class="chat-window-wrapper">
            </div>
            <div class="chat-input-wrapper" style="display:none">
              <textarea id="chat-message-input" rows="1" placeholder="Type your message"></textarea>
            </div>
            <div class="clearfix"></div>
          </div>
        </div>
      </div>
      <!-- END CHAT -->
      <!-- END CONTAINER -->
    </div>
    <script src="assets/plugins/pace/pace.min.js" type="text/javascript"></script>
    <!-- BEGIN JS DEPENDECENCIES-->
    <script src="assets/plugins/jquery/jquery-1.11.3.min.js" type="text/javascript"></script>
    <script src="assets/plugins/bootstrapv3/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="assets/plugins/jquery-block-ui/jqueryblockui.min.js" type="text/javascript"></script>
    <script src="assets/plugins/jquery-unveil/jquery.unveil.min.js" type="text/javascript"></script>
    <script src="assets/plugins/jquery-scrollbar/jquery.scrollbar.min.js" type="text/javascript"></script>
    <script src="assets/plugins/jquery-numberAnimate/jquery.animateNumbers.js" type="text/javascript"></script>
    <script src="assets/plugins/jquery-validation/js/jquery.validate.min.js" type="text/javascript"></script>
    <script src="assets/plugins/bootstrap-select2/select2.min.js" type="text/javascript"></script>
    <!-- END CORE JS DEPENDECENCIES-->
    <!-- BEGIN CORE TEMPLATE JS -->
    <script src="webarch/js/webarch.js" type="text/javascript"></script>
    <script src="assets/js/chat.js" type="text/javascript"></script>
    <!-- END CORE TEMPLATE JS -->
    <!-- BEGIN PAGE LEVEL JS -->
    <script src="assets/plugins/jquery-ui/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script>
    <script src="assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js" type="text/javascript"></script>
    <script src="assets/plugins/jquery-block-ui/jqueryblockui.js" type="text/javascript"></script>
    <script src="assets/plugins/bootstrap-select2/select2.min.js" type="text/javascript"></script>
    <script src="assets/plugins/jquery-ricksaw-chart/js/raphael-min.js"></script>
    <script src="assets/plugins/jquery-ricksaw-chart/js/d3.v2.js"></script>
    <script src="assets/plugins/jquery-ricksaw-chart/js/rickshaw.min.js"></script>
    <script src="assets/plugins/jquery-morris-chart/js/morris.min.js"></script>
    <script src="assets/plugins/jquery-easy-pie-chart/js/jquery.easypiechart.min.js"></script>
    <script src="assets/plugins/jquery-slider/jquery.sidr.min.js" type="text/javascript"></script>
    <script src="assets/plugins/jquery-jvectormap/js/jquery-jvectormap-1.2.2.min.js" type="text/javascript"></script>
    <script src="assets/plugins/jquery-jvectormap/js/jquery-jvectormap-us-lcc-en.js" type="text/javascript"></script>
    <script src="assets/plugins/jquery-sparkline/jquery-sparkline.js"></script>
    <script src="assets/plugins/jquery-flot/jquery.flot.min.js"></script>
    <script src="assets/plugins/jquery-flot/jquery.flot.animator.min.js"></script>
    <script src="assets/plugins/skycons/skycons.js"></script>
    <!-- END PAGE LEVEL PLUGINS   -->
    <!-- PAGE JS -->
    <script src="assets/js/dashboard.js" type="text/javascript"></script>
  <script src="loader.js"></script>




  </body>
</html>