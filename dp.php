<?php	
	#for development only
	ini_set('display_errors', true);
	#echo <<<EOF
	?>
<!DOCTYPE html>
<html lang="de">
<head>
	<meta charset="utf-8"/>
	<title>datetime</title>
    <!-- <link href="css/standart.css" rel="stylesheet" type="text/css" />
    <link type="text/css" href="css/themes/base/jquery.ui.all.css" rel="stylesheet" />    
    <link type="text/css" href="css/themes/base/jquery.ui.core.css" rel="stylesheet" />    
    <link type="text/css" href="css/themes/base/jquery.ui.datepicker.css" rel="stylesheet" /> -->
		<style type="text/css"> 
			body,img,p,h1,h2,h3,h4,h5,h6,form,table,td,ul,ol,li,dl,dt,dd,pre,blockquote,fieldset,label{
				margin:0;
				padding:0;
				border:0;
			}
			body{ background-color: #777; border-top: solid 10px #7b94b2; font: 90% Arial, Helvetica, sans-serif; padding: 20px; }
			h1,h2,h3{ margin: 10px 0; }
			h1{}
			h2{ color: #f66; }
			h3{ color: #6b84a2; }
			p{ margin: 10px 0; }
			a{ color: #7b94b2; }
			ul,ol{ margin: 10px 0 10px 40px; }
			li{ margin: 4px 0; }
			dl.defs{ margin: 10px 0 10px 40px; }
			dl.defs dt{ font-weight: bold; line-height: 20px; margin: 10px 0 0 0; }
			dl.defs dd{ margin: -20px 0 10px 160px; padding-bottom: 10px; border-bottom: solid 1px #eee;}
			pre{ font-size: 12px; line-height: 16px; padding: 5px 5px 5px 10px; margin: 10px 0; background-color: #e4f4d4; border-left: solid 5px #9EC45F; overflow: auto; tab-size: 4; -moz-tab-size: 4; -o-tab-size: 4; -webkit-tab-size: 4; }

			.wrapper{ background-color: #ffffff; width: 800px; border: solid 1px #eeeeee; padding: 20px; margin: 0 auto; }
			#tabs{ margin: 20px -20px; border: none; }
			#tabs, #ui-datepicker-div, .ui-datepicker{ font-size: 85%; }
			.clear{ clear: both; }
			
			.example-container{ background-color: #f4f4f4; border-bottom: solid 2px #777777; margin: 0 0 20px 40px; padding: 20px; }
			.example-container input{ border: solid 1px #aaa; padding: 4px; width: 175px; }
			.ebook{}
			.ebook img.ebookimg{ float: left; margin: 0 15px 15px 0; width: 100px; }
			.ebook .buyp a iframe{ margin-bottom: -5px; }
		</style> 
  
                <link rel="stylesheet" media="all" type="text/css" href="http://code.jquery.com/ui/1.10.3/themes/smoothness/jquery-ui.css" />
		<link rel="stylesheet" media="all" type="text/css" 
			href="timepicker/jquery-ui-timepicker-addon.css" />
  <script src="js/jquery-1.9.1.js" type="text/javascript"></script>
<!-- <script src="js/jquery-ui-1.10.3.custom.js" type="text/javascript"></script>
<script src="js/jquery-ui-timepicker-addon.js" type="text/javascript"></script>-->
    <script src="http://code.jquery.com/ui/1.10.3/jquery-ui.min.js" type="text/javascript"></script>
    <script src="timepicker/jquery-ui-timepicker-addon.js" type="text/javascript"></script>
<!--    <script src="js/stacktrace.js" type="text/javascript"></script>
    <script src="js/debugJq.js" type="text/javascript"></script>
    <script src="js/sprintf-0.7.js" type="text/javascript"></script>
    <script type="text/javascript">
	//debug('OK');
    </script><input type="text" class="hasDatepicker" value=""  name="callback_time" id="callback_time">-->
</head>
<body >
	
	<div class="wrapper">
	    <div class="example-container">

                <div>
                    
                    <input id="basic_example_1" class="hasDatepicker" type="text" value="" name="basic_example_1">
		</div>
	    </div>
	</div>
	<script type="text/javascript">
//        debug('OK');
        $(function() {
               // debug($('#callback_time').length);
                //now = new Date();
		$('#basic_example_1').datetimepicker();
                //$('#callback_time').datetimepicker();
                //$('#callback_time').datetimepicker({showTimepicker:true,showTime:true});
        });
    </script>

</body>
</html>



