<?php

	#for development only
	ini_set('display_errors', true);
	
	require_once "inc/config.php";
	#edump(print_r($_GET,1));
	$action = 'toolbox.php';
	require_once "inc/db.php";
	require_once('inc/login.php');

	$sql = "SELECT user, full_name FROM vicidial_users";
	$res = mysql_query($sql);
	if(!$res)
	{
		edump(implode(',', $_GET) ."\n".mysql_error());
		exit(mysql_error());
	}
	$userSelect = '';
	$jsUsers = "var users ={};\n";
	while ($row = mysql_fetch_assoc($res))
    {
		if(is_numeric($row['user']) && 5000>$row['user'])
		{
			### SHOW AGENTS LIST
			$userSelect  .= sprintf('<option value="%s" >%s</option>%s', $row['user'], $row['full_name'], $eol);
			### SAVE AS JS OBJECT
			$jsUsers .=  sprintf("users['%s']='%s';\n", $row['user'], $row['full_name']);
		
		}
	}
	echo <<<EOF
<!DOCTYPE html>
<html lang="de">
	<head>
		<meta charset="utf-8"/>
		<title>Admin Toolbox</title>
		<link href="css/standart.css" rel="stylesheet" type="text/css" />
		<script src="js/jquery-1.7.1.min.js" type="text/javascript"></script>
		<script src="js/stacktrace.js" type="text/javascript"></script>
		<script src="js/debugJq.js" type="text/javascript"></script>
		<script src="js/sprintf-0.7.js" type="text/javascript"></script>
		<script src="js/common.js" type="text/javascript"></script>
		<script src="js/admin.js" type="text/javascript"></script>
		<script  type="text/javascript">$jsUsers</script>
		<style type="text/css">
			.label50{
				/*width:50%;
				display:inline-block;*/
				float:left;
				height:29px;
				margin:10px;
				clear:left;
			}
			.box80
			{
				width:80%;
				margin: 20px auto;
			}
			.fleft{float:left;}
			.fright{float:right;}
			#adminForm{font-size:20px;}
			#adminForm select, #adminForm input
			{margin:10px;float:right;}
			#adminResult
			{margin:20px;}
		</style>
	</head>
	<body >
		<div class="wrapper">
			<div class="box80">
			<!--<h1 style="color:red;font-size:25px;text-align:center;">ACHTUNG - WIRD AKTUELL ERWEITERT - BITTE NICHT BENUTZEN !!!</h1>-->
				<div class='content' id="adminForm">
					<div class="col50box fleft">
						<div class="fright" style="width:100%;">
							<div class="label50">Aktion</div>
							<select id="admin_action">
								<option value="change_owner">Leadeigentümer ändern</option>
							</select>
							<br/>
							<div class="label50">Listen ID</div>
							<input id="list_id" value="" />									
						</div>							
					</div>
					<div class="col50box fright">
						<div class="label50">Alter Eigentümer</div>
						<select id="current_owner">
							$userSelect
						</select>											
						<br/>
						<div class="label50">Neue(r) Eigentümer</div>
						<select id="new_owner"  multiple>
							$userSelect
						</select>						
					</div>
					<div style="text-align:center">
						<button onclick="return prepareAction()" style="margin:0 auto;">Ausführen</button>
					<div>
					<div class='content' id="adminResult">
					</div>						
				</div>
			</div>
		</div>
	</body>
</html>

EOF
;	
	
	
?>
