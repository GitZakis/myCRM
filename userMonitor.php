<?php

    #for development only
    ini_set('display_errors', true);
    
    require_once "inc/config.php";
    require_once "inc/db.php";
    require_once('inc/login.php');
    #edump(print_r($_POST,1));
    #edump(print_r($_GET,1));
    $transactionListNames = array(
        'first_name' => array("ΟΝΟΜΑ", 1),
        'last_name' => array("ΕΠΩΝΥΜΟ", 1, 'auto_fit' ),
        'phone_number' => array("ΤΗΛ.", 1, ),
        'address1' => array("ΔΙΕΥΘΥΝΣΗ", 0 ),
        'address2' => array("ΑΡΙΘΜΟΣ", 0, 'right'),
        'postal_code' => array("ΤΚ", 0, 'right'),
        'city' => array("ΠΟΛΗ", 0),
        'province' => array("NOMOS", 0),
        #'products' => array("", 1),
        'comments' => array("ΣΧΟΛΙΑ", 1, 'wrap'),
        'gross' => array("ακαθάριστο", 1, 'right'),
    );

    $userDisplay = '';
       
    
    $sql = <<<EOF
SELECT  ot.user_ID, SUM( ot.gross ) AS turnover, COUNT( ot.user_ID ) AS sales, sc.product_ID, sc.salecount FROM order_transaction ot LEFT JOIN 
(SELECT ot.user_ID, SUM(amount) AS salecount, product_ID FROM `order_positions` AS op  
,( SELECT user_ID,  `transaction_ID`  FROM order_transaction WHERE transaction_type =  'order' AND storno =0 AND deleted =0
AND transaction_date BETWEEN  '{$_POST['sql_start']}' AND  '{$_POST['sql_end']}' GROUP BY  `transaction_ID`  ) AS ot
WHERE op.`transaction_ID`=ot.`transaction_ID` GROUP BY product_ID, ot.user_ID ) AS sc
ON sc.user_ID=ot.user_ID  WHERE  ot.transaction_type =  'order' AND ot.storno =0 AND ot.deleted =0
AND (ot.transaction_date BETWEEN  '{$_POST['sql_start']}' AND  '{$_POST['sql_end']}')
AND ot.user_ID = '{$_POST['user_id']}'
GROUP BY sc.product_ID
EOF;
    #edump ("$sql");
    #echo("<pre>$sql</pre>");
    $res = mysql_query($sql);
    if(!$res)
    {
        edump ("$sql \n".mysql_error());
        exit("oops");
    }
    $turnover = $sales = 0;
    $products = array();
    while ($row = mysql_fetch_object($res))
    {
        if(!$sales)
        {
            $sales = $row->sales;
            $turnover = $row->turnover;
        }
        $products[$row->product_ID] = array(salecount=>$row->salecount, id=>$row->product_ID);
    }
    #edump($products);
    $userDisplay = <<<EOF
    
	<table class="catalog" id="user" data="{$_POST['full_name']}">
	<tr class="baseHeader">
