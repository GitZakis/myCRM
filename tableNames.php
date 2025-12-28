<?
	$db_name = "asterisk";
	$db_user = 'cron';
	$db_pass = 'wild4TOP';
	
	$conn = mysql_connect('localhost', $db_user, $db_pass);
	if(!$conn)
		exit(sprintf("Konnte Verbindung zum Datenbankserver nicht herstellen:<br/>%s", mysql_error()));
	
	if(!mysql_select_db($db_name, $conn))
		exit(sprintf("Konnte die Datenbank %s nicht auswählen:<br/>%s", $db_name, mysql_error()));
	
	$res = mysql_query("select column_name from information_schema.columns where table_name='vicidial_list'");
	#$names = mysql_fetch_row($res);
	$names = array();
	while($row = mysql_fetch_array($res)){
		#echo $row[0];	echo "<br />";
		$names[] = sprintf("tmp.%s", $row[0]);
		#$names[] = sprintf("'%s'", $row[0]);
		#$names[] =  $row[0];
	}
	echo "<pre>";
	print_r($names);
	
	$sqnames = sprintf("(%s)", implode(',', $names));
	echo $sqnames;
?>