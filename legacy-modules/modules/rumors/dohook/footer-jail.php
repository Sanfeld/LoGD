<?php
	if ($op=="" && legacy_get_module_pref("rumors")==8){
		legacy_addnav("Rumor");
		legacy_addnav("Vampire's Tale","runmodule.php?module=rumors&op=rumor8");
	}
?>