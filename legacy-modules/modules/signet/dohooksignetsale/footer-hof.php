<?php
	if(legacy_get_module_setting('frhof','signetd5')==1){
		legacy_addnav("Warrior Rankings");
		legacy_addnav("Vanquishers", "runmodule.php?module=signetsale&op=hof");	
	}
	if (legacy_get_module_setting("usehof")==1){
		legacy_addnav("Warrior Rankings");
		legacy_addnav("Signet Quest Status", "runmodule.php?module=signetsale&op=hof2");
	}
?>