<?php
	if(legacy_get_module_setting('usehof')==1){
		legacy_addnav("Warrior Rankings");
		legacy_addnav("Master Miners","runmodule.php?module=metalmine&op=metalhof");
	}
	if(legacy_get_module_setting('usehofr')==1){
		legacy_addnav("Warrior Rankings");
		legacy_addnav("Mine Rescuers","runmodule.php?module=metalmine&op=rescuehof");
	}
?>