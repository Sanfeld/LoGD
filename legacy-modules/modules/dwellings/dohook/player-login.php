<?php
	$page = $session['user']['restorepage'];

$session['user']['location'] = legacy_get_module_pref("location_saver");


	if(substr($page,0,44) == "runmodule.php?module=dwellings&op=enter&dwid"){
		// BWAHAHAHAHACK!
		$grab = explode("=",$page);
		$dwid = $grab[count($grab)-1];
		invalidatedatacache("dwellings-sleepers-$dwid");
	}
?>