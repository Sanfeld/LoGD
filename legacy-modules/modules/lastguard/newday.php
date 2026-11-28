<?php
	$lglevel = legacy_get_module_pref("lglevel");
	legacy_set_module_pref("cooldown",0); //refresh cooldown	
	legacy_set_module_pref("auraactive",0); //reset aura
	legacy_set_module_pref("laststandlevel",0); //reset aura
	if ($lglevel >= 10) {
		if ($lglevel < 24) {
			$buffname = "Novice Last Guard";
			$mod = 1.03;
		}
		elseif ($lglevel < 48) {
			$buffname = "Adept Last Guard";
			$mod = 1.05;
		}
		elseif ($lglevel < 64) {
			$buffname = "Master Last Guard";
			$mod = 1.08;
		}
		else {
			$buffname = "Grand Master Last Guard";
			$mod = 1.1;
		}
		apply_buff('lgbuff', array(
			"name"=>"$ccode"."$buffname`0",
			"atkmod"=>$mod,
			"defmod"=>$mod,
			"rounds"=>-1,
			"schema"=>"module-specialtylastguard"
		));
	}		
	
?>