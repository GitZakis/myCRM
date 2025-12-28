<?php

	#for development only
	ini_set('display_errors', true);
	
	$var = print_r($_GET, true);
	
	$var = preg_replace("/\r|\n/", '<br/>', $var);
	
	echo "<div >$var</div>";
?>