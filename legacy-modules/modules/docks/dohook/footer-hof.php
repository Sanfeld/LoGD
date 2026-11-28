<?php
	if (legacy_get_module_setting("hof")==1){
		legacy_addnav("Warrior Rankings");
		legacy_addnav("Largest Fish Ever Caught","runmodule.php?module=docks&op=docks&op2=bigfish&op3=hof");
		legacy_addnav("Most Fish by Weight","runmodule.php?module=docks&op=docks&op2=fishweight&op3=hof");
		legacy_addnav("Most Fish by Number","runmodule.php?module=docks&op=docks&op2=numberfish&op3=hof");
	}
?>