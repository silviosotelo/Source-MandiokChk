<?php
set_time_limit(0);

	if($_SERVER['REQUEST_METHOD'] == 'POST')
	{		if(!empty($_POST['list']))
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
Enter proxy list: (example: 64.221.131.174:1080)
<br><textarea name="list" cols="50" rows="15"></textarea>
<p><input type="submit" value="Submit">
</form>