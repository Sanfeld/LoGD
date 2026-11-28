<?php
	$manalevel = legacy_get_module_pref("manalevel");
	$manapower = legacy_get_module_pref("manapower");
	$colorarray = array(1=>"`@",2=>"`2",3=>"`^",4=>"`6",5=>"`q",6=>"`Q",7=>"`$",8=>"`4",9=>"`%",10=>"`5");

	legacy_addnav(array("$ccode$name (`#%s Mana"."$ccode)`0",$manapower),"");
	legacy_addnav(array("$ccode" . "Cooldown: %s%s $ccode"."Rounds`0",$colorarray[$cooldown],$cooldown),"");

//Mana Charge Powers; l=1
	if ($manalevel < 16) {
		$cost = 25;
		legacy_addnav(array(" $ccode2&#149; Small Mana Charge (`@%s$ccode2)`0",$cost),"", true);
	}
	elseif ($manalevel < 32) {
		$cost = 50;
		legacy_addnav(array(" $ccode2&#149; Medium Mana Charge (`@%s$ccode2)`0",$cost),"", true);
	}
	elseif ($manalevel < 56) {
		$cost = 100;
		legacy_addnav(array(" $ccode2&#149; Large Mana Charge (`@%s$ccode2)`0",$cost),"", true);
	}
	else {
		$cost = 150;
		legacy_addnav(array(" $ccode2&#149; Huge Mana Charge (`@%s$ccode2)`0",$cost),"", true);
	}

?>