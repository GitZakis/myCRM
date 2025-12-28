<?php

	#for development only
	ini_set('display_errors', true);
    
	require_once "inc/config.php";
	require_once "inc/db.php";
	require_once "inc/catalog.config.php";
	connect();
	require_once "inc/vendor_vat.php";
	
	$ajax = (preg_match("/^catalog/", basename($_SERVER["SCRIPT_NAME"])) ? 1 : 0);
	$vendorScript = $ajax ? '' : sprintf(
	'<script type="text/javascript">
		var vendor_id = %s;
	</script>',$vendor_id);
    #error_log(__FILE__." vendor_id:$vendor_id".($ajax ?' ajax' : ' not ajax'));    
    $start_row = (isset($_GET['start_row']) && is_numeric($_GET['start_row']) ? $_GET['start_row'] : 0);
    $row_count = (isset($_GET['row_count']) && is_numeric($_GET['row_count']) ? $_GET['row_count'] : 50);

	#$search =  (isset($_GET['search']) && $_GET['search'] ? sprintf("AND (order_nr='%s' OR  description LIKE '%%%s%%') ",$_GET['search'],$_GET['search']) : '');
	$search =  (isset($_GET['search']) && $_GET['search'] ? sprintf("AND (order_nr LIKE '%s%%' OR  description LIKE '%%%s%%') ",$_GET['search'],$_GET['search']) : '');
	$validDate =  (isset($_GET['outdated']) && $_GET['outdated'] ? '' : " AND NOW( ) BETWEEN  from_date AND  to_date " );
	
	$sql = "SELECT  COUNT(*) FROM $catalog_table WHERE active=1 AND vendor_id=$vendor_id $search $validDate";
    #error_log(__FILE__." $sql".($add_vat===null?' null' : ' not null'));
    $totalRows = mysql_query($sql);
    
    if (!$totalRows)
        exit(sprintf("Datenbankfehler:<br/>%s<br/>%s !!!", mysql_error(), $sql));
		
	$totalRows = mysql_fetch_array( $totalRows ) ;
	#error_log("totalRows:$totalRows");
	$totalRows = $totalRows[0];
	#error_log("totalRows:$totalRows");
	/*$sql = "SELECT  * FROM $catalog_table WHERE active=1 AND vendor_id=$vendor_id $search $validDate
		ORDER BY sort_order LIMIT $row_count OFFSET $start_row";*/
	$sql = "SELECT  * FROM $catalog_table WHERE vendor_id=$vendor_id $search $validDate
		ORDER BY sort_order LIMIT $row_count OFFSET $start_row";
    #error_log(__FILE__.__LINE__."$sql");
    $result = mysql_query($sql);
    #error_log(mysql_num_rows($result));
    if (!$result)
        exit(sprintf("Datenbankfehler:<br/>%s<br/>%s", mysql_error(), $sql));	
	$paginationDisplay = sprintf(
		$paginationUpdate, $start_row+1, ($row_count+$start_row > $totalRows ? $totalRows : $row_count+$start_row),
		$totalRows, $row_count
	);
	
	#error_log("ajax:$ajax - pagination:$paginationDisplay numRows:".mysql_num_rows($result) );
	#error_log("rowTemplate:".implode(',', $fieldsTemplate) );
    if (mysql_num_rows($result) > 0)
    {
		$odd=true;
		#error_log('result ok '.mysql_num_rows($result).' add_vat:'.$add_vat);
		$sortOrder = '<script type="text/javascript">
		var sortOrder = {};
		';
        while ($row = mysql_fetch_assoc($result))
        {
			$active = ($row['active'] ? '' : 'disabled');
            $rowsDisplay .= sprintf($rowsTemplate, ($odd?"odd$active":"even$active"),	$row['product_ID']);
			#$row['min_price'] = str_replace('.', ',',$row['min_price'])." $currency";
			if($add_vat)
				$row['gross'] = sprintf("%.2f $currency", round($row['price'] * (1+ ($row['tax']/100)), 2));
			$row['price'] = sprintf("%.3f $currency", $row['price']);
			$row['tax'] =  sprintf( '%.2f%%', $row['tax']);
			$row['from_date'] = formatDate($row['from_date']);
			$row['to_date'] = formatDate($row['to_date']);
			
			$sortOrder .= "sortOrder['{$row['product_ID']}'] = {$row['sort_order']};$eol";
			
			foreach($fieldNames as $key=>$field)
			{
				if($field[1])#DISPLAY FIELD
				{
					$rowsDisplay .=  sprintf( $fieldsTemplate[$key], $row[$key]);
				}
			}		   
			$odd = !$odd;
			$rowsDisplay .= '</tr>
			';
			#error_log ("gross:{$row['gross']} vat:{$row['tax']} " . sprintf("%.2f $currency", round($row['price'] * (1+ ($row['tax']/100)), 2)));
			#error_log (sprintf('price:%.2f gross: %.2f  vat: %.2f', $row['price'], $row['price'] * (1+ ($row['tax']/10)), 1+ ($row['tax']/10)));
        }
		
		$sortOrder .= '</script>
		';
    }

	
	$catalogDisplay .= "$catalogHeadRow
	$rowsDisplay 
	</table>
	$paginationDisplay
	$sortOrder
	";
	#error_log(((preg_match("/^catalog/", basename($_SERVER["REQUEST_URI"])))?'OK':basename($_SERVER["REQUEST_URI"])));
	if($ajax)#print catalogContentTable only if direct request
	{
		header("Content-type: text/html;charset:UTF-8");
		echo ($catalogDisplay);
	}

?>
