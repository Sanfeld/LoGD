<?php
	if ($session['user']['dragonkills']>=legacy_get_module_setting("dkenter")){
		legacy_addnav("Home Supply Shops");
		legacy_addnav(array("%s",legacy_get_module_setting("storename")),"runmodule.php?module=furniture&op=enter&loc=store");
	}
?>