<?php
	$script = $args['script'];
	$manalevel = legacy_get_module_pref("manalevel");
	$manapower = legacy_get_module_pref("manapower");
	$maxpower = legacy_num(legacy_get_module_setting("minmax")) + legacy_num($manalevel)*legacy_num(legacy_get_module_setting("increment"));

	legacy_addnav(array("$ccode$name (`#%s Mana"."$ccode)`0",$manapower),"");
	legacy_addnav("$ccode"."Cooldown: `#Ready to Act`0","");

//Mana Charge Powers; l=1
	if ($manalevel < 16) {
		$cost = 25;
		legacy_addnav(array(" $ccode&#149; Small Mana Charge (`@%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=1&m=1", true);
	}
	elseif ($manalevel < 32) {
		$cost = 50;
		legacy_addnav(array(" $ccode&#149; Medium Mana Charge (`@%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=1&m=2", true);
	}
	elseif ($manalevel < 56) {
		$cost = 100;
		legacy_addnav(array(" $ccode&#149; Large Mana Charge (`@%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=1&m=3", true);
	}
	else {
		$cost = 150;
		legacy_addnav(array(" $ccode&#149; Huge Mana Charge (`@%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=1&m=4", true);
	}

?>