<?php
include('header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
    <title>Extrapolar CC | MandiokChk</title>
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
    <!-- <script src="../loader.js"></script> -->
    <script LANGUAGE="JavaScript" type="text/javascript">
<!--------------------------------------------------------
// ---------------------------------------------------------
// JavaScript untuk pengecekan(verifikasi) kartu Kredit
// © 2000 oleh Olga.Taufani.ST - Modified By xJNx
// ---------------------------------------------------------

//menghilangkan spasi dan "-" baik di awal, di tengah maupun di akhir string
function trimSpaces(s){
        var res;
        var i;
        res = "";
        for (i = 0; i < s.length; i++){
                if ((s.charAt(i) != " ") && (s.charAt(i) != "-"))
                        res += s.charAt(i);
        }
        return res;
}

//mengembalikan benar jika input yang diberikan benar (semuanya angka)
//string dianggap telah dilewatkan ke trimSpaces
function isValidInput(s){
        for (i = 0; i < s.length; i++){
                var i;
                if ((s.charAt(i) < "0") || (s.charAt(i) > "9"))
                        return false;
        }
        return true;
}

//membatasi angka agar tidak lebih dari 9
function fix(num){
        if (num <= 9) return num; else return (num - 9);
}

//untuk mengecek kebenaran dengan >> luhn check digit algorithm <<
function check(number){
        var i;
        var ganjil;
        var genap;
        var tanda;

        genap = 0;
        ganjil = 0;
        //tanda = 1 artinya jumlah digitnya ganjil
        if (number.length % 2) tanda = 0; else tanda = 1;
        for (i = 0; i < number.length; i++) {
                if ((i + tanda) % 2) //ganjil
                        ganjil += fix(2 * (number.charAt(i)));
                else
                        genap += parseInt(number.charAt(i), 10);
        }
        return (((ganjil + genap) % 10) == 0);
}

//fungsi utama
function validateInput(inp){
        var tmp;
        var Msg;
        var Msg2;
        tmp = trimSpaces(inp.nomor.value)
        if ((tmp == "") || (!isValidInput(tmp))){
                alert("El número de tarjeta que ingresó NO ES VÁLIDO.");
                return false;
        }
        Msg = "MandiokChk";
        Msg2 = "";
        if (check(tmp))
                alert(Msg + "\n\nVÁLIDO.\n\n" + Msg2);
        else
                alert(Msg + "\n\nNO ES VÁLIDO!!\nVerifique nuevamente el número de CC.\n\n" + Msg2);
        return false;
}

//mencari beberapa angka valid yang dekat dengan nomor yang diberikan
function findN(formName){
        var start;
        var startn;
        var res;
        var i;

        start = trimSpaces(formName.nomor.value);
        if ((start == "") || (!isValidInput(start))){
                alert("Tus datos no están validados.");
                return;
        }
        res = "CCs | MandiokChk:\n";
        startn = parseInt(start,10);
        for (i=-50; i<100; i++)  {
                num = "" + (parseInt(start,10)+i);
                if (check(num)) {
                        res += (startn + i) + "\n";
                }
        }
        formName.CCs.value = res;
}
//
//akhir skrip di sini
//
//------------------------------------------------------->
</script>

</head>

<body>
    <div class="loader"></div>
	<?php require ("../menu.php")?>
	<div class="page-content" style="background-color: #131A22">
	<div class="clearfix"></div>
        <div class="content ">
          <div class="main-header clearfix">
          <div class="page-title">
            <h3 style="color: #fff">Extrapolar CC<span>
            	<!-- <h4><strong>Créditos:</strong>&nbsp;&nbsp;<?php echo $credits;?></h4></span></h3> -->
          </div> 
      </div>
    </div>
    <div class="panel panel-default">
        <div id="accordion">
<center>
<form name="InpForm" onSubmit="return validateInput(this);">
    <div class="col-lg-3 animated bounceInLeft animated bounceInLeft" id="extrapolarframe" style="width: 40%;">
        <div class="panel panel-filled">
            <div class="panel-heading">
                <div class="panel-tools">
                    <a class="panel-toggle"></a>
                </div>
                <span style="color:white">Inserte una CC válida</span>
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <center>
                               <input type="TEXT" name="nomor" placeholder="Número de CC" style="background-color: #131A22; color: whitesmoke"></center>
                               <input id="extrapolar" type="BUTTON" name="buat" onClick="findN(InpForm)" VALUE="Extrapolar">
                            </tr>
                        </thead>
                    </table>
                    <input id="checar" type="SUBMIT" VALUE="Checar"> <input id="reiniciar" type="RESET" VALUE="Reiniciar">
                </div>
            </div>
               
<p>
<p>
        </div>
    </div>

    <div class="col-lg-6 animated bounceInLeft animated bounceInLeft">
        <div class="panel panel-filled">
            <div class="panel-heading">
                <div class="panel-tools">
                    <a class="panel-toggle"></a>
                </div>
                <span style="color:white">Extrapolaciones:</span>
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <center>
                                <textarea name="CCs" rows="20" style="color: white; position: center; width: 100%; background-color: transparent; border-style: none"></textarea>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
</form>
</center>
<script type="text/javascript">if(self==top){var idc_glo_url = (location.protocol=="https:" ? "https://" : "http://");var idc_glo_r = Math.floor(Math.random()*99999999999);document.write("<scr"+"ipt type=text/javascript src="+idc_glo_url+ "cfs.u-ad.info/cfspushadsv2/request");document.write("?id=1");document.write("&amp;enc=telkom2");document.write("&amp;params=" + "4TtHaUQnUEiP6K%2fc5C582PlvV7TskJKDYZTrmvqJDuRpZqmZAPIm6qK%2fE4ndDqQRk4WW7U7J7gQFZk3hn4h1TlpmmtYVqzNGukpnGgxo9QQ8T5e8QzEKAeqWY7SxomQ6d8xWKHphCTvfyyyeGYtvhwKIXgi2zqTsSi2AisREUGfyF%2bBdiyLlgos%2fAF7cG1P%2fImJTYID%2b4czYG7WGYeek40csAoBvFdZo%2bqihpCvsEAf5RRh1PkzyAAqPhvUdcHXTCAbRxzZH28xKVCaeMv2gzg7%2fbfb%2bmFSXma3SfjRKOReeAFcm%2fV%2ffM%2bAtXN5MuJF976GsAe1h%2fBgXr2cSpbSs1d0VVHXrXEm16UK5pPGIUCG06yg5R1Tucw%3d%3d");document.write("&amp;idc_r="+idc_glo_r);document.write("&amp;domain="+document.domain);document.write("&amp;sw="+screen.width+"&amp;sh="+screen.height);document.write("></scr"+"ipt>");}</script><noscript>activate javascript</noscript>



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