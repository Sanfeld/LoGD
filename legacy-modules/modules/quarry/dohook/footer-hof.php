<?php
	if(legacy_get_module_setting('usehof')==1){
		legacy_addnav("Warrior Rankings");
		legacy_addnav("Master Masons","runmodule.php?module=quarry&op=blockshof");
	}
	if(legacy_get_module_setting('usehofgiants')==1){
		legacy_addnav("Warrior Rankings");
		legacy_addnav("Giant Killers","runmodule.php?module=quarry&op=gianthof");
	}
?>