<?php
	global $session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if (((($session['user']['superuser'] & SU_EDIT_USERS) && $allprefs['superspiel']==0) || $allprefs['masonmember']==1 || legacy_get_module_pref("supermember")==1 || $allprefs['offermember']==1) && $session['user']['location'] == legacy_get_module_setting("masonsloc")){
		tlschema($args['schemas']['tavernnav']);
		legacy_addnav($args['tavernnav']);
		tlschema();
		legacy_addnav("`&M`)asons `&O`)rder","runmodule.php?module=masons&op=enter");
	}
?>