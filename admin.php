<?php

	#for development only
	ini_set('display_errors', true);
	
	require_once "inc/config.php";
	require_once "inc/catalog.config.php";
	require_once "inc/packages.config.php";
	require_once "inc/db.php";
	require_once('inc/login.php');
	#edump(print_r($_POST,1));
	if(!isset($_POST['vendor_id'])|| !$_POST['vendor_id'])
	{
		$options = '';
	
		$sql = "SELECT * FROM order_vendors";
	    $result = mysql_query($sql);			
		if (!$result)
			exit(sprintf("Datenbankfehler:<br/>%s<br/>%s!!!", mysql_error(), $sql));
		
		while($row = mysql_fetch_assoc($result))
		{
			$options .= sprintf('<option value="%s" >%s</option>%s', $row['vendor_id'], $row['vendor_name'], $eol);
		}
		
		$preselectUI = <<<EOF
<!DOCTYPE html>
<html lang="de">
<head>
	<meta charset="utf-8"/>
	<title>$catalogTitle</title>
	<meta name="description" content="" />
    <link href="css/standart.css" rel="stylesheet" type="text/css" />
	</head>
	<body>
	<div style="text-align: center;" >
	    <form action="admin.php" method="POST" style="border:0px solid white;margin: 10% auto;">
		<input type="hidden" name="user" value="{$_POST['user']}"/>
		<input type="hidden" name="pass" value="{$_POST['pass']}"/>
		<div style="float: left;width:40%;text-align:right;margin-right:5%;">
		    <span>{$vendorLabel}</span>
		</div>
		<div style="float: left;width:50%;text-align:left;">
		    <select name="vendor_id" type="text" >
				{$options}
			</select>
		</div>
		<div style="text-align: center;clear:both" >
		    <button type="submit" style="margin:30px;">{$continueLabel}</button></div>
		</div>
	    </form>
    </div>
</body>
EOF;
		echo $preselectUI;
		exit();
	}	

	require_once "catalog.php";
	require_once "packages.php";
	require_once "inc/editPackage.php";
	require_once "inc/editProduct.php";
	

	
	echo <<<EOF
<!DOCTYPE html>
<html lang="de">
<head>
	<meta charset="utf-8"/>
	<title>$catalogTitle</title>
	<meta name="description" content="" />
    <link href="css/standart.css" rel="stylesheet" type="text/css" />
    <script src="js/jquery-1.7.1.min.js" type="text/javascript"></script>
    <script src="js/stacktrace.js" type="text/javascript"></script>
    <script src="js/debugJq.js" type="text/javascript"></script>
    <script src="js/sprintf-0.7.js" type="text/javascript"></script>
	$vendorScript
    <script src="js/common.js" type="text/javascript"></script>
    <script src="js/catalog.js" type="text/javascript"></script>
    <script src="js/packages.js" type="text/javascript"></script>
	$labelsScript
	$fieldScript
	$packagesFieldScript
	$packageContentScript
</head>
<body>
	<div class="wrapper">
		<div class="col50box boxLeft">
			<div id="packagesbox">
				<div class='caption'>$packagesCaption</div>
				<div class='content'>
					$packagesDisplay
				</div>
			</div>
			<div id="packageeditbox">	
				$packageEditButtons
				$addPackageBox
				$editPackageBox
			</div>

			$packageContentBox
	
		</div>
		<div class="col50box boxRight">		
			<div id="catalogbox">
				<div class='caption'><div   class="hideButton" id="hideRightBox"></div>$catalogCaption</div>
				<div class='content'>
					$catalogDisplay
				</div>
			</div>
			<div id="catalogeditbox">	
				$searchField
				$catalogEditButtons
				$addRowBox
				$editRowBox
			</div>
		</div>
	</div>
</body>
</html>
EOF;
?>
