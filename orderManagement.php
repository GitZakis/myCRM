<?php

	#for development only
	ini_set('display_errors', true);
	
	require_once "inc/config.php";
	#edump(print_r($_POST,1));
	$action = 'orderManagement.php';
	require_once "inc/db.php";
	require_once('inc/login.php');
	
	
	if(!isset($_POST['vendor_id'])|| !$_POST['vendor_id'])
	{
		$options = '';
	
		$sql = "SELECT * FROM order_vendors";
	    $result = mysql_query($sql);			
		if (!$result)
			exit(sprintf("Datenbankfehler:<br/>%s<br/>%s!!!", mysql_error(), $sql));
		
		while($row = mysql_fetch_assoc($result))
		{
			if(!isset($_POST['vendor_id'])|| !$_POST['vendor_id'])
				$_POST['vendor_id'] = $row['vendor_id'];
			$options .= sprintf('<option value="%s">%s</option>%s', $row['vendor_id'], $row['vendor_name'], $eol);
		}
		
		$preselectUI = <<<EOF
<!DOCTYPE html>
<html lang="de">
<head>
	<meta charset="utf-8"/>
	<title>$title</title>
	<meta name="description" content="" />
    <link href="css/standart.css" rel="stylesheet" type="text/css" />
	</head>
	<body>
	<div style="text-align: center;" >
	    <form action="orderManagement.php" method="POST" style="border:0px solid white;margin: 10% auto;">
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

$selectVendor = <<<EOF

	<div style="text-align: center;" >

		    <p style="margin:10px" >{$vendorLabel}</p>

		    <select name="vendor_id" type="text" >
				{$options}
			</select>

    </div>

EOF;
		#echo $preselectUI;
		#exit();
	}		
	
	require_once "transaction.php";
	
?>
