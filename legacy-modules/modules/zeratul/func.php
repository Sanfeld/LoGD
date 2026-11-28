<?php

function zeratul_navs(){
	global $session;
		if (legacy_get_module_setting("aug") == 1) {
			legacy_addnav("Augmentation");
			if (legacy_get_module_pref("augarm") == 0) legacy_addnav("Augment Armor","runmodule.php?module=zeratul&op=aug&op2=armor");
			if (legacy_get_module_pref("augweap") == 0) legacy_addnav("Augment Weapon","runmodule.php?module=zeratul&op=aug&op2=weapon");
		}
		if (legacy_get_module_setting("create") == 1){
			legacy_addnav("Creation");
			if (legacy_get_module_pref("armor") == 0) legacy_addnav("Create Armor","runmodule.php?module=zeratul&op=create&op2=armor");
			if (legacy_get_module_pref("weapon") == 0) legacy_addnav("Create Weapon","runmodule.php?module=zeratul&op=create&op2=weapon");
			if (legacy_get_module_pref("extra") == 0) legacy_addnav("Create Accessory","runmodule.php?module=zeratul&op=create&op2=extra");
		}
		if (legacy_get_module_pref("weapon") == 1 && legacy_get_module_pref("armor") == 1 && legacy_get_module_pref("extra") == 1 && legacy_get_module_pref("augarm") == 1 && legacy_get_module_pref("augweap") == 1){
			output("`n`n`i`@Zeratul`i `)walks you from his hideout.");
			output(" \"`i`@I am sorry... but you have already taken everything from me...");
			output(" Please come back when you are done with this run through...`i`)\"");
		}
}

?>