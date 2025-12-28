<?php
        
    require "inc/config.php";
    #edump(implode(',', $_GET));
    require "inc/catalog.config.php";
    
    require "inc/db.php";
    
    connect();
    if(!checkAuth())
       exit('!checkAuth');
    require "inc/transaction.config.php";
    setlocale(LC_ALL,'de_DE@euro', 'de_DE', 'de', 'ge');
    
    $sql = "SELECT user_group FROM vicidial_users WHERE user='{$_GET["user_ID"]}' ";
    $res = mysql_query($sql);
    if(!$res)
    {
	edump("$sql ".mysql_error());
	#exit(mysql_error());
	$user_group = 'UNKNOWN';
    }
    else
    {
	$row = mysql_fetch_row($res);
	$user_group = $row[0];
    }
    
    switch($_GET['action'])
    {	
        case 'add':
            $res = mysql_query(
                "SELECT  MAX(transaction_nr) FROM (SELECT transaction_nr FROM $transaction_table WHERE transaction_type='{$_GET["transaction_type"]}')AS temp"
            );
            if(!$res)
	    {
		edump(mysql_error());
                exit(mysql_error());
	    }
            $transaction_nr = (mysql_num_rows($res)==0 ? 1 : (int)mysql_result($res, 0) + 1);
            $sql =  "INSERT INTO $transaction_table (".implode(',', $transactionTableNames).") VALUES (
                '{$_GET["vendor_id"]}',
                '{$_GET["transaction_comment"]}',
                $transaction_nr,
                '{$_GET["transaction_type"]}',
                NOW(),
                NULL,
                NULL,
                '{$_GET["lead_ID"]}',
                '{$_GET["user_ID"]}',
                '{$_GET["total"]}',
                '{$_GET["gross"]}',
                '{$_GET["address1"]}',
                '{$_GET["address2"]}',
                '{$_GET["postal_code"]}',
                '{$_GET["city"]}',
                '{$_GET["province"]}',
                '{$_GET["phone"]}',
                '{$_GET["alt_phone"]}',
                '{$_GET["fax"]}',
                '{$_GET["email"]}',                
		'{$_GET["first_name"]}',
		'{$_GET["last_name"]}',
                '{$_GET["department"]}',
                '{$_GET["delivery_address"]}',
                '{$_GET["phone_code"]}',
                '{$_GET["campaign"]}',
                '{$user_group}',
		''
		)" ;

            $sql = preg_replace("/\n|\r\|\t/", ' ', $sql);
            #edump($sql);
            $res = mysql_query($sql);
            if($res)
            {
                $transaction_ID = mysql_insert_id();
                $rows = array();
                foreach($_GET as $key=>$val)
                {
                    if(is_array($val))
                    {
                        $rows[] = "({$val['product_ID']}, $transaction_ID, {$val['amount']}, {$val['price']}, {$val['subtotal']})";
                    }
                }
                $sql = 'INSERT INTO '.$order_table.' (product_ID, transaction_ID, amount, price, subtotal) VALUES '.implode(',', $rows);
                edump("$sql");
                $res = mysql_query($sql);
                if($res)
				{
					if($_GET["transaction_type"] == 'offer')
					{
						$_GET["transaction_ID"] = $transaction_ID;
						#edump( "transaction_ID:$transaction_ID");
						#edump( http_build_query($_GET));
						header("Location: http://{$_SERVER['HTTP_HOST']}/cgi-bin/newoffer.cgi?".http_build_query($_GET));
						exit;
					}
					else
                    echo "OK";
				}
                else
                    edump('transaction_ID:'.$transaction_ID .':'. mysql_error());
            }
            else
                edump('add transaction failed:'. mysql_error());
            
            break;
    }    

?>