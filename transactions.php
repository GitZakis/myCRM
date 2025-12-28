<?php

	#for development only
	ini_set('display_errors', true);
	
	require_once "inc/config.php";
	require_once "inc/db.php";
	
	if(isset($_GET['vendor_id']) && $_GET['vendor_id'])
		$vendor_id = $_GET['vendor_id'];
	else
		require_once "inc/vendor_vat.php";
 	#echo basename($_SERVER["REQUEST_URI"]);
	$ajax = (preg_match("/^transactions/", basename($_SERVER["REQUEST_URI"])) ? 1 : 0);
	connect();
	require_once "inc/transaction.config.php";
#	AND vendor_id=$vendor_id
	$sql = "SELECT * FROM $transaction_table WHERE  lead_ID='{$_GET["lead_id"]}' AND vendor_id=$vendor_id 
AND deleted!=1 AND (transaction_type='order' OR  transaction_type='offer' ) ORDER BY transaction_date";
	#edump($sql);
    $result = mysql_query($sql);
    
    if (!$result)
        exit(sprintf("Datenbankfehler:<br/>%s", mysql_error()));
    
	#error_log(__FILE__.' mysql_num_rows:'. mysql_num_rows($result).':'.implode(',', $transactionsFieldsTemplate));
    if (mysql_num_rows($result) > 0)
    {
		$odd=true;
		#error_log(__FILE__.':'.__LINE__.':result ok');

		#$packsDebug = '<!--';
        while ($row = mysql_fetch_assoc($result))
        {
			#error_log(__FILE__.':'.__LINE__.':'.implode(',', array_values($row)));
			#$packsDebug .= implode(array_map(create_function('$key, $value', 'return $key.":".$value." # ";'), array_keys($row), array_values($row)));
            $transactionsRowsDisplay .= sprintf($transactionsTemplate
				,($odd?'odd':'even'),
				$row['transaction_ID']);#, $row['campaign_id']);
			
	    $row['total'] = str_replace('.', ',',$row['total'])." $currency";
	    $row['gross'] = str_replace('.', ',',$row['gross'])." $currency";
	    $row['transaction_type'] = ($row['transaction_type'] == 'order' ? $orderCaption : $offerCaption);
	    $row['transaction_date'] = formatDateTime($row['transaction_date']);
	    $row['user_ID'] = $userMap[$row['user_ID']];
	    if($row['edited_by'])
	    $row['edited_by'] = $userMap[$row['edited_by']];
	    
	    foreach($transactionsFieldsTemplate as $key=>$field)
	    {
			$templ = (($row['storno'] && $key=='gross') ?
				    preg_replace("/class='(\w+)'/", "class='$1 storno'", $transactionsFieldsTemplate[$key]) :
				    $transactionsFieldsTemplate[$key]);
			$transactionsRowsDisplay .=  sprintf( $templ, $row[$key]);
	    }		   
	    $odd = !$odd;
	    $transactionsRowsDisplay .= '</tr>
	    ';
        }
    }
	#error_log(__FILE__.':'.__LINE__.':'.$transactionsRowsDisplay);
	#error_log(__FILE__.':'.$packagesRowsDisplay);
	$leadHistoryDisplay = "                    
        <table class='catalog'>
			$transactionsRowsDisplay 
		</table>
	";
	
	if($ajax)#print only if direct request
	{
		header("Content-type: text/html;charset:UTF-8");
		echo ($leadHistoryDisplay);
	}

?>
