<?php
	if ($op=="" && legacy_get_module_pref("rumors")==2){
		legacy_addnav("Rumor");
		legacy_addnav("Detective Recruiting","runmodule.php?module=rumors&op=rumor2");
	}
?>