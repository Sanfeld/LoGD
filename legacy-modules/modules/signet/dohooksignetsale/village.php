<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ((is_module_active("mapmaker") || is_module_active("cartographer")) && legacy_get_module_setting("mapmaker")==1 && $allprefs['sigmap5']==0){
	}elseif (($session['user']['location'] == legacy_get_module_setting("mapsaleloc")||legacy_get_module_pref("super"))&&$allprefs['sigmap5']==0){
		tlschema($args['schemas']['marketnav']);
		legacy_addnav($args['marketnav']);
   		tlschema();
		legacy_addnav("Antiquities Cart","runmodule.php?module=signetsale&op=enter");
	}
?>