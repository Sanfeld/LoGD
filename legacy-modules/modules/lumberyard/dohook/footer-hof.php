<?php
	if(legacy_get_module_setting('usehof')){
		legacy_addnav("Warrior Rankings");
		legacy_addnav("Lumberjacks", "runmodule.php?module=lumberyard&op=squareshof");	
	}
	if(legacy_get_module_setting('usehofp')){
		legacy_addnav("Warrior Rankings");
		legacy_addnav("Arborists", "runmodule.php?module=lumberyard&op=planthof");	
	}
?>