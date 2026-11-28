<?php
	if ($session['user']['dragonkills']>=legacy_get_module_setting("dockdks")){
		legacy_addnav("`LThe Docks","runmodule.php?module=oceanquest&op=docks&&op2=enter");
	}
?>