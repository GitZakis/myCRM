<?
	echo "<div><pre>\n";
	echo(!((isset($_GET['phone']) && $_GET['phone'])
			|| (isset($_GET['contact_person']) && $_GET['contact_person'])) ? ' true': 'false');
	echo "</pre></div>\n";		
?>