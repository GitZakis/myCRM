<?php
	
	require_once "inc/config.php";
	require_once "inc/db.php";
	#if(!checkAuth(1))
	require_once "inc/login.php";
	require_once "inc/monitor.config.php";
	#if(!checkAuth(1))
		#exit(sprintf('<div style="text-align:center;width:100%;">%s</div>
					#<script type="text/javascript>setTimeout(function(){location.replace("monitor.php");},3000);</script>', $authError));	
	#edump( $_GET);
	#error_log('packageContentNames:'.implode(',', $packageContentNames));
	$start_date = (isset($_GET['start_date']) && $_GET['start_date'] ? urldecode($_GET['start_date']) : today());
	#$start_date = (isset($_GET['start_date']) && $_GET['start_date'] ? $_GET['start_date'] : dateSub(today(),259200));
	$end_date = (isset($_GET['end_date']) && $_GET['end_date'] ? urldecode($_GET['end_date']) : today());
	/*$monitorCaptionDisplay = sprintf(
		'<caption class="caption" style="white-space:nowrap">%s <span style="float:right">%s</span></caption>',
		$monitorCaption,*/
	require_once 'inc/reportSet.php';
	#error_log("dumpBuf:$dumpBuf");
	$ajax = (preg_match("/^liveMonitor/", basename($_SERVER["REQUEST_URI"])) ? 1 : 0);
	$monitorDateTime = str_replace('00:00:00','',formatDateTime($start_date, 0).' - '.formatDateTime($end_date, 0) );
	$monitorCaptionDisplay = sprintf(
		'<span class="datetime">%s</span>',  $monitorDateTime
	);
	#<div  class="content">$monitorCaptionDisplay
	$monitorDisplay = <<<EOF
		
	<table class="catalog" id="summary" data="$monitorDateTime">
	<tr class="baseHeader">
EOF;

	#edump('user:'.print_r($_SESSION['user'],1));
	
	foreach($monitorDisplayNames as $key=>$field)
	{
		if(is_numeric($key))
		{
			$monitorDisplay .=  "<th class='{$field[2]}' title='{$field[0]}'>$key</th>" ;
			$monitorTemplate[$key] = "<td class='{$field[2]}' >%s</td>";
		}
		elseif($field[1]==1 || $field[1]==8 && in_array($_SESSION['user'],$accounting))#display field
		{
			#$packagesHeader .= "<th>$field[0]</th>";
			$monitorDisplay .=  (count($field)==3 ? "<th class='{$field[2]}' >$field[0]</th>" :"<th>$field[0]</th>");
			$monitorTemplate[$key] = (count($field)==3 ? "<td class='{$field[2]}' >%s</td>" :'<td>%s</td>');

			#$packagesFieldScript .= "monitorNames.push('$key');\n";
		}
	}
	$monitorDisplay .= '</tr>
	';
	#connect();
	#edump(implode(',',array_keys($monitorTemplate)));
	
	$sql = "SELECT user, full_name FROM vicidial_users WHERE active=1 ORDER BY full_name";
	$result = mysql_query($sql);
    
	if (!$result)
		exit(sprintf("Datenbankfehler:<br/>$sql\n%s", mysql_error()));
	$users = array();
	while ($row = mysql_fetch_assoc($result))
	{
		$users[$row['user']] = $row['full_name'];
	}
	
	$users2show = ($user_level>7 ? '': "AND ot.user_ID='$user'");
	
	$totalProducts = array();	
	$sumSQL = array();
	$sumFields = array();
	foreach($productInfo as $order_nr=>$pI)
	{
		$sumFields[] = sprintf('sc.`%s`', $order_nr);
		$sumSQL[] = sprintf('SUM(CASE WHEN product_ID="%s" THEN amount ELSE 0 END) AS `%s`', $pI->product_ID, $order_nr);
		$totalProducts[$order_nr] = 0;
	}
	$sumSQLCode = implode(',', $sumSQL);
	$sumFieldsSQL = implode(',', $sumFields);
	#$exclude = 'AND op.product_ID != 22387 ';#don't count addon
	
	$sql = <<<EOS
SELECT user_ID, SUM(gross) AS total FROM `order_transaction`
WHERE  transaction_type =  'order' AND  storno =0 AND  deleted=0
AND  transaction_date BETWEEN '$query_date_BEGIN' AND '$query_date_END'
GROUP BY user_ID
order by user_ID
EOS;
	$result = mysql_query($sql);
	#edump($sql);#exit();
	if (!$result)
		exit(sprintf("Datenbankfehler:<br/>$sql\n%s", mysql_error()));
	$userTotal = array();
	while ($row = mysql_fetch_object($result))
	{
		$userTotal[$row->user_ID] = $row->total;
	}		

	$exclude = '';
	$sql = <<<EOS
