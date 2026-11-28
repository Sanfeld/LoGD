<?php
	if(legacy_get_module_setting('usehof')){
		legacy_addnav("Warrior Rankings");
		legacy_addnav("Trees", "runmodule.php?module=orchard&op=hof");
	}
?>