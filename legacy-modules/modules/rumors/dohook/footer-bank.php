<?php
	if ($op=="" && legacy_get_module_pref("rumors")==3){
		legacy_addnav("Rumor");
		legacy_addnav("Bank Solvency","runmodule.php?module=rumors&op=rumor3");
	}
?>