SELECT  ot.user_ID, sc.sales, $sumFieldsSQL FROM order_transaction ot 
LEFT JOIN (
SELECT ot.user_ID, COUNT( DISTINCT ot.transaction_ID ) AS sales,
	$sumSQLCode
	FROM `order_positions` AS op,
( SELECT user_ID,  `transaction_ID`  FROM order_transaction 
WHERE transaction_type =  'order' AND storno =0 AND deleted=0
$group_SQL $user_group_SQL
AND transaction_date BETWEEN '$query_date_BEGIN' AND '$query_date_END'
GROUP BY  `transaction_ID` ) AS ot 
WHERE op.`transaction_ID`= ot.`transaction_ID` $exclude
GROUP BY ot.user_ID) AS sc 
ON sc.user_ID=ot.user_ID  
WHERE  ot.transaction_type =  'order'
$group_SQL $user_group_SQL
$users2show
AND ot.storno =0 AND ot.deleted =0 AND ot.transaction_date
BETWEEN '$query_date_BEGIN' AND '$query_date_END'
GROUP BY `user_ID` 
ORDER BY user_ID
EOS;

	$result = mysql_query($sql);
	#edump($sql);#exit();
	if (!$result)
		exit(sprintf("Datenbankfehler:<br/>$sql\n%s", mysql_error()));
	$totalSales = 0;
	$totalProbe = 0;
	$totalPasta = 0;
	$totalSpisets = 0;
	$totalTurnover = 0;
	$monitorRows = array();
	if (mysql_num_rows($result) > 0)
	{
		$odd=true;
		#array_walk($totalProducts, 'resetNum');
		#$monitorRowsDisplay = "<caption data='$monitorDateTime'/>";
		$monitorRowsDisplay = "";
		
		while ($row = mysql_fetch_assoc($result))
		{
			$monitorRowsDisplay = "";
			$row['turnover'] = $userTotal[$row['user_ID']];
			$totalSales += (int)$row['sales'];
			$totalTurnover += (float)$row['turnover'];
			#$totalProbe += (float)$row['probe'];
			#$totalPasta += (float)$row['pasta'];
			#$totalSpisets += (float)$row['spiset'];
			foreach(array_keys($totalProducts) as $order_nr)
			{
				$totalProducts[$order_nr] += (int)$row[$order_nr];
			}
			#error_log($row['user_ID'] .'=>'. $users[$row['user_ID']]);
			$row['turnover'] = str_replace('.', ',',$row['turnover'])." $currency";
			$monitorRowsDisplay .= sprintf('
			<tr class="packageRow %s" id="%s">
				<td>%s</td>', ($odd ? "odd":"even"), $row['user_ID'], $users[$row['user_ID']]);
	
			foreach($monitorTemplate as $key=>$field)
			{
				if($key == 'full_name')
					continue;
				#if($field[1])
				#{
				$monitorRowsDisplay .=  sprintf( $monitorTemplate[$key], $row[$key]);
				#}
			}		   
			$odd = !$odd;
			$monitorRowsDisplay .= "\n\t\t\t</tr>";
			$monitorRows[$users[$row['user_ID']]] = $monitorRowsDisplay;
		}
		ksort($monitorRows);
	}
	$sortedRows = array();
	foreach($monitorRows as $k=>$row)
	{
	    $class = ($odd ? 'odd' : 'even');
	    $row = preg_replace("/packageRow [a-z]*/", "packageRow $class", $row);
	    #edump($row);
	    $sortedRows[] = $row;
	    $odd = !$odd;
	}
	$monitorRowsDisplay = implode("\n", $sortedRows);
	#edump('is accounting:' . (in_array( $_SESSION['user'],$accounting) ? 'Y':'N'));
       # edump("$sumLabel, $totalSales, $totalProducts, $totalTurnover");
       
       $sumRow = sprintf(<<<EOF
			<tr class="baseHeader">
				<th>%s</th><th class="right">%s</th>       
EOF
	,count($monitorRows), $totalSales
);
	
	foreach($totalProducts as $order_nr=>$sum)
	{
		$sumRow .= sprintf('<th class="right" title="%s">%s</th>', $monitorDisplayNames[$order_nr][0], $totalProducts[$order_nr]);
		
EOF;
	}
       
	if(in_array( $_SESSION['user'],$accounting))
	{
		$sumRow .=  sprintf('<th class="right">%.2f %s</th>',$totalTurnover, $currency);
	}
	$monitorRowsDisplay .= str_replace('.', ',', $sumRow);
	
	$monitorDisplay .= $monitorRowsDisplay
	.= <<<EOF
			</tr>
		</table>
	<div id="dumpBuf" class="hide">
		$dumpBuf 
	</div>
EOF;

	if($ajax)#print only if ajax request
	{
		header("Content-type: text/html;charset:UTF-8");
		#error_log ("dumpBuf:$dumpBuf");
		echo ($monitorDisplay);
	}

?>