EOF;
    
    $userHeader = $userSummary = '';
    $att = $monitorDisplayNames['full_name'];

    $userHeader .= (count($att)==3 ? "<th class='{$att[2]}' >$att[0]</th>" :"<th>$att[0]</th>");
    $userRow .= sprintf('
        <tr class="packageRow even" >
            <td>%s</td>', $_POST['full_name']);
    
    $productIDs = array();
    foreach($products as $pro)
    {
        $productIDs[] = $pro['id'];
    }
    $upidslist = implode(',', $productIDs);
        
    $sql = <<<EOF
    SELECT product_ID, order_nr, description, COG, price, tax FROM order_products WHERE product_ID IN($upidslist)
EOF;

    $transactionProducts = myQeo($sql, 'product_ID', 1);
    
    #edump($productIDs);
    #edump($transactionProducts);
    #edump($products);
    
    foreach($productIDs as $id)
    {
        $userHeader .=   "<th >{$transactionProducts[$id]['COG']}</th>" ;
        $userRow .= sprintf('<td class="center">%s</td>', $products[$id]['salecount']);
    }
    
    $att = $monitorDisplayNames['turnover'];
    if($att[1]==1 || $att[1]==8 && in_array($_SESSION['user'],$accounting))
    {
        $userHeader .=   "<th >$att[0]</th>" ;
        $userRow .= sprintf('<td class="right">%s</td>', str_replace('.', ',',$turnover)." $currency");        
    }
    
    $userDisplay .= "
    $userHeader
        </tr>
    $userRow
        </tr>
    ";
    
    $userDisplay .='</table>';

        
    $sql = <<<EOF
    SELECT transaction_ID, ot.lead_ID, gross, storno, vl.phone_number, vl.first_name, vl.last_name, vl.address1, vl.address2, vl.city, vl.province, vl.postal_code, vl.comments
    FROM order_transaction AS ot, vicidial_list AS vl
    WHERE transaction_type='order' AND ot.user_ID='{$_POST['user_id']}'
    AND ot.lead_ID = vl.lead_id
    AND transaction_date BETWEEN  '{$_POST['sql_start']}' AND '{$_POST['sql_end']}'
    
EOF;

    /*$sql = <<<EOF
    SELECT ot.transaction_ID, ot.lead_ID, gross, vl.phone_number, vl.first_name, vl.last_name,  vl.comments
    FROM order_transaction AS ot, vicidial_list AS vl,
    (SELECT transaction_ID, GROUP_CONCAT(product_ID ORDER BY position_ID) AS product_IDs,
    GROUP_CONCAT(amount ORDER BY position_ID) As amounts FROM order_positions ) AS op
    WHERE transaction_type='order' AND ot.user_ID='{$_POST['user_id']}'
    AND ot.lead_ID = vl.lead_id
    AND ot.transaction_ID = op.transaction_ID
    AND transaction_date BETWEEN  '{$_POST['sql_start']}' AND '{$_POST['sql_end']}'
    
EOF;*/
    ###############################
    # GET AGENTS ORDERS AND LEADS
    ###############################
    $transactions = myQeo($sql,'transaction_ID',1);
    #edump($sql);
    #AND product_ID != 22387
    #edump($transactions);
    $trIDs = sprintf('(%s)', implode(',', array_keys($transactions)));
    #GROUP_CONCAT(amount ORDER BY position_ID)
    $sql = <<<EOF
    SELECT transaction_ID, GROUP_CONCAT(product_ID ORDER BY position_ID) AS prodIDs,
    GROUP_CONCAT(amount ORDER BY position_ID) AS amounts FROM order_positions WHERE transaction_ID IN  $trIDs
    GROUP BY `transaction_ID`
EOF;

    $orderProducts = myQeo($sql,'transaction_ID',1);
    
    #edump($sql);
    #edump($orderProducts);
    #edump($transactionListNames);
    $transactionList = <<<EOF
    
    <table class="catalog" id="transaction_list"  >
	<tr class="baseHeader">
EOF;

    $transactionListTemplate = array();
    foreach($transactionListNames as $key=>$val)
    {
        #if($val[1]==1 || $val[1]==8 && in_array($_SESSION['user'],$accounting))#display field
        if($val[1])#display field
        {        
            if($key=='comments')
            {
                foreach($productIDs as $id)
                {
                    $transactionList .=   "<th >{$transactionProducts[$id]['COG']}</th>" ;
                    $transactionListTemplate[$id] .= '<td class="center">%s</td>';
                }                
            }
            $transactionList .= (count($val)==3 ? "<th class='{$val[2]}' >$val[0]</th>" :"<th>$val[0]</th>");
            $transactionListTemplate[$key] = (count($val)==3 ? "<td class='{$val[2]}' data-field='$key'>%s</td>" :"<td data-field='$key'>%s</td>");
        }
    }
    $transactionList .= '</tr>';
    #
    #edump($transactionListTemplate);
        
    foreach($transactions as $transaction_ID=>$tract)
    {
        #$orderPositions = myQeo("SELECT SUM(amount) AS amount, product_ID, transaction_ID FROM order_positions WHERE transaction_ID=$transaction_ID", 'product_ID');
        #$orderPositions = myQeo("SELECT amount, product_ID, transaction_ID FROM order_positions WHERE transaction_ID=$transaction_ID", 'product_ID');
        $orderPositions = myQeo("SELECT sum(amount) as amount, product_ID, transaction_ID FROM order_positions WHERE transaction_ID=$transaction_ID
                                GROUP BY product_ID", 'product_ID');
        #$orderPositions = myQeo("SELECT GROUP_CONCAT(amount ORDER BY transaction_ID) AS amount, product_ID, transaction_ID FROM order_positions WHERE transaction_ID=$transaction_ID", 'product_ID');
        #if(33413==$tract['transaction_ID'])
        #edump("SELECT amount, product_ID, transaction_ID FROM order_positions WHERE transaction_ID=$transaction_ID");
        #edump($orderPositions);
        #edump($transactionListTemplate);
        $transactionList .= sprintf('
	    <tr class="packageRow %s" id="%s" data-lead_id="%s">', ($odd ? "odd":"even"), $tract['transaction_ID'], $tract['lead_ID']);
        foreach($transactionListTemplate as $key=>$tpl)
        {
            #edump($key .':' .(is_numeric($key) ? 'Y '.$orderPositions[$key]['amount']:'N'));
            if(is_numeric($key))
                $transactionList .= sprintf($tpl,$orderPositions[$key]['amount']);
            else
            {
                if(isset($tract['storno']) && $tract['storno'] && $key == 'gross')
                    $tpl = preg_replace("/class='/", "class='storno ", $tpl);            
                $transactionList .= sprintf($tpl, ($key == 'gross'  ? str_replace('.', ',',$tract[$key])." $currency":$tract[$key]));
            }
        }
        $odd = !$odd;
		$monitorRowsDisplay .= "\n\t\t\t</tr>";
    }
    $userDisplay .= $transactionList;
    
    #edump($userDisplay);
    echo($userDisplay);
    
    function myQeo($sql, $key, $exitOnError = 1)
    {
        $res = mysql_query($sql);
        if(!$res)
        {
            edump ("$sql \n".mysql_error(),1);
            if($exitOnError)
                exit(sprintf("<pre>oops:$sql\n%s ",mysql_error()));
            return false;
        }
        $obj = array();
        while($r = mysql_fetch_assoc($res))
        {
            $obj[$r[$key]] = $r;
        }
        return $obj;
    }
?>













