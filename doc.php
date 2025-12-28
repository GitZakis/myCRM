<!DOCTYPE html>

<?php

	echo <<<EOF
<html lang="en">
	<head>
		<meta charset="utf-8"/>
		<title>$title</title>
	</head>
	<body >
		<div>
			<pre style="	font-family: Verdana, Arial, Helvetica, sans-serif;font-size: 1.0em;">
EOF;

	if(!isset($_GET['topic']))
	{
		$dh = opendir("/usr/src/astguiclient/trunk/docs/") or die('oops');
		echo '<div style ="margin-top:15%">Select Topic</div>';
		while($file = readdir($dh))
		{
			if($file == '.' || $file == '..' )
				continue;
			$filename = basename($file);
			printf('<a href="%s?topic=%s">%s</a><br/>', $_SERVER['PHP_SELF'], $filename, $filename);
		}		
	}
	else
	{
		$topic = basename($_GET['topic']);
		print file_get_contents("/usr/src/astguiclient/trunk/docs/$topic");
	}
echo "
			</pre>
		</div>
	</body>
</html>"
?>