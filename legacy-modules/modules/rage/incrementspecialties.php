<?php
	legacy_increment_module_pref("ragelevelpoints",1);
	if (legacy_num(legacy_get_module_pref("ragelevelpoints")) % legacy_num(legacy_get_module_setting("ragelevelincrement")) == 0) {
		legacy_increment_module_pref("ragelevel",1);
		$ragelevel = legacy_get_module_pref("ragelevel");
		output("`!Your `5Rage Ability `!has risen to `^%s`!!`0`n",$ragelevel);
		switch($ragelevel) {
			case 16:
				output("`!You have improved your skills with the ability $ccode"."Yell`! and mastered $ccode"."Shout`!!`0`n");
			break;
			case 32:
				output("`!You have improved your skills with the ability $ccode"."Shout`! and mastered $ccode"."Scream`!!`0`n");
			break;
			case 56:
				output("`!You have improved your skills with the ability $ccode"."Scream`! and mastered $ccode"."Battlecry`!!`0`n");
			break;
		}
	}
	else {
		output("`!Your `5Rage Abilities`! are slowly rising.`0`n");
	}
?>