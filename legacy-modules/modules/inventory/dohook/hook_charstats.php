<?php
	global $session;
	if (legacy_get_module_setting("withcharstats")==true && $session['user']['hitpoints']>0) {
		$open = legacy_translate_inline("Open Inventory");
		legacy_addnav("runmodule.php?module=inventory&op=charstat");
                addcharstat("Inventory");
		addcharstat("Inventory", "<center><a href='runmodule.php?module=inventory&op=charstat' target='inventory' onClick=\"".popup("runmodule.php?module=inventory&op=charstat").";return false;\">$open</a></center>");
	}
?>