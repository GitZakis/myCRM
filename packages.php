<?php

	#for development only
	ini_set('display_errors', true);
	
	require_once "inc/config.php";
	require_once "inc/packages.config.php";
	require_once "inc/db.php";
	
	$ajax = (preg_match("/^packages/", basename($_SERVER["SCRIPT_NAME"])) ? 1 : 0);
	connect();
    require_once "inc/vendor_vat.php";
 	#error_log(__FILE__.':'. __line__.' vendor_id:'.$_GET['vendor_id'] . ':' . $vendor_id. 'add_vat:' .($add_vat ? 'true':'false'));
	$validDate =  (isset($_GET['outdated']) && $_GET['outdated'] ? '' : " AND NOW( ) BETWEEN  from_date AND  to_date " );
	$sql = "SELECT * FROM $transaction_table WHERE active=1 AND transaction_type='package' AND vendor_id=$vendor_id $validDate
		ORDER BY sort_order";
	#error_log(__FILE__.':'.__LINE__.' '.$sql);
    $result = mysql_query($sql);
    
    if (!$result)
        exit(sprintf("Datenbankfehler:<br/>%s<br/>%s", mysql_error(), $sql));
    
    if (mysql_num_rows($result) > 0)
    {
		$odd=true;
		#error_log(__FILE__.':result ok rows:'.mysql_num_rows($result));
		#var packageSortOrder = {};
		$packagesSortOrder = '<script type="text/javascript">
		    var packagesSortOrder={};
		';
		#$packsDebug = '<!--';
        while ($row = mysql_fetch_assoc($result))
        {
			#$packsDebug .= implode(array_map(create_function('$key, $value', 'return $key.":".$value." # ";'), array_keys($row), array_values($row)));
            $packagesRowsDisplay .= sprintf($packagesTemplate
				,($odd?'odd':'even'),
				#($fieldNames['vendor_id'][1] ?
				#$campaignsLabel.($row['vendor_id']? join(',', explode('|', $row['campaign_IDs'])):$all):''),
				$row['transaction_ID']);				
			if($add_vat)
			{
				$row['gross'] = sprintf("%.2f $currency", $row['gross']);
				#$row['gross'] = sprintf("%.2f $currency", round($row['price'] * (1+ ($row['tax']/100)), 2));
				#error_log(sprintf("gross:%s", $row['gross']));
			}
			$row['total'] = str_replace('.', ',',$row['total'])." $currency";
			$row['from_date'] = formatDate($row['from_date']);
			$row['to_date'] = formatDate($row['to_date']);
			
			$packagesSortOrder .= "packagesSortOrder['{$row['transaction_ID']}'] = {$row['sort_order']};$eol";
			
			foreach($packagesFieldsTemplate as $key=>$field)
			{
				if($field[1])
				{
					$packagesRowsDisplay .=  sprintf( $packagesFieldsTemplate[$key], $row[$key]);
					#$packsDebug .= sprintf( $packagesFieldsTemplate[$key], $row[$key]);
				}
			}		   
			$odd = !$odd;
			$packagesRowsDisplay .= '</tr>
			';
			#$packsDebug .= $eol;
        }
		#$packsDebug .='-->';
		$packagesSortOrder .= "</script>$eol";
    }
	#$packageSortOrder
	#error_log(__FILE__.':'.$packagesRowsDisplay);
	$packagesDisplay .= $packagesRowsDisplay . "
	</table>
	$packagesSortOrder
	";
	#if(basename($_SERVER["REQUEST_URI"]) == 'packages.php')#print packagesContentTable only if direct request
	if($ajax)#print only if direct request
	{
		header("Content-type: text/html;charset:UTF-8");
		echo ($packagesDisplay);
	}

?>
