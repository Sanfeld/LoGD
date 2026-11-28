<?php
//this is for items that grant favor with Ramius.
//User resurrections are checked against a module pref, if user is found to have a higher number
//it's assumed they've been resurrected, and the favor the item(s) grants is restored. Neat, huh?
if (legacy_get_module_pref("favor") AND $session['user']['resurrections']>legacy_get_module_pref("res")){
	$favor = legacy_get_module_pref("favoradd");
	$session['user']['deathpower']= legacy_num($session['user']['deathpower']) + legacy_num($favor);
	output( '`2Thanks to enchantments on items you carry, `^%s favor`2 has been restored with %s`2.`n', $favor, getsetting( 'deathoverlord', '`$Ramius' ) );
	legacy_set_module_pref("res", legacy_num($session['user']['resurrections']) + 1);
}
//if the item(s) grants extra turns, restore them upon newday
if (legacy_get_module_pref("turnadd")>0){
	$turns = legacy_get_module_pref("turnadd");
	$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num($turns);
	output("`2Thanks to enchantments on the items you carry, you gain `^%s `2extra turns.`n", $turns);
}
?>