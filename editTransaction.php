<?php	
	#for development only
	ini_set('display_errors', true);
	$param = sprintf("<!--%s-->", print_r($_GET, 1));
	if(isset($_POST['vendor_id']))
		$_GET['vendor_id'] = $_POST['vendor_id'];
	require_once "inc/config.php";
	#edump($_GET);
	#override some defaults 

	#require_once "inc/packages.config.php";
	require_once "inc/db.php";
	require_once "inc/login.php";
	###########from here we should be authenticated or redirected2login
	require_once "inc/transaction.config.php";
	require_once "inc/catalog.config.php";	
	if(preg_match("/^editTransaction/", basename($_SERVER["REQUEST_URI"])) )
            require_once "catalog.php";
        else $catalogDisplay = '';
	#require_once "packages.php";
	require_once "leadContent.php";	
	#require_once "transactions.php";
	#edump($leadContentDisplay);
	$buttonLabels['empty'] = $buttonLabels['save'] ;
        $transactionCaption = $orderCaption;
	require_once "inc/editTransaction.php";	
	
	$adminEditBox =  <<<EOF
        
	<div id="adminEditDialog">
            <div id="adminEditDialogContent">
                <div id="leadbox" class="hide">
                    <div class='caption'>$leadCaption</div>
                    <div class='content'>
                        $leadContentDisplay
                    </div>
                </div>
                <div id="leadhistorybox" class="hide">
                    <div class='caption'>$leadHistoryCaption</div>
                    <div class='content'>
                        $leadHistoryDisplay
                    </div>
                </div>
                $leadHistoryContentBox
    
                <div id="catalogbox">
                    <div class='caption'>$catalogCaption</div>
                    <div class='content'>
                            $catalogDisplay
                    </div>
                </div>
                <div id="catalogeditbox">	
                        $catalogEditButtons
                </div>
    
                $transactionContentBox
                <div class="editButtons">
                    <button onclick="closeAdminDialog()" type="button">{$buttonLabels['close']}</button>
                    <button onclick="saveTransaction()" type="button">{$buttonLabels['saveAdmin']}</button>
		</div>
                <div id="commentsbox"  >
                    <div class='content'>					
                    </div>
                </div>			
            </div>			
        </div>			

EOF;

if(preg_match("/^editTransaction/", basename($_SERVER["REQUEST_URI"])) )
    #AJAX
    echo $adminEditBox;
    
?>

