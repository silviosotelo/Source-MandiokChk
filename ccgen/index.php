<?php
include('header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
    <title>CCGen | MandiokChk</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <link rel="icon" type="image/png" href="../favicon.png" />
    <meta content="" name="description" />
    <meta content="" name="author" />
          <link rel="stylesheet" href="styles.css">
             <link rel="stylesheet" type="text/css" href="../ccgen/ccgen_files/css/ccgen_style.css">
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
<body onload="ccgen();">
    <!-- <div class="loader"></div> -->
	<?php require ("../menu.php")?>
	<div class="page-content" style="background-color: #131A22">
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
            <h3 style="color: white">CCGen<span>
            	<!-- <h4><strong>Creditos:</strong>&nbsp;&nbsp;<?php echo $credits;?></h4></span></h3> -->
          </div> 
      </div>
    </div>
    <div class="panel panel-default">
<div id="accordion">
<form name="console" id="console" class="form-horizontal" role="form" method="POST">
    <div class="col-lg-5 animated bounceInLeft animated bounceInLeft">
        <div class="panel panel-filled">
            <div class="panel-heading">
                <div class="panel-tools">
                    <a class="panel-toggle"></a>
                </div>
                <span style="color:white">COLOQUE SU BIN</span>
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <input type="text" class="input_text" name="ccp" value="" style="color: white;width: 175px; background-color: transparent; border-style: none" placeholder="xxxx xxxx xxxx xxxx" maxlength="19">
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
     <select name="ccnsp" class="input_text" style="display:none;"><option selected="selected">None</select>
    <div class="col-md-4 col-sm-5 col-xs-12 col-lg-4 animated bounceInLeft animated bounceInLeft">
        <div class="panel panel-filled">
            <div class="panel-heading">
                <div class="panel-tools">
                    <a class="panel-toggle"></a>
                </div>
                <span style="color:white">Formato</span>
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <div class="Ilabel"></div>
                    <center>
                        <select name="ccoudatfmt" class="input_text" style="background-color: transparent; border-style: none; width: 90%;">
                            <option value="CHECKER" selected="selected">CHECKER
                            <option value="CSV">CSV
                            <option value="XML">XML
                            <option value="JSON">JSON
                        </select>
                    </center>
                </div><br>
            </div>
        </div>
    </div>

    <div class="col-xs-12 col-sm-12 col-md-4 col-xs-10 animated bounceInLeft animated bounceInLeft" style="float: right; margin-right: 26.3%!important">
            <div class="panel panel-filled">
                <div class="panel-heading">
                    <div class="panel-tools">
                        <a class="panel-toggle"></a>
                    </div>
                    <span style="color: #eee;">OPCIONES DE GENERACION</span>
                </div>
                <div class="panel-body" style="width: 90%; margin: 0 auto!important;">
                   <div class="table-responsive" style="width: 90%;">
                       <table class="table table-hover" style="width: 90%;">
                        <thead>
                            <tr style="width: 90%; margin: 0 0!important">
                                <center>
                                <th>
                                    <label>Fecha <input type="checkbox" id="ccexpdat" name="ccexpdat" checked></label>
                                </th>
                                <th>
                                    <label>CCV <input type="checkbox" id="ccvi" name="ccvi" checked></label>
                                </th>
                                <th>
                                    <label>Banco <input type="checkbox" id="ccbank" name="ccbank"></label>
                                </th>
                                </center>
                            </tr>
                        </thead>    
                        </table>
                    </div>
                </div>
            </div>
    </div>
         <div class="col-md-5 col-sm-5 col-xs-12 animated bounceInLeft animated bounceInLeft" style="float: left;">
        <div class="panel panel-filled">
            <div class="panel-heading">
                <div class="panel-tools">
                    <a class="panel-toggle"></a>
                </div>
                <span style="color:white">Generadas</span>
            </div>
            <div class="panel-body" style="width: 90%;">
                <div class="table-responsive">
                    <center>
                    <textarea class="textarea" name="output2" id="output2" rows="15" readonly="" style="width:100%; background-color: transparent; border-style: none; color: white;">
                    </textarea>
                    </center>
                </div>
            </div>
        </div>
    </div>
   
     <div class="col-xs-12 col-sm-12 col-md-4 col-xs-10 animated bounceInLeft animated bounceInLeft">
        <div class="panel panel-filled">
            <div class="panel-heading">
                <div class="panel-tools">
                    <a class="panel-toggle"></a>
                </div>
                <span style="color:white">Mes</span>
            </div>
            <div class="panel-body" style="width: 90%;">
                <div class="table-responsive">
                    <div class="Ilabel">
                    <center>                    
                        <select name="emeses" class="input_text" style="background-color: transparent;border-style: none">
                           <option value="rnd">Rnd
                           <option value="01">01
                           <option value="02">02
                           <option value="03">03
                           <option value="04">04
                           <option value="05">05
                           <option value="06">06
                           <option value="07">07
                           <option value="08">08
                           <option value="09">09
                           <option value="10">10
                           <option value="11">11
                           <option value="12">12
                        </select>
                    </center>
                </div><br>
            </div>
        </div>
    </div>
</div>
<div class="col-xs-12 col-sm-12 col-md-2 col-xs-10 animated bounceInLeft animated bounceInLeft">
        <div class="panel panel-filled">
            <div class="panel-heading">
                <div class="panel-tools">
                    <a class="panel-toggle"></a>
                </div>
                <span style="color:white">CCV</span>
            </div>
            <div class="panel-body" style="width: 90%;">
                <div class="table-responsive">
                    <center>
                    <div class="Ilabel">                    
                    <input type="text" id="eccv" maxlength="4" style="color: white;width: 100%; background-color: transparent; border-style: none" value="rnd" class="input_text" name="eccv">
                </div><br>
                </center>
            </div>
        </div>
    </div>
</div>
<div class="col-xs-12 col-sm-12 col-md-2 col-xs-10 animated bounceInLeft animated bounceInLeft" style="float: right; margin-right: 9.6%!important">
        <div class="panel panel-filled">
            <div class="panel-heading">
                <div class="panel-tools">
                    <a class="panel-toggle"></a>
                </div>
                <span style="color:white">Cantidad</span>
            </div>
            <div class="panel-body" style="width: 90%;">
                <div class="table-responsive">
                    <div class="Ilabel">   
                    <center>                 
                    <input type="text" id="ccghm" maxlength="4" style="color: white;width: 100%; background-color: transparent; border-style: none" value="10" class="input_text" name="ccghm">
                    </center>
                </div><br>
            </div>
        </div>
    </div>
</div>
<div class="col-xs-12 col-sm-12 col-md-4 col-xs-10 animated bounceInLeft animated bounceInLeft" style="float: right; ">
        <div class="panel panel-filled">
            <div class="panel-heading">
                <div class="panel-tools">
                    <a class="panel-toggle"></a>
                </div>
                <span style="color:white">Año</span>
            </div>
            <div class="panel-body" style="width: 90%;">
                <div class="table-responsive">
                    <div class="Ilabel">   
                        <center>                 
                        <select name="eyear" class="input_text" style="background-color: transparent;border-style: none">
                               <option value="rnd">Rnd
                               <option value="2019">2019
                               <option value="2020">2020
                               <option value="2021">2021
                               <option value="2022">2022
                               <option value="2023">2023
                               <option value="2024">2024
                               <option value="2025">2025
                               <option value="2026">2026
                               <option value="2027">2027
                               <option value="2028">2028
                        </select>
                        </center>
                </div><br>
            </div>
        </div>
    </div>
</div>

<input type="hidden" name="tr" value="1000">
                     <input type="hidden" name="L" style="width: 20px" value="1L">
                     <br>
                   <br>
                  <a class="Lbutton" name="gerar" id="gerar"><i class="fa fa-cog fa-spin"></i> Generate Cards</a>
                  <br>
                 <br>
                <div align="center">
                 <div class="eighty">
                  <div>
                   <div class="clean" id="cleanText"></div>
                  </div>

</from>
</div>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script type="text/javascript" src="ccgen_files/js/ccgen_eng.js"></script>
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
    <!-- <script src="../loader.js"></script> -->
    
	
 </body>
</html>