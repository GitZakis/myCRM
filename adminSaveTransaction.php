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
    
    switch($_GET['action'])
    {	
        case 'edit':
            $res = mysql_query(
                "SELECT  transaction_ID,lead_ID FROM  $transaction_table WHERE transaction_ID={$_GET["transaction_ID"]}"
            );
            if(!$res)
	    {
		edump(mysql_error());
                exit(mysql_error());
	    }
	    if(!mysql_num_rows($res))
	    {
		exit("transaction_ID {$_GET["transaction_ID"]} not found!");
	    }
	    $transaction = mysql_fetch_assoc($res);
	    
            $sql =  <<<EOL
	    UPDATE $transaction_table  SET  transaction_comment='{$_GET["transaction_comment"]}',
                transaction_type='{$_GET["transaction_type"]}',
                total='{$_GET["total"]}',
                gross='{$_GET["gross"]}',
	        address1='{$_GET["address1"]}',
                address2='{$_GET["address2"]}',
                postal_code='{$_GET["postal_code"]}',
                city='{$_GET["city"]}',
                province='{$_GET["province"]}',
                phone='{$_GET["phone"]}',
                alt_phone='{$_GET["alt_phone"]}',
                fax='{$_GET["fax"]}',
		email='{$_GET["email"]}',                
		first_name='{$_GET["first_name"]}',
		last_name='{$_GET["last_name"]}',
                department='{$_GET["department"]}',
                delivery_address='{$_GET["delivery_address"]}',
		edited_by='{$_GET["user_ID"]}'
		WHERE transaction_ID={$_GET["transaction_ID"]}
EOL;

            $sql = preg_replace("/\n|\r\|\t/", ' ', $sql);
            edump($sql);
            $res = mysql_query($sql);
            if($res)
            {
		$sql = "UPDATE $order_table SET transaction_ID=-{$_GET['transaction_ID']} WHERE transaction_ID={$_GET['transaction_ID']}";
		$res = mysql_query($sql);
		if(!$res)
		{
		    edump('transaction_ID:'.$transaction_ID .':'. mysql_error());
		    exit(mysql_error());
		}
                $rows = array();
                foreach($_GET as $key=>$val)
                {
                    if(is_array($val))
                    {
                        $rows[] = "({$val['product_ID']}, {$_GET["transaction_ID"]}, {$val['amount']}, {$val['price']}, {$val['subtotal']})";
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
		    {
			$sql = "DELETE FROM $order_table WHERE transaction_ID=-{$_GET['transaction_ID']}";
			$res = mysql_query($sql);
			
		    }
		    ### SYNC LEAD
		    # phone_number='{$_GET["phone"]}',
		    if(isset($transaction['lead_ID']))
		    {
			$sql = "UPDATE vicidial_list SET 
			    first_name='{$_GET["first_name"]}',
			    last_name='{$_GET["last_name"]}',
			    address1='{$_GET["address1"]}',
			    address2='{$_GET["address2"]}',
			    address3='{$_GET["address3"]}',
			    postal_code='{$_GET["postal_code"]}',
			    city='{$_GET["city"]}',
			    province='{$_GET["province"]}',
			    alt_phone='{$_GET["alt_phone"]}',
			    comments='{$_GET["comments"]}'
			    WHERE lead_id={$transaction['lead_ID']}";
			$res = mysql_query($sql);
			if(!$res)
			edump("sync lead  $sql:".$transaction['lead_ID'] .' failed:'. mysql_error());
		    }
		    echo "OK";
		}
                else
                    edump('transaction_ID:'.$transaction_ID .':'. mysql_error());
            }
            else
                edump("edit transaction failed:$sql ". mysql_error());
            
            break;
    }    

?>