<?php

$listValue = "";

	if($_SERVER['REQUEST_METHOD'] == 'POST')
	{		if(!empty($_POST['list']))
		$res = preg_match_all("/\d+\.\d+\.\d+\.\d+\:\d+/", $_POST['list'], $match);

		if($res)
		foreach($match[0] as $value)
		$listValue .= $value."\n";

	}

?>
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
Enter proxy list to filter:
<br><textarea name="list" cols="50" rows="15"><?php echo trim($listValue); ?></textarea>
<p><input type="submit" value="Submit">
</form>