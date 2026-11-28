<?php
	if(legacy_get_module_setting('hof')){
		legacy_addnav("Warrior Rankings");
		legacy_addnav("Pranksters", "runmodule.php?module=prankstore&op=hof");	
	}
?>