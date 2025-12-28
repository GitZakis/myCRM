<?php
	
	require_once "inc/config.php";
	require_once "inc/packages.config.php";
	require_once "inc/db.php";
    if(!checkAuth())
       exit('AuthError');
	setlocale(LC_ALL,'de_DE@euro', 'de_DE', 'de', 'ge');

	if(0){
	echo "<!-- packageContentTemplate:";
	print_r($packageContentTemplate);
	echo "-->";
	error_log("packageContentHeader:$packageContentHeader");
	}
	

	
	$ajax = (preg_match("/^packageContent/", basename($_SERVER["REQUEST_URI"])) ? 1 : 0);
	connect();
	if(!isset($_GET['transaction_ID'])) exit(__FILE__.' Required transaction_ID missing!');
	$sql = <<<EOF
	SELECT prod.product_ID, prod.order_nr, prod.description, pos.amount, prod.unit, prod.price, pos.subtotal, prod.tax 
	FROM order_positions AS pos, order_products AS prod, order_transaction AS trans
	WHERE pos.transaction_ID = trans.transaction_ID
		AND prod.product_ID = pos.product_ID 		
		AND trans.transaction_ID = {$_GET['transaction_ID']}
	ORDER BY prod.sort_order
EOF;
#AND trans.transaction_date BETWEEN prod.from_date AND prod.to_date
    
    $result = mysql_query($sql);
    
    if (!$result)
        exit(sprintf("Datenbankfehler:<br/>$sql\n%s", mysql_error()));
	#error_log(__FILE__.' result ok ' . $packageTemplate);
	#edump(' result ok ' . $sql);

    if (mysql_num_rows($result) > 0)
    {
		$odd=true;
		#var packageSortOrder = {};
		#$packageSortOrder = '<script type="text/javascript">';
        while ($row = mysql_fetch_assoc($result))
        {
			$taxFactor = 1+ ($row['tax']/100);
			$row['gross'] = sprintf("%.2f $currency", round($row['price'] * $taxFactor, 2));
			$row['price'] = str_replace('.', ',', $row['price'])." $currency";
			$row['subtotal'] = str_replace('.', ',',$row['subtotal'])." $currency";
				$packageRowsDisplay .= sprintf(
			$packageTemplate, ($odd?'odd':'even'), $row['product_ID'], str_replace(',', '.', sprintf('%.2f', $taxFactor)));			
	
			foreach($packageContentTemplate as $key=>$field)
			{
				if($field[1])
				{
					#error_log("$key => {$packageContentTemplate[$key]} {$row[$key]}");
					#exit(sprintf("template:%s\n,values:%s\n", implode(',',$packageContentTemplate[$key]), implode(',',$row[$key])));
					$packageRowsDisplay .=  sprintf( $packageContentTemplate[$key], $key, $row[$key]);
					#$packsDebug .= sprintf( $packageFieldsTemplate[$key], $row[$key]);
				}
			}		   
			$odd = !$odd;
			$packageRowsDisplay .= "\n\t\t</tr>";
        }
    }
	$packageRowsDisplay .= "
	</table>
	$packageContentScript
	";	
	#error_log(__FILE__.' packageContentScript:'.$packageContentScript);
	$packageContentDisplay .= $packageRowsDisplay;
	if($ajax)#print only if direct request
	{
		header("Content-type: text/html;charset:UTF-8");
		#error_log ($packageContentDisplay);
		echo ($packageContentDisplay);
	}

?>