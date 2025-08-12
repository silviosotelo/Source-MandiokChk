<?php
include('header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
    <title>ProxyChk | MandiokChk</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <link rel="icon" type="image/png" href="../favicon.png" />
    <meta content="" name="description" />
    <meta content="" name="author" />
    <link href="../assets/plugins/font-awesome/css/font-awesome.css" rel="stylesheet" type="text/css" />
      <link href="../ccgen/styles.css" rel="stylesheet" type="text/css" />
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

<body>
  <div class="loader"></div>

  <?php include ("../menu.php")?>
  <div class="page-content" style="background-color: #131A22">
  <div class="clearfix"></div>
        <div class="content ">
          <div class="main-header clearfix">
          <div class="page-title">
            <h3 style="color: white">Checker de Proxys<span>
              <!-- <h4><strong>Creditos:</strong>&nbsp;&nbsp;<?php echo $credits;?></h4></span></h3> -->
          </div> 
      </div>
    </div>
    <div class="panel panel-default">
        <div id="accordion">

<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">

<div class="col-lg-6 animated bounceInLeft animated bounceInLeft">
        <div class="panel panel-filled">
            <div class="panel-heading">
                <div class="panel-tools">
                    <a class="panel-toggle"></a>
                </div>
                <span style="color:white">Coloca tu lista de Proxys. Ejemplo: 123.123.123.123:8080.
<br></span>
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <textarea name="list" cols="50" rows="15" style="color: white;width: 100%; background-color: transparent; border-style: none; text-align: center;" ><?php echo trim($listValue); ?></textarea>
                            </tr>
                        </thead>
                    </table>
                </div>
               <center><p><input type="submit" value="Iniciar" id="iniciar"></center>
            </div>
        </div>
    </div>
</form>
<?php
set_time_limit(0);

    if($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        if(!empty($_POST['list']))
        {
         $ipPorts = explode("\n", trim($_POST['list']));

         echo "
         <table class=\"proxy\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
         <tr>
         <td class=\"proxy-title\" width=\"75\"><b>PROXY</b></td>
         <td class=\"proxy-title\" width=\"70\"><b>Port</b></td>
         <td class=\"proxy-title\" width=\"60\"><b>Status</b></td>
         </tr>"
         ;

            foreach($ipPorts as $ipPortsValues)
            {
             list($ip, $port) = explode(":", trim($ipPortsValues));

                if(@fsockopen($ip, $port, $errno, $errstr, 4))
                {
                 echo "<tr>
                 <td class=\"proxy-title\" id=\"contentlive\" width=\"100\" ><b>".$ip.":".$port."</b></td>
                 <td class=\"proxy-title\" id=\"contentlive\" width=\"50\"><b>".$port."</b></td>
                 <td class=\"proxy-title\" id=\"contentlive\" width=\"50\" color=\"green\"><b>LIVE</b></td>
                 </tr>\n";
                }
                else
                {
                 echo "<tr <tr>
                 <td class=\"proxy-title\" id=\"contentdie\" width=\"110\">".$ip."</td>
                 <td class=\"proxy-title\" id=\"contentdie\" width=\"50\">".$port."</td>
                 <td class=\"proxy-title\" id=\"contentdie\" width=\"50\" color=\"red\">Die</td>
                 </tr>\n";
                }

                flush();
            }

         echo "</table>\n";
        }
    }

?>


        </div>
    </div>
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
</html>