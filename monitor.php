<?php

    #for development only
    ini_set('display_errors', true);
    $add_vat = $vendor_id = 1;
    require_once 'inc/config.php';
    require_once "inc/catalog.config.php";
    $action = 'monitor.php';
    require_once 'liveMonitor.php';
   
    require_once 'editTransaction.php';
    $monitorScript = <<<EOS
    $fieldScript
    <script type="text/javascript" >
        user = "{$_SESSION['user']}";
        pass = "$pass";
        var vendor_id = "{$vendor_id}";
    </script>
EOS;

    $userDisplay = '';
    $debugBox = $DB ? <<<EOF
    <textarea id="debugBox" >
            
    </textarea>
    <div id="devNav" >
            <button onclick="toggleDisplay('#debugBox')" style="margin:0 auto" >Toggle Debug Display</button>
    </div>
EOF
:'';

    $monitorSettings = <<<EOF
    <div class="caption" style="text-align:center"><span>$monitorSelectCaption</span></div>
    <div class="content">
            <table>
                    <tr>
                            <th>$dateFrom</th><th>$dateTo</th><th>$shiftLabel</th>
                    </tr>
                    <tr>
                            <td><div id="start_date" class="datepickerbox"></div></td>
                            <td><div id="end_date"  class="datepickerbox"></div></td>
                            <td>
                            <div  style="margin:0 10px;">
                            <div id="shift" class="ui-widget-content ui-corner-all" style="text-align:center;padding: .2em .2em;" >$shiftSet</div>
                            </div>
                            </td>
                    </tr>
                    <tr>
                        
                    </tr>                        
                    <tr>
                            <td>
                            <div  style="margin:0 10px;">
                            <div id="campaign" class="ui-widget-content ui-corner-all" style="text-align:center;padding: .2em .2em;" >$campaignSet</div>
                            </div>
                            </td>
                            <td>
                            <div  style="margin:0 10px;">
                            <div id="user_group"  class="ui-widget-content ui-corner-all" style="text-align:center;padding: .2em .2em;" >$userGroupSet</div>
                            </div>
                            </td>
                            <td>
                            <div  style="margin:0 10px;">
                            <div id="something"></div>
                            </div>
                            </td>
                    </tr>                        
            </table>
            <div style="margin:10px auto;text-align:center;"><button type="button" onclick="refresh(1)" >{$buttonLabels['refresh']}</button></div>
    </div>
    <div id="data" data-sql_start="$query_date_BEGIN"  data-sql_end="$query_date_END" class="hide" ></div>
EOF;
#edump($userDisplay);
    echo <<<EOF
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8"/>
    <title>$monitorTitle</title>
    <meta name="description" content="" />
    <link type="text/css" href="css/themes/base/jquery.ui.all.css" rel="stylesheet" />    
    <link type="text/css" href="css/themes/base/jquery.ui.core.css" rel="stylesheet" />    
    <link type="text/css" href="css/themes/base/jquery.ui.datepicker.css" rel="stylesheet" />    
    <link type="text/css" href="css/themes/base/jquery.ui.dialog.css" rel="stylesheet" />    
    <link type="text/css" href="css/themes/base/jquery.ui.tabs.css" rel="stylesheet" />
    <link href="css/standart.css" rel="stylesheet" type="text/css" />
    <!--<link href="css/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
    <script src="js/catalogDisplay.js" type="text/javascript"></script>-->
    <script src="js/jquery-1.9.1.js"></script>
    <script src="js/jquery-ui-1.10.3.custom.js"></script>
    

    <style type="text/css">
        #viewport{visibility:'hidden';height:100%;margin:0px;padding:0px;}
	*{font-size:11pt;}
	#monitorbox td, #monitorbox th{font-size:11pt;}
	.datepickerbox{font-size:0.9em;margin:0 10px;}
	.content table{margin:0 auto;}
	.content th{padding:10px;}
	.caption span{display:inline-block}
        /*#tabs {background-color:#9bddc0;}*/
        li a
        {
            outline-color: transparent;
        }​
    </style>

    <script src="js/stacktrace.js" type="text/javascript"></script>
    <script src="js/debugJq.js" type="text/javascript"></script>
    <script src="js/sprintf-0.7.js" type="text/javascript"></script>


    <script src="js/common.js" type="text/javascript"></script>
    
    <script src="js/transactions.js" type="text/javascript"></script>
    $labelsScript
    $fieldScript
    $transactionFieldsScript
    $monitorScript
    <script src="js/monitor.js" type="text/javascript"></script>
</head>
<body>
    <div id="viewport">
        <div id="tabs">
            <ul>
                <li><a href="#tabs-summary">$reportSummary $monitorCaptionDisplay</a></li>
                <li><a href="#tabs-setbox">$monitorSelectCaption</a></li>
                <li><a href="#tabs-user">$userReport</a></li>
                <li><a href="#reset">$reset</a></li>
            </ul>
            <div id="tabs-summary"  >			
                    $monitorDisplay
            </div>	
            <div id="tabs-setbox"  >	
                    $monitorSettings
            </div>
            <div id="tabs-user"  >
                    $userDisplay
    
            </div>        
        </div>
        $debugBox
    </div>
    <div  id="adminEditDialogBg">
    </div>
    <div id="adminEditDialogBox" >
    </div>
    <div id="loader" >
    </div>        
</body>
</html>
EOF;

?>











