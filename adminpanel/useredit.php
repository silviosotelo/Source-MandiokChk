<?php
session_start();

if(empty($_SESSION['email'])){
header('location: /account');
}

if(empty($_SESSION['admin'])){
header('location: /adminpanel/index.php');
}
if($_SESSION['admin']==0||$_SESSION['admin']==2){
header('location: /?msg=YOU NOT ADMIN!!!!!');
}

include('../config.php');

if($_GET['user']){

$ngmail=$_GET['user'];
$username = mysql_real_escape_string($ngmail);
$uplink=$_SESSION['email'];
	             $cekuser = mysql_query("SELECT * FROM user WHERE email='$ngmail'");
$jumlah = mysql_num_rows($cekuser);
if($jumlah==1){
     $query = "SELECT * FROM user WHERE email='$ngmail'";
                    $exe = mysql_query($query);
                    $no = 1;
                    while($row = mysql_fetch_assoc($exe)){
                        $ngemail = $row['email']; 
                        $credit = $row['credits'];    
                        $bannednya = $row['banned'];                    
                        $admin = $row['admin']; 
                    }
                    if($admin==0){
$type='Usuario Gratuito';
}
if($admin==1){
$type='Admin';
}
if($admin==2){
$type='Usuario VIP';
}
if($admin==3){
$type='Vendedor';
}
if($admin==4){
$type='Donador';
}
         if($_POST['posting']){
                $ucre=$_POST['updatecre'];
                $cre=$_POST['cre'];
                $aksi=$_POST['aksi'];
                $topup=$_POST['topup'];
                $topcre=$_POST['topcre'];
                $topamount=$_POST['topamount'];
                $ban=$_POST['status'];
                $uban=$_POST['updatestatus'];
                $mail=$_POST['email'];
                $umail=$_POST['updatemail'];
                $tipenya=$_POST['tipe'];
                $utipe=$_POST['updatetipe'];
                if($tipenya==0){
                $tipe='Usuario Gratuito';
                }
                if($tipenya==1){
                $tipe='Admin';
                }
                if($tipenya==2){
                $tipe='Usuario VIP';
                }
                if($tipenya==3){
                $tipe='Moderador';
                }
                if($tipenya==4){
                $tipe='Dueño';
                }
                 if($utipe==1){
                 mysql_query("UPDATE `user` SET `admin`='$tipenya' WHERE email='$ngemail'");
$form.='======================<br/>
Actualizacion de Estado Exitoso - KeranaChk
<br/>
[-] Usuario : '.$ngemail.'
<br/>
[-] De :  '.$type.' 
<br/>
[-] Para : '.$tipe.'
<br/>
======================';
                 }
                 
                 if($umail==1){
                 mysql_query("UPDATE `user` SET `email`='$mail' WHERE email='$ngemail'");
$form.='======================<br/>
Actualizacion de Correo Exitoso - KeranaChk
<br/>
[-] De :  '.$ngemail.' 
<br/>
[-] Para : '.$mail.'
<br/>
======================';
                 }
                
                 if($topup==1){
                 $pluscre=$credit+$topcre;
                 $date = Fecha("Y/m/d");
                 $orderid = 'CCH-ID-PULSA-'.rand(10000000000,3000000000000);
                 mysql_query("UPDATE `user` SET `credits`='$pluscre', `orders`=orders+1 WHERE email='$mail'");
                 mysql_query("INSERT INTO `orders`(id, email, amount, credit, payment, date) VALUES ('$orderid','$mail','$topamount','$topcre','Pulsa','$date')");
$pesan1  = "Usted ha aceptado crédito de KeranaChk \n\n 
DETALLES DE TRANSACCION :\n\n 
NUMERO DE ORDEN: ".$orderid."\n\n
TOTAL: ".$topamount."\n\n
TOTAL DE CREDITOS: ".$topcre."\n\n";
$title1='USTED HA RECIBIDO CREDITOS DE KeranaChk';
$header1 = 'DE: KeranaChk <chk@KeranaChk.xyz>';
$kirimEmail1 = mail($mail, $title1, $pesan1, $header1);
                 $form.='======================<br/>
Actualizacion Exitosa - KeranaChk
<br/>
[-] Usuario :  '.$mail.' 
<br/>
[-] Estado : '.$type.'
<br/>
[-] Cerditos : '.$topcre.'
<br/>
[-] Cantidad : '.$topamount.'
<br/>
[-] Metodo De Pago : Pulsa
<br/>
[-] ID : '.$orderid.'
<br/>
======================';
                 
                 
                 
                 
                 }
                 if($uban==1){
                 if($ban==1){
                 mysql_query("UPDATE `user` SET `banned`='$ban' WHERE email='$mail'");
$form.='======================
<br/>
Baneo de cuenta Exitoso - KeranaChk
<br/>
[-] Usuario :  '.$mail.' 
<br/>
======================';
                 }
                 if($ban==0){
                 mysql_query("UPDATE `user` SET `banned`='$ban' WHERE email='$mail'");
$form.='======================<br/>
Desbaneo de cuenta Exitoso - KeranaChk
<br/>
[-] Usuario :  '.$mail.' 
<br/>
======================';
                 }
                 }
                 if($ucre==1){
                 if($cre > 0){
                 if($aksi==1){
                 $pluscre=$credit+$cre;
                 mysql_query("UPDATE `user` SET `credits`='$pluscre' WHERE email='$mail'");
                 $form.='======================<br/>
Creditos agregados exitosamente - KeranaChk
<br/>
[-] Usuario :  '.$mail.' 
<br/>
[-] Cantidad : '.$cre.'
<br/>
======================';
                 }
                 if($aksi==2){
                 $mincre=$credit-$cre;
                 mysql_query("UPDATE `user` SET `credits`='$mincre' WHERE email='$mail'");
                 $form.='======================<br/>
Creditos borrados exitosamente - KeranaChk
<br/>
[-] Usuario :  '.$mail.' 
<br/>
[-] Cantidad : '.$cre.'
<br/>
======================';
                 }
                 }
                 }
                 if($uban==2 && $ucre==2 && $topup==2 && $umail==2 && $utipe==2){
                 $form='¡Nada puede estar en la edición!';
                 }
echo'<html><head><title>Actualizacion De Usuario</title></head><body><center><font size="10">ACTUALIZACION DE USUARIO</font><hr>';           
echo $form;
echo'<br/><a href="index.php">Back</a></center></body></html>';
}else{
header("location: index.php?msg=ups!!.. ¡FORMULARIO VACIO!");           
}
}else{                
header("location: index.php?msg=ups!!.. ¡USUARIO NO EXISTE!");
}
}else{
header("location: index.php?msg=ups!!.. ¡EL USUARIO ESTÁ VACÍO!");	
}
?>