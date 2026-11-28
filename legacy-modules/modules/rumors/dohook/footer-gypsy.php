<?php
	if ($op=="" && legacy_get_module_pref("rumors")==6){
		legacy_addnav("Rumor");
		legacy_addnav("Gypsy Terror","runmodule.php?module=rumors&op=rumor6");
	}
?>