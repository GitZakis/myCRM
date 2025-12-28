<?php

	#for development only
	ini_set('display_errors', true);
	$add_vat = $vendor_id = 1;

	#require_once 'inc/db.php';
	#require_once 'inc/login.php';

	$monitorScript = <<<EOS
        $fieldScript
        <script type="text/javascript" >
            user = "{$_SESSION['user']}";
            pass = "$pass";
            var vendor_id = "{$vendor_id}";
        </script>
EOS;
  
        $userDisplay = '';



        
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
    <script src="js/jquery-1.9.1.js"></script>
    <script src="js/jquery-ui-1.10.3.custom.js"></script>
    

    <style type="text/css">
        #viewport{height:100%;margin:0px;padding:0px;}
	*{font-size:11pt;}

        .test {margin:auto;table-layout:fixed;}
        .test td{border:1px solid white;}
    </style>

    <script src="js/stacktrace.js" type="text/javascript"></script>
    <script src="js/debugJq.js" type="text/javascript"></script>
    <script src="js/sprintf-0.7.js" type="text/javascript"></script>


    <script src="js/common.js" type="text/javascript"></script>
    
    

    <script  type="text/javascript">
    
    $(window).load(function()
    {
    $( "#tabs" ).tabs().css({height:'100%', width:'100%'});
    $('#adminEditDialogBox').css('visibility','visible');
        //$('#viewport').append($('#test').clone());
        var h = $('#adminEditDialogBox').html();
        $('#adminEditDialogBox').html(h + h);
        autoFitAll($('.test'), 500);
    })
    function autoFitAll(jTables, tW)
    {
    tabContentW = $(window).width();
	if (!tW) {
		tW=tabContentW
	}
	if(jTables.length==0)
		return;
	debug('jTable:'+ jTables.length + ' org.width:' + jTables.get()[0].offsetWidth +' parent.w:' + jTables.first().parent().width() + ' tabContentW:' + tabContentW + ' tW:' + tW);
	jTables.each(function()
	{
		jQ = $(this).find('td[class*="auto_fit"]').first();
		if(jQ.length == 0)
			jQ = $(this).find('th[class*="auto_fit"]').first();
		if($(this).width() < tW)
		{
			debug('autoFit.width:' + jQ.width() + ' + ' +  tW  + ' -  ' + $(this).width());
			jQ.width((jQ.width() +  tW  - $(this).width()) );
		}
		debug($(this).width());
	});
   
   //return jQ.width();
}
    </script>
</head>
<body>
    <div id="viewport">
        <div id="tabs">
            <ul>
                <li><a href="#tabs-summary">summary</a></li>
                <li><a href="#tabs-setbox">setbox</a></li>
                <li><a href="#tabs-user">user</a></li>
                
            </ul>

            <div id="tabs-user"  >
                <div id="adminEditDialogBox" >
                <table id="test" class="test">
                <tr>
                <td>1</td>
                <td class="auto_fit">2</td>
                <td>3</td>
                </tr>
                </table>
                </div>    
            <div id="tabs-summary"  >			
                   summary
            </div>	
            <div id="tabs-setbox"  >	
                    Settings
            </div>
        </div>
    </div>    
</body>
</html>
EOF;
?>











