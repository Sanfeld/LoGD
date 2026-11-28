<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['unlockdecree']==1 && $allprefs['piece2']==""){
		legacy_addnav("Additional Documentation");
		legacy_addnav("Peruse Documents","runmodule.php?module=oceanquest&op=documents");
	}
	if (legacy_get_module_setting("tradehof")==1){
		legacy_addnav("Warrior Rankings");
		legacy_addnav("Traders","runmodule.php?module=oceanquest&op=hof&op2=2");
	}
?>