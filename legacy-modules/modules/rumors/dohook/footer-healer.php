<?php
	if ($op=="" && legacy_get_module_pref("rumors")==1){
		legacy_addnav("Rumor");
		legacy_addnav("Donate Blood","runmodule.php?module=rumors&op=rumor1");
	}
?>