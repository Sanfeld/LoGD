<?php
	if (legacy_get_module_setting("limitloc")==0 || (legacy_get_module_setting("limitloc")==1 && $session['user']['location'] == legacy_get_module_setting("oceanloc"))){
		if ($session['user']['dragonkills']>=legacy_get_module_setting("dockdks")){
			legacy_addnav("The Docks","runmodule.php?module=docks&op=docks&op2=enter");
		}
	}
?>