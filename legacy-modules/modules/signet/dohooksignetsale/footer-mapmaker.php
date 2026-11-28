<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ((legacy_get_module_setting('mapmaker') == 1 && $session['user']['dragonkills']>=legacy_get_module_setting("dkair") && $allprefs['sigmap5']==0)||legacy_get_module_pref("super")==1){
		legacy_addnav("Maps For Sale");
		legacy_addnav("Special Maps","runmodule.php?module=signetsale&op=enter");
	}
?>