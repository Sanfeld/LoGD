<?php
require_once("modules/lib/itemhandler.php");
	if ($weap){
		output("`i`@Zeratul `i`)takes your %s `)and brings it into his back room.",$session['user']['weapon']);
		output(" When he returns, a new sheen is left on your weapon.");
		output("`i`@Zeratul`i`) grins with satisfaction and hands it back to you.");
		output(" \"`i`@This, is a work of art.");
		output(" Please take good care of it...`i`)\"");
		$session['user']['attack']++;
		$session['user']['weapondmg']++;
		legacy_set_module_pref("augweap",1);
	}
	if ($arm){
		output("`i`@Zeratul`i`) spins about and tears off your %s`).",$session['user']['armor']);
		output(" Whilst you stand there naked, he whisks about, making alterations.");
		output(" He walks back to you, and slips your armor back onto you.");
		output(" With a satisfied nod, he takes your crystal from you.");
		$session['user']['defense']++;
		$session['user']['armordef']++;
		legacy_set_module_pref("augarm",1);
	}
	switch ($crys){
		case "red":
			legacy_set_module_pref("red",0);
			remove_item(61);
			break;
		case "blue":
			legacy_set_module_pref("blue",0);
			remove_item(60);
			break;
		case "green":
			legacy_set_module_pref("green",0);
			remove_item(62);
			break;
		case "white":
			legacy_set_module_pref("white",0);
			remove_item(63);
			break;
		case "black":
			legacy_set_module_pref("black",0);
			remove_item(64);
			break;
	}

?>