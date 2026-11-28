<?php
	if ($op=="" && legacy_get_module_pref("rumors")==9){
		legacy_addnav("Rumor");
		legacy_addnav("Rising Dragon Sympathizers","runmodule.php?module=rumors&op=rumor9");
	}
?>