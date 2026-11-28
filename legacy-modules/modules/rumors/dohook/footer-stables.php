<?php
	if ($op=="" && legacy_get_module_pref("rumors")==4){
		legacy_addnav("Rumor");
		legacy_addnav("Abandoned Animals","runmodule.php?module=rumors&op=rumor4");
	}
?>