<?php
$server = "localhost";
$user = "u879629294_mchk";
$passmysql = "Mandiok2k19#";
$dbname = "u879629294_mchk";
// Conectar
$conexion = mysqli_connect($server, $user, $passmysql, $dbname);
// Comprobar conexión
if($conexion->connect_error){
    die("La conexión ha fallado, error número " . $db->connect_errno . ": " . $db->connect_error);
}


// $conn = mysqli_connect("mihost", "usuario", "contraseña", "basedatos");

// $id_usuario = $_POST["id"];

// $sentencia = mysqli_prepare("SELECT * FROM usuarios WHERE id = ?");
// mysqli_stmt_bind_param($sentencia, "i", $id_usuario);
// mysqli_stmt_execute($sentencia);






mysqli_query($conexion, "CREATE TABLE IF NOT EXISTS `api` ( `api` varchar(32) NOT NULL, `author` varchar(32) NOT NULL, `status` varchar(32) NOT NULL, `date` varchar(255), PRIMARY KEY (`api`) ) ENGINE=MyISAM DEFAULT CHARSET=utf8");

mysqli_query($conexion, "CREATE TABLE IF NOT EXISTS `invitecode` ( `Num` varchar(32) NOT NULL, `Author` varchar(32) NOT NULL, `Registered` varchar(32) NOT NULL, `Date` varchar(255), `Regby` varchar(255) NOT NULL, PRIMARY KEY (`Num`) ) ENGINE=MyISAM DEFAULT CHARSET=utf8");

mysqli_query($conexion, "CREATE TABLE IF NOT EXISTS `invitecodepaid` ( `Num` varchar(32) NOT NULL, `Author` varchar(32) NOT NULL, `Registered` varchar(32) NOT NULL, `Date` varchar(255), `Regby` varchar(255) NOT NULL, PRIMARY KEY (`Num`) ) ENGINE=MyISAM DEFAULT CHARSET=utf8");

mysqli_query($conexion, "CREATE TABLE IF NOT EXISTS `invitecodeforpaid` ( `Num` varchar(32) NOT NULL, `Author` varchar(32) NOT NULL, `Registered` varchar(32) NOT NULL, `Date` varchar(255), `Regby` varchar(255) NOT NULL, PRIMARY KEY (`Num`) ) ENGINE=MyISAM DEFAULT CHARSET=utf8");

mysqli_query($conexion, "CREATE TABLE IF NOT EXISTS `invitecodefortest` ( `Num` varchar(32) NOT NULL, `Author` varchar(32) NOT NULL, `Registered` varchar(32) NOT NULL, `Date` varchar(255), `Regby` varchar(255) NOT NULL, PRIMARY KEY (`Num`) ) ENGINE=MyISAM DEFAULT CHARSET=utf8");

mysqli_query($conexion, "CREATE TABLE IF NOT EXISTS `giftcode` ( `num` varchar(32) NOT NULL, `author` varchar(32) NOT NULL, `amount` varchar(32) NOT NULL, `registered` varchar(32) NOT NULL, `date` varchar(255), `regby` varchar(255) NOT NULL, PRIMARY KEY (`num`) ) ENGINE=MyISAM DEFAULT CHARSET=utf8");

mysqli_query($conexion, "CREATE TABLE IF NOT EXISTS `orders` ( `id` varchar(32) NOT NULL, `email` varchar(32) NOT NULL, `amount` varchar(32) NOT NULL, `credit` varchar(32) NOT NULL,  `payment` varchar(255) NOT NULL, `date` varchar(255), PRIMARY KEY (`id`) ) ENGINE=MyISAM DEFAULT CHARSET=utf8");

mysqli_query($conexion, "CREATE TABLE IF NOT EXISTS `user` (`email` varchar(32) NOT NULL, `password` varchar(255) NOT NULL, `credits` varchar(255) NOT NULL, `banned` varchar(255) NOT NULL, `admin` varchar(255) NOT NULL,`orders` varchar(255) NOT NULL, `regby` varchar(32) NOT NULL, `invitecode` varchar(255) NOT NULL, `registerdate` varchar(32) NOT NULL, PRIMARY KEY (`email`) ) ENGINE=MyISAM DEFAULT CHARSET=utf8");

mysqli_query($conexion, "CREATE TABLE IF NOT EXISTS `news`( `id` int(5) NOT NULL auto_increment,`message` varchar(300) NOT NULL, `date` varchar(300) NOT NULL, PRIMARY KEY (`id`)  ) ENGINE=MyISAM DEFAULT CHARSET=utf8");

mysqli_query($conexion, "CREATE TABLE IF NOT EXISTS `lives`( `id` int(5) NOT NULL auto_increment,`numerolive` varchar(300) NOT NULL, `fechalive` varchar(300) NOT NULL, `usuariolive` varchar(300) NOT NULL, PRIMARY KEY (`id`)  ) ENGINE=MyISAM DEFAULT CHARSET=utf8");

?>