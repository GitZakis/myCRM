<?php	
	#for development only
	ini_set('display_errors', true);
	require_once "inc/config.php";
	require_once "inc/db.php";
	connect();
    if(!checkAuth())
       exit('Keine Berechtigung!');
	
	#exit(print_r($_GET,1)); 
	   
	if(! ( $_GET['current_owner'] && $_GET['new_owner']) )
		exit(" current_owner:{$_GET['current_owner']} new_owner:{$_GET['new_owner']} erforderlich!");
	$list_id_cond =  $_GET['list_id'] ? sprintf(" AND list_id='%s'",(int)$_GET['list_id']) : '';
	$current_owner = (int)$_GET['current_owner'];
	$new_owner =  $_GET['new_owner'];
	if(! $current_owner && $new_owner)
		exit("current_owner:$current_owner new_owner:$new_owner erforderlich!");
	$sql = "SELECT * FROM vicidial_list WHERE owner='$current_owner'  $list_id_cond";
	#$sql = "SELECT * FROM vicidial_list WHERE list_id='{$_GET["list_id"]}' AND owner='{$_GET["current_owner"]}' ";
	#edump(print_r( $_GET, 1));
	edump($sql);
	$res = mysql_query($sql);
	if (!$res)
	{
		edump(mysql_error());
		exit(mysql_error());
	}
	$result = mysql_affected_rows();
	if(!$result)
	echo('Keine Adressen gefunden!<br/>');
	else
	{
		$limit = floor($result/count($new_owner));
		$diff = $result - $limit*count($new_owner);
		$actLimit = $limit + $diff;
		$newOwner = $_GET['new_owner'];
		$backupRow = 0;
		foreach($newOwner as $actNewOwner)
		{
			while($row = mysql_fetch_assoc($res))
			{
				$row['owner'] = $actNewOwner;
				$row['modify_date'] = date("Y-m-d H:i:s");
				$values = implode(',', array_map(function($val){return $val ? "'$val'": "''";},array_values($row)));
				$sql = "INSERT INTO vicidial_list_log VALUES ($values) ";
				$rowres = mysql_query($sql);
				if(!$rowres)
				{			
					edump($sql.mysql_error());
					exit($sql.mysql_error());
				}
				if(	++$backupRow==$actLimit)
				{
					$backupRow = 0;
					$actLimit = $limit;
					break;
				}
			}			
		}

		#exit('test ok');
		$actLimit = $limit + $diff;
		foreach($newOwner as $actNewOwner)
		{			
			$sql = "UPDATE vicidial_list SET owner='$actNewOwner' WHERE owner='$current_owner'  $list_id_cond LIMIT $actLimit";
			$res = mysql_query($sql);
			if (!$res)
			{
				edump($sql.':'.mysql_error());
				exit(mysql_error());
			}
			$update = mysql_affected_rows();
			if($actLimit != $update)
			{
				edump(sprintf($actNewOwner +' Fehler: %d Adressen gefunden -> %d Adressen geändert!', $actLimit, $update));
				exit(sprintf($actNewOwner +' Fehler: %d Adressen gefunden -> %d Adressen geändert!', $actLimit, $update));
			}
			$actLimit = $limit;
		}
		echo $result . " Adressen geändert.<BR/>";		
	}

	
	#################CALLBACKS
	#$sql = "SELECT * FROM vicidial_callbacks WHERE user='$current_owner' AND status != 'INACTIVE'	AND recipient='USERONLY' 	$list_id_cond";

	$sql = "SELECT * FROM vicidial_callbacks 
	WHERE user='$current_owner' 
	AND status != 'INACTIVE'	AND recipient='USERONLY' 	$list_id_cond";
	edump($sql);
	$res = mysql_query($sql);
	if (!$res)
	{
		edump(mysql_error());
		exit(mysql_error());
	}
	$result = mysql_affected_rows();
	if(!$result)
	exit('Keine Callbacks gefunden!');

	while($row = mysql_fetch_assoc($res))
	{
		$row['comments'] = $actNewOwner;
		$row['entry_time'] = date("Y-m-d H:i:s");
		$values = implode(',', array_map(function($val){return $val ? "'$val'": "''";},array_values($row)));
		$sql = "INSERT INTO vicidial_callbacks_log VALUES ($values) ";
		$rowres = mysql_query($sql);
		if(!$rowres)
		{			
			edump($sql.mysql_error());
			exit($sql.mysql_error());
		}
	}
	
	
	#exit('test ok');
	$sql = "UPDATE vicidial_callbacks AS cb, vicidial_list AS vl SET cb.user=vl.owner WHERE cb.user='$current_owner'  AND cb.status != 'INACTIVE'
	AND cb.recipient='USERONLY'  AND vl.lead_id = cb.lead_id $list_id_cond";
	$res = mysql_query($sql);
	edump($sql);
	if (!$res)
	{
		edump($sql.':'.mysql_error());
		exit(mysql_error());
	}
	$update = mysql_affected_rows();
	if($result != $update)
	{
		edump(sprintf('Fehler: %d Callbacks gefunden -> %d Callbacks geändert!', $result, $update));
		exit(sprintf('Fehler: %d Callbacks gefunden -> %d Callbacks geändert!', $result, $update));
	}

	echo $result . " Callbacks geändert.<BR/>";
?>

