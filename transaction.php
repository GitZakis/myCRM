<?php	
	#for development only
	ini_set('display_errors', true);
	$param = sprintf("<!--%s-->", print_r($_GET, 1));
	unset($_GET['vendor_id']);
	if(isset($_POST['vendor_id']))
		$_GET['vendor_id'] = $_POST['vendor_id'];
	require_once "inc/config.php";
	#override some defaults 
	#require_once "inc/packages.config.php";
	require_once "inc/db.php"; 
	require_once "inc/agentLogin.php";
	###########from here we should be authenticated or redirected2login
	require_once "inc/transaction.config.php";
        require_once "inc/catalog.config.php";
        require_once "catalog.php";
	#require_once "packages.php";
	require_once "leadContent.php";	
	require_once "transactions.php";	
	require_once "inc/editTransaction.php";

        
	if($_GET['did_description'])
        {
            $leadCaption .= <<<EOH
            <span class="attention">!!! {$_GET['did_description']} !!!</span>
EOH;

        }	
	echo <<<EOF
<!DOCTYPE html>
<html lang="de">
<head>
$param
	<meta charset="utf-8"/>
	<title>$title</title>
    <link href="css/standart.css" rel="stylesheet" type="text/css" />
    <link href="css/jquery.datetimepicker.css" rel="stylesheet" type="text/css" />
    <!--<link type="text/css" href="css/themes/base/jquery.ui.all.css" rel="stylesheet" />    
    <link type="text/css" href="css/themes/base/jquery.ui.core.css" rel="stylesheet" />    
    <link type="text/css" href="css/themes/base/jquery.ui.datepicker.css" rel="stylesheet" />
    <script src="js/jquery-ui-1.10.3.custom.js" type="text/javascript"></script>
    <script src="js/jquery-ui-timepicker-addon.js" type="text/javascript"></script>-->
    <script src="js/jquery-1.9.1.js" type="text/javascript"></script>
    
    
    <script src="js/jquery.datetimepicker.js" type="text/javascript"></script>
    
    <script src="js/stacktrace.js" type="text/javascript"></script>
	$vendorScript
    <script src="js/debugJq.js" type="text/javascript"></script>
    <script src="js/sprintf-0.7.js" type="text/javascript"></script>
    <script src="js/common.js" type="text/javascript"></script>
    <script src="js/catalogDisplay.js" type="text/javascript"></script>
    <script src="js/transactions.js" type="text/javascript"></script>
	$labelsScript
	$fieldScript
	$transactionFieldsScript
	$agentMail
    <script type="text/javascript">
	debug('OK');
	$(window).load(function() {
		debug($('.attention').length);
		blinkeffect('.attention');
	});
    </script>
</head>
<body $onload >
	
	<div class="wrapper">
		<div class="centerBox">
			<div id="leadbox">
				<div class='caption'>$leadCaption</div>
				<div class='content'>
					$leadContentDisplay
				</div>
			</div>
                        <div id="leadhistorybox">
                                <div class='caption'>$leadHistoryCaption</div>
                                <div class='content'>
                                        $leadHistoryDisplay
                                </div>
                        </div>
                        $leadHistoryContentBox

			<div id="catalogbox">
				<div class='caption'><div class="hideButton" id="hideRightBox"></div>$catalogCaption</div>
				<div class='content'>
					$catalogDisplay
				</div>
			</div>
			<div id="catalogeditbox">	
				$catalogEditButtons
			</div>

			$transactionContentBox
			<div id="commentsbox"  >
				<div class='content'>					
				</div>
			</div>
                        <div class="editButtons">	
                            <button onclick="toggleDispoScreen()">{$buttonLabels['dispo']}</button>
                        </div>
		</div>
	</div>
</body>
</html>

EOF
;

?>

