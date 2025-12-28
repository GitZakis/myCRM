<?php
    
    require "inc/config.php";
    require "inc/catalog.config.php";
    require "inc/db.php";
    #echo __FILE__.":\n";
    #print_r($_GET);
    if(!checkAuth(1))
       exit('');
    connect();
    #error_log(sprintf("keys:%s", implode(',', array_keys($_GET))));
    #error_log(sprintf("vendor_id:%s", $_GET['vendor_id']));
    $vendor_id = $_GET['vendor_id'];
    $set = array();
    #foreach($fieldNames as $key=>$field)
    $values = array();
    if($_GET['action']=='add')
    {
        $product_ID = 0;
        ###  WE NEED THE NEW SORTORDER FIRST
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
            edump(
                "SELECT  AVG(sort_order)FROM (SELECT sort_order FROM $catalog_table WHERE sort_order{$compare}{$_GET['sort_order']} ORDER BY sort_order $inv LIMIT 2)AS temp"
            );
            $res = mysql_query(
                "SELECT  AVG(sort_order)FROM (SELECT sort_order FROM $catalog_table WHERE sort_order{$compare}{$_GET['sort_order']} ORDER BY sort_order $inv LIMIT 2)AS temp");
            if(!$res)
                exit("sortOrder not found:".mysql_error());
            $sort_order = mysql_result($res, 0);
            #error_log( sprintf("new sort_order: %f\n", $sort_order));
            edump("new sort_order: $sort_order");
            if($sort_order==$_GET['sort_order'])
            {
               # exit("sort_order not new: $sort_order");
                $sort_order = (float)$_GET['sort_order']-1;
                edump("new sort_order: $sort_order");
            }
        if(!$_GET['from_date']) {$from_date=new DateTime('now'); $_GET['from_date'] = $from_date->format("d.m.Y");}
        if(!$_GET['to_date']) $_GET['to_date'] ='31.12.2100';           
    }


    
    
    foreach($editNames as $key=>$field)
    {   
        #if($field[1] && isset($_GET[$key]))
        if(!isset($$key))# KEEP DEFAULTS
        {
            #error_log("preset $key");
            $$key = '';
        }
        if($field[1])#  FIELD IS EDITABLE   
        {
            switch($key)
            {
                case 'from_date':
                case 'to_date':
                    $$key = explode('.', $_GET[$key]);
                    $$key  = sprintf("%s-%s-%s", ${$key}[2], ${$key}[1], ${$key}[0]);
                    break;
                default:
                    $$key = $_GET[$key];
            }
            array_push($set, sprintf("$key='%s'", $$key));
        }
        array_push($values, is_numeric($$key) ? $$key : sprintf("'%s'", $$key));
    }
    $set = implode(',', $set);
    $values = implode(',', $values);
    $sql = '';
    #exit($values);
    switch($_GET['action'])
    {
        case 'delete':            
            #echo sprintf(" deleting %s\n %s\n", $_GET['product_ID'],
            #    "DELETE FROM $catalog_table WHERE product_ID={$_GET['product_ID']}"
            #);
            $res = mysql_query("UPDATE $catalog_table SET active=0 WHERE product_ID='{$_GET['product_ID']}'");
            if($res)
                echo "OK";
            exit();
            break;
        case 'add':
        #exit($from_date);

            #$iFieldNames = implode(',', array_keys($fieldNames));
            $iFieldNames = implode(',', array_keys($editNames));            
            $sql = "INSERT INTO $catalog_table ($iFieldNames) VALUES (0,
                '$vendor_id','$order_nr','$description','$COG','$unit','$price','$min_price',
                '$tax','$from_date','$to_date','$sortOrder')";
                
            $sql = "INSERT INTO $catalog_table ($iFieldNames) VALUES ($values)";
            $res = mysql_query($sql);
            #$res = 0;
            if($res)
            {
                echo "OK";
            }
            else
            {
                edump($sql);
                echo mysql_error();
            }
            #echo sprintf("new sort_order: %s\n", mysql_fetch_row($res));
            break;
        case 'edit':
            error_log("UPDATE $catalog_table SET $set WHERE product_ID='{$_GET['product_ID']}'");
            $res = mysql_query("UPDATE $catalog_table SET $set WHERE product_ID='{$_GET['product_ID']}'");
            if($res)
                echo "OK";
            else
                echo mysql_error();
            break;            
            
    }    


?>