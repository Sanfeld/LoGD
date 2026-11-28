<?php
	legacy_increment_module_pref("manalevelpoints",1);
	if (legacy_num(legacy_get_module_pref("manalevelpoints")) % legacy_num(legacy_get_module_setting("manalevelincrement")) == 0) {
		legacy_increment_module_pref("manalevel",1);
		$manalevel = legacy_get_module_pref("manalevel");
		output("`!Your `5Magical Ability `!has risen to `^%s`!!`0`n",$manalevel);
		switch($manalevel) {
			case 16:
				output("`!You have improved your skills with the ability $ccode"."Small Mana Charge`! and mastered $ccode"."Medium Mana Charge`!!`0`n");
			break;
			case 32:
				output("`!You have improved your skills with the ability $ccode"."Medium Mana Charge`! and mastered $ccode"."Large Mana Charge`!!`0`n");
			break;
			case 56:
				output("`!You have improved your skills with the ability $ccode"."Large Mana Charge`! and mastered $ccode"."Huge Mana Charge`!!`0`n");
			break;
		}
		output("`!Your maximum mana capacity has risen by $ccode%s`!.`0`n",legacy_get_module_setting("increment"));				
	}
	else {
		output("`!Your `5Magical Abilities`! are slowly rising.`0`n");
	}
?>