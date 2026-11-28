<?php
	if ($op=="" && legacy_get_module_pref("rumors")==7){
		legacy_addnav("Rumor");
		legacy_addnav("Expanding Gate","runmodule.php?module=rumors&op=rumor7");
	}
?>