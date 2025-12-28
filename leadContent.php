<?php
	
	require_once "inc/config.php";
	require_once "inc/lead.config.php";
	require_once "inc/db.php";
	
	if(!checkAuth())
		exit('ooops...');
	$ajax = (preg_match("/^leadContent/", basename($_SERVER["REQUEST_URI"])) ? 1 : 0);
	#edump('ajax:' + $ajax ? 'Y':'N');
	$missing = array();
	if(!($ajax || (isset($action) && $action ='orderManagement.php')))
	{
		#
	}
	else{
		$onload = 'onload="showOrderLoadBox()"';
		$orderLoadBox = <<<EOF

		<table id="orderLoadScreen"
		style="color:#401111;background-color:#fff;font-size:16px;font-weight:bold;margin:0 auto;padding:20px;">
			<tr>
				<td>{$loadContactLabel} {$leadContentNames['last_name']}</td>
				<td><input name="last_name" type="text" /></td>
			</tr>
			<tr>
				<td>{$loadPhoneLabel}</td>
				<td><input name="phone" type="text" /></td>				
			</tr>
			<tr>
				<td colspan="2" style="text-align:center"><button onclick="loadOrder()">$loadOrderLabel</button></td>
			</tr>
			<tr>					
				<td colspan="2" style="text-align:center">$selectVendor</td>				
			</tr>				
		</table>

EOF;
	}
	#error_log('leadContentNames:'.implode(',', $packageContentNames));	
	#display leaddata: Firmenname, Vorname, Nachname, Straße, Ort, PLZ, Tel, Fax, Email
	#edump(print_r($_GET, 1));
	
	#if(!((isset($_GET['phone']) && $_GET['phone']) || (isset($_GET['last_name']) && $_GET['last_name'])))
	#edump(!((isset($_GET['transaction_ID']) && $_GET['vendor_id']) || (isset($_GET['last_name']) && $_GET['last_name'])) ? 'Y':'N');
	if(!((isset($_GET['transaction_ID']) && $_GET['vendor_id']) || (isset($_GET['phone']) && $_GET['phone']) || (isset($_GET['last_name']) && $_GET['last_name'])))
	{
		$leadContentDisplay='';
	}
	else
	{		
		$leadContentDisplay = '<table class="catalog" >
		';
		#if(!preg_match("/^0/",$_GET['phone']))
		#$_GET['phone'] = '0' .  $_GET['phone'];
		
		$leadContentHeader = '<tr class="productHeader" >';
		$leadTemplate = '<tr class="packageRow %s"  id="%s">';    
		
		if($ajax)#FIND ORDER
		{
			foreach($leadContentNames as $key=>$field)
				$leadContentHeader .= (count($field)==3 ? "<th class='{$field[2]}' >$field[0]</th>" :"<th>$field[0]</th>");
			$leadContentHeader .= '
			</tr>';	
			$leadRowsDisplay = '';
			connect();
			$find = '';
			if($_GET['phone'])
			{
				$find = "phone = '{$_GET['phone']}'";
				if($_GET['last_name'])
					$find .= " AND last_name LIKE '%{$_GET['last_name']}%'";
			}
			elseif($_GET['last_name'])
			{
				$find = "last_name LIKE '%{$_GET['last_name']}%'";
			}
			elseif($_GET['transaction_ID'])
			{
				$find = "transaction_ID='{$_GET['transaction_ID']}'";
			}
			
			if($_GET['transaction_date'])
				$find .= " AND transaction_date LIKE '%{$_GET['transaction_date']}%'";
			#CONCAT('0',vlist.phone_number) AS phone,
			$sql = <<<EOF
			SELECT transaction_ID, trans.lead_ID, transaction_comment, transaction_date, total, gross, trans.address1, vlist.address2,
			vlist.address3, vlist.phone_number AS phone, trans.alt_phone, comments,
			trans.postal_code, trans.city, trans.province, trans.email, trans.first_name, trans.last_name, department, delivery_address 
			FROM order_transaction AS trans, vicidial_list AS vlist
			WHERE vlist.lead_id = trans.lead_ID AND
			vlist.status != 'DUP' AND 
			vendor_id in ('1','2') AND $find ORDER BY transaction_date DESC
EOF;
			#edump($sql);
			#edump(print_r($leadDataMap, 1));
			$res = mysql_query($sql);
			if (!$res)
				exit(sprintf("Datenbankfehler:<br/>$sql\n%s", mysql_error()));

			if (mysql_num_rows($res) > 0)
			{
				$odd = true;
				while ($row = mysql_fetch_assoc($res))
				{
					$leadRowsDisplay .= sprintf($leadTemplate, $odd ? "odd":"even", $row['lead_ID']);					
					foreach($leadContentNames as $key=>$field)
					{
						$leadContentTemplate = (count($field)==3 ? "<td class='{$field[2]}' id='$key'>%s</td>" :"<td  id='$key'>%s</td>");
						$leadRowsDisplay .=  sprintf( $leadContentTemplate, $row[$key]);
					}
					$leadRowsDisplay .= '
					</tr>';
					$odd = !$odd;
				}
			}
					
			header("Content-type: text/html;charset:UTF-8");
			#file_put_contents ('tmp/leadContentDisplay.html',$leadContentDisplay);
			$leadContentDisplay .= "
				$leadContentHeader
				$leadRowsDisplay
			</table>
			";					
			echo ($leadContentDisplay);
			#edump($leadContentDisplay);
		}
		else
		{#DIRECT LOAD FROM DIALER	
			$leadRowsDisplay = sprintf($leadTemplate, "odd", $_GET['lead_id']);
			
			foreach($leadContentNames as $key=>$field)
			{
				$leadContentHeader .= (count($field)==3 ? "<th class='{$field[2]}' >$field[0]</th>" :"<th>$field[0]</th>");
				#$leadContentTemplate = (count($field)==3 ? "<td class='{$field[2]}' >%s</td>" :"<td >%s</td>");
				$leadContentTemplate = (count($field)==3 ? "<td class='{$field[2]}' id='$key'>%s</td>" :"<td  id='$key'>%s</td>");
				if($ajax)
				{
					$_GET[$key] = isset($row[$key]) ? $row[$key] : '';
					edump("$leadContentTemplate  $key:{$_GET[$key]}");
					$leadRowsDisplay .=  sprintf( $leadContentTemplate, $_GET[$key]);
				}			
				else
				{
					$leadRowsDisplay .=  sprintf( $leadContentTemplate, in_array($key, array_keys($leadDataMap)) ? mapKey($key) : $_GET[$key]);
					#edump("$leadContentTemplate  $key:{$_GET[$key]}");
				}
				
			}			
			$leadContentDisplay .= "
			$leadContentHeader
			</tr>
			$leadRowsDisplay
			</tr>
		</table>
		";		
		}
	}
	
	function mapKey($key)
	{
		global $leadDataMap;
		#error_log(sprintf("array_key_exists $key: %s", (array_key_exists($key, $leadDataMap)?'yes':'no')));
		if(array_key_exists($key, $leadDataMap))
		{
			$val = '';
			foreach($leadDataMap[$key] as $mKey)
			{
				$val .=  isset($_GET[$mKey]) ? $_GET[$mKey]. ' ' : '';
			}
			return $val;
		}
		return '';
	}
?>