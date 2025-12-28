<?php
    
    require "inc/config.php";
    require "inc/db.php";
    #echo __FILE__.":\n";
    #print_r($_GET);    #exit();
    if(!checkAuth(1))
       exit('');
    connect();
    error_log ("Locale:".setlocale(LC_ALL,'en_GB') ); 
    require_once "inc/vendor_vat.php";

    $keys = array_filter(array_keys($_GET),function($e)
    {
        return is_numeric($e);
    });
    array_unshift($packageContentTableNames, "product_ID");
    array_pop($packageContentTableNames);# remove "gross";
    $sql =  "INSERT INTO $order_table (".implode(',', $packageContentTableNames).') VALUES';
    $valRows = array();
    $total = 0;
    $gross = 0;
    foreach($keys as $product_ID)# walk over rows
    {
        $values = array();
        $_GET[$product_ID]['transaction_ID'] = $_GET['transaction_ID'];
        $_GET[$product_ID]['product_ID'] = $product_ID;
        $total += floatval($_GET[$product_ID]['subtotal']);
        if($add_vat)
        {
            #error_log(sprintf("gross:%.2f %s", floatval($_GET[$product_ID]['gross']), $_GET[$product_ID]['subtotal']));
            $gross += floatval($_GET[$product_ID]['gross']) ;
        }
        foreach($packageContentTableNames as $key)
        {
           # error_log("key:$key => {$_GET[$product_ID][$key]}");
            array_push($values, "'".$_GET[$product_ID][$key]."'");
        }
        array_push($valRows, sprintf( "(%s)", implode(',', $values)));        
    }

    $sql .=  implode(',', $valRows);
    
    $clearFirst = "DELETE FROM $order_table WHERE transaction_ID='{$_GET['transaction_ID']}'";
    error_log($clearFirst);
    $res = mysql_query($clearFirst);
    if(!$res)        
        exit(mysql_error());
    error_log('deleted old package content');
    error_log($sql);
    $res = mysql_query($sql);
    if(!res)
        exit(mysql_error());
    else
    {#update total in transactiontable
        $setGross = ($add_vat ? ",gross=$gross":'');
        
        $sql = "UPDATE   $transaction_table  SET total=$total{$setGross} WHERE transaction_ID='{$_GET['transaction_ID']}'";
        #$sql = "UPDATE   $transaction_table  SET total=$total WHERE transaction_ID='{$_GET['transaction_ID']}'";
        $res = mysql_query($sql);
        if(!res)
            exit(mysql_error());
        error_log($sql.'---------------------------->total:'.mysql_affected_rows());
        exit('OK');
    }
    

?>