<?php
	
	require_once "inc/config.php";
	require_once "inc/packages.config.php";
	require_once "inc/db.php";
	if(!checkAuth())
		exit('auth error');
	#error_log('packageContentNames:'.implode(',', $packageContentNames));


	if(0){
	echo "<!-- packageContentTemplate:";
	print_r($packageContentTemplate);
	echo "-->";
	edump("packageContentHeader:$packageContentHeader");
	}
	
	$transactionContentDisplay .= $packageContentHeader;
	
	$ajax = (preg_match("/^transactionContent/", basename($_SERVER["REQUEST_URI"])) ? 1 : 0);
	connect();
	if(!isset($_GET['transaction_ID'])) exit(__FILE__.' Required transaction_ID missing!');	

	$sql = "SELECT prod.product_ID, prod.order_nr, prod.description, pos.amount, prod.unit, pos.price, pos.subtotal, prod.tax,
	IF(NOW() BETWEEN prod.from_date AND prod.to_date ,1,0) AS availability, prod.active, trans.campaign_id
	FROM order_positions AS pos, order_products AS prod, order_transaction AS trans
	WHERE pos.transaction_ID = trans.transaction_ID
		AND prod.product_ID = pos.product_ID 
		AND trans.transaction_ID = {$_GET['transaction_ID']}
	ORDER BY prod.sort_order";
	#error_log(__FILE__.':'.$ajax);
	edump(__FILE__.':'.$sql);
	$result = mysql_query($sql);
    
	if (!$result)
		exit(sprintf("Datenbankfehler:<br/>$sql\n%s", mysql_error()));
	
	$campaign_id = '';
	if (mysql_num_rows($result) > 0)
	{
		$odd=true;
		$transactionRowsDisplay = '';
		while ($row = mysql_fetch_assoc($result))
		{
			if(!$campaign_id)
			{
				$campaign_id = $row['campaign_id'];
			}
			$taxFactor = 1+ ($row['tax']/100);
			$row['gross'] = sprintf("%.2f $currency", round($row['price'] * $taxFactor, 2));
			$row['price'] = str_replace('.', ',', $row['price'])." $currency";
			$row['subtotal'] = str_replace('.', ',',$row['subtotal'])." $currency";
			$active = ($row['active'] ? '' : 'disabled');
			#error_log(__FILE__.': availability:'.$row['availability'].':'.($row['availability']? ' notavailable ' : '' ).($odd?'odd':'even'));
			$transactionRowsDisplay .= sprintf(
				$packageTemplate, ($row['availability']? '' : ' notavailable ' ).($odd ? "odd$active":"even$active"), $row['product_ID'],
				str_replace(',', '.', sprintf('%.2f', $taxFactor)));
				#$packageTemplate, ($odd?'odd':'even'), $row['product_ID'], str_replace(',', '.', sprintf('%.2f', $taxFactor)));
	
			foreach($packageContentTemplate as $key=>$field)
			{
				if($field[1])
				{
					#error_log("$key => {$packageContentTemplate[$key]} {$row[$key]}");
					#exit(sprintf("template:%s\n,values:%s\n", implode(',',$packageContentTemplate[$key]), implode(',',$row[$key])));
					$transactionRowsDisplay .=  sprintf( $packageContentTemplate[$key], $key, $row[$key]);
				}
			}		   
			$odd = !$odd;
			$transactionRowsDisplay .= "\n\t\t</tr>";
		}
	}
	$transactionContentDisplay = sprintf('<table class="catalog" data-campaign_id="%s" >
	', $campaign_id). $packageContentHeader;
	
	$transactionRowsDisplay .= "
	</table>
	$packageContentScript
	";	
	#error_log(__FILE__.' packageContentScript:'.$packageContentScript);
	$transactionContentDisplay .= $transactionRowsDisplay;
	if($ajax)#print only if ajax request
	{
		header("Content-type: text/html;charset:UTF-8");
		#edump ($transactionContentDisplay);
		echo ($transactionContentDisplay);
	}

?>