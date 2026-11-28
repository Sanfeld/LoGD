<?php
	$bslevel = legacy_get_module_pref("bslevel");
	legacy_set_module_pref("cooldown",0); //refresh cooldown	
	legacy_set_module_pref("berserklevel",0); //reset berserk
	if ($bslevel >= 10) {
		if ($bslevel < 24) {
			$buffname = "Novice Berserker";
			$mod = 1.03;
		}
		elseif ($bslevel < 48) {
			$buffname = "Adept Berserker";
			$mod = 1.05;
		}
		elseif ($bslevel < 64) {
			$buffname = "Master Berserker";
			$mod = 1.08;
		}
		else {
			$buffname = "Grand Master Berserker";
			$mod = 1.1;
		}
		apply_buff('bsbuff', array(
			"name"=>"$ccode"."$buffname`0",
			"atkmod"=>$mod,
			"defmod"=>$mod,
			"rounds"=>-1,
			"schema"=>"module-specialtyberserker"
		));
	}		
	
?>