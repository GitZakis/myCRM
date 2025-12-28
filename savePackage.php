<?php
    
    require "inc/config.php";
    require "inc/db.php";
    #echo __FILE__.":\n";
    if(!checkAuth(1))
       exit('');
    error_log ("Locale:".setlocale(LC_ALL,'en_GB') ); 
    $set = array();
    $vendor_id = $_GET['vendor_id'];
    foreach($packagesNames as $key=>$field)
    {   
        if(!$$key)# KEEP DEFAULTS
            $$key = '';
        if($field[1])#  FIELD IS EDITABLE   
        {
            switch($key)
            {
                case 'from_date':
                case 'to_date':
                    $$key = explode('.', $_GET[$key]);
                    $$key  = sprintf("%s-%s-%s", ${$key}[2], ${$key}[1], ${$key}[0]);
                    break;
               # case 'vendor_id':
                  #  $$key = preg_replace('/,/', '|', '$_GET[$key]);
                    
                default:
                    $$key = $_GET[$key];
            }
            array_push($set, sprintf("$key='%s'", $$key));
        }
    }

    $set = implode(',', $set);
    #error_log($_GET['vendor_id'] . ':' . $vendor_id);
    connect();
    $sql = '';
    
    switch($_GET['packageAction'])
    {
        case 'delete':            
            #echo sprintf(" deleting %s\n %s\n", $_GET['product_ID'],
            #    "DELETE FROM $transaction_table WHERE product_ID={$_GET['product_ID']}"
            #);
            $res = mysql_query("UPDATE $transaction_table SET active=0 WHERE transaction_ID='{$_GET['transaction_ID']}'");
            if($res)
                echo "OK";
            exit();
            break;
        case 'add':
        case 'copy':
            if(isset($_GET['sort_order'])){
                if($_GET['addWhere'] == 'after')
                {
                    $compare = '>=';
                    $inv = '';
                }
                else
                {
                    $compare = '<=';
                    $inv = 'DESC';
                }
                error_log(
                    "SELECT  AVG(sort_order)FROM (SELECT sort_order FROM $transaction_table WHERE sort_order{$compare}{$_GET['sort_order']} ORDER BY sort_order $inv LIMIT 2)AS temp"
                );
                $res = mysql_query(
                    "SELECT  AVG(sort_order)FROM (SELECT sort_order FROM $transaction_table WHERE sort_order{$compare}{$_GET['sort_order']} ORDER BY sort_order $inv LIMIT 2)AS temp");
                if(!$res)
                exit(mysql_error());
                $newSortOrder = mysql_result($res, 0);
            }
            else # add2empty table
                $newSortOrder = 1;
            error_log( sprintf("new sort_order: %f\n", $newSortOrder));
            $res = mysql_query(
                "SELECT  MAX(transaction_nr) FROM (SELECT transaction_nr FROM $transaction_table WHERE transaction_type='package')AS temp"
            );
            if(!$res)
                exit(mysql_error());
            $transaction_type = 'package';
            $transaction_nr = (mysql_num_rows($res)==0 ? 1 : (int)mysql_result($res, 0) + 1);
            $iFieldNames = implode(',', array_keys($packagesNames));
            $sql = "INSERT INTO $transaction_table ($iFieldNames)
            VALUES(0, $vendor_id,'$transaction_comment','$transaction_nr','$transaction_type', NOW(),0,'$from_date','$to_date','$newSortOrder')";
            error_log(__FILE__.__LINE__.$sql);
            $res = mysql_query($sql );
            if($res)
                echo "OK";
            #echo sprintf("new sort_order: %s\n", mysql_fetch_row($res));
            break;
        case 'edit':
            error_log("UPDATE $transaction_table SET $set WHERE transaction_ID='{$_GET['transaction_ID']}'");
            $res = mysql_query("UPDATE $transaction_table SET $set WHERE transaction_ID='{$_GET['transaction_ID']}'");
            if($res)
                echo "OK";
            else
                exit(mysql_error());
            break;
    }    
/*
    $packagesNames = array(
        'transaction_ID' => array("", 0),
        'vendor_id' => array("", 0),
        'transaction_comment' => array("Paket", 1, 'wrap'),
        'transaction_nr' => array("", 0),
        'transaction_type' => array("", 0),
        'transaction_date' => array("", 0),
        'subtotal' => array("Paketpreis", 0, 'right'),
        'from_date' => array("Gültig Ab", 1, 'right'),
        'to_date' => array("Gültig bis", 1, 'right'),
        'sort_order' => array("", 0)
    );
*/

?>