<?php
    require "inc/config.php";
    require "inc/db.php";
    if(!checkAuth())
       exit('');   
	#print_r($_GET);
	$sql = "UPDATE $transaction_table SET
	storno=1,
	transaction_comment='{$_GET["transaction_comment"]}' 
	WHERE transaction_ID={$_GET['id']} ";
	connect();
	$res = mysql_query($sql);
	if(mysql_affected_rows() == 1)
	print "OK";
	else print(mysql_error());
?>
