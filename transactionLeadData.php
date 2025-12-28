<?php
	
	require_once "inc/config.php";
	require_once "inc/packages.config.php";
	require_once "inc/db.php";
    if(!checkAuth())
       exit('auth error');
	
	connect();
	if(!isset($_GET['transaction_ID'])) exit(__FILE__.' Required transaction_ID missing!');	

	$sql = "SELECT ot.address1, ot.address2, ot.postal_code, ot.city, phone, fax,
	ot.email, ot.first_name, ot.last_name, comments
	FROM  order_transaction AS ot,vicidial_list AS vl
	WHERE  transaction_ID = {$_GET['transaction_ID']}
	AND  vl.lead_id = ot.lead_ID";
	
	#edump($sql);
    $result = mysql_query($sql);
    
    if (!$result)
        exit(sprintf("Datenbankfehler:<br/>$sql\n%s", mysql_error()));

    if (mysql_num_rows($result) > 0)
    {
        echo json_encode(mysql_fetch_assoc($result));
	}
	else
		echo json_encode(array("ERROR"=>mysql_error()));

?>
