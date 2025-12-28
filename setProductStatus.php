<?php
	require_once "inc/config.php";
	require_once "inc/db.php";
    if(!checkAuth())
       exit('auth error');
	connect();
	
	$sql = "UPDATE order_products SET active={$_GET['active']} WHERE product_ID='{$_GET['product_ID']}'";
	edump($sql);
	$res = mysql_query($sql);
	if($res)
		echo "OK";
	else
		echo "sql ".mysql_error();
?>