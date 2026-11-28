<?php
	if (legacy_get_module_setting("hof")==1){
		legacy_addnav("Warrior Rankings");
		legacy_addnav("Talented Musicians","runmodule.php?module=musicshop&op=hof");
	}
?>