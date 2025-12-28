<?php
	
	require_once "inc/config.php";
	require_once "inc/packages.config.php";
	require_once "inc/db.php";
    if(!checkAuth())
       exit('auth error');
	connect();
	$param = print_r($_POST, 1);
	header('Content-type: application/json');
	#edump( $param);
	#exit(json_encode($_POST));
	#$products2find = $_GET['order_nr'];
	
	/*$sql = "SELECT prod.product_ID, prod.order_nr, prod.description, pos.amount, prod.unit, pos.price, pos.subtotal, prod.tax,
	IF(NOW() BETWEEN prod.from_date AND prod.to_date ,1,0) AS availability
	FROM order_positions AS pos, order_products AS prod, order_transaction AS trans
	WHERE pos.transaction_ID = trans.transaction_ID
		AND prod.product_ID = pos.product_ID 
		AND trans.transaction_ID = {$_GET['transaction_ID']}
		
	ORDER BY prod.sort_order";*/
	
	$rows = array();
	$vendor_id = $_POST['vendor_id'];
	unset($_POST['vendor_id']);
	#foreach($products2find as $order_nr)
	foreach($_POST as $key=>$val)
	{
		if(!is_numeric($key))
			exit(json_encode(array("ERROR"=>'PID must be a number')));	
		$sql = "SELECT product_ID, order_nr, description, price, tax FROM order_products WHERE order_nr='{$val['order_nr']}'
		AND vendor_id=$vendor_id AND NOW() BETWEEN from_date AND to_date AND  active = 1";
	#	error_log(__FILE__.':'.$sql);
		$result = mysql_query($sql);
		while ($row = mysql_fetch_assoc($result))
        {
			$taxFactor = 1+ ($row['tax']/100);
			$row['gross'] = sprintf("%.2f $currency", round($row['price'] * $taxFactor, 2));
			$row['price'] = str_replace('.', ',', $row['price'])." $currency";
			#$var = print_r($row, true);
			#error_log(__FILE__.':'.preg_replace("/\r\n/",'',$var));
			$rows[$key] = $row;
		}
		if(!isset($rows[$key])){
			$rows[$key]['description'] = '<b>NICHT LIEFERBAR</b>';
			$rows[$key]['price'] = $rows[$key]['gross'] = '0,00 €';
		}
	}
	#edump(print_r($rows, 1));
	echo json_encode($rows);
	

?>
