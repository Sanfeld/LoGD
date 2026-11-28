<?php
	legacy_addnav("Warrior Rankings");
	legacy_addnav("Rumor Dispellers","runmodule.php?module=rumors&op=hof");	
	if ($op=="" && legacy_get_module_pref("rumors")==5){
		legacy_addnav("Rumor");
		legacy_addnav("Document Research","runmodule.php?module=rumors&op=rumor5");
	}
?>