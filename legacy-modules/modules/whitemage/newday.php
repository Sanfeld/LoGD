<?php
	legacy_set_module_pref("cooldown",0);
	$wmlevel = legacy_get_module_pref("wmlevel");
	if ($wmlevel >= 10) {
		if ($wmlevel < 24) {
			$buffname = "Novice White Mage";
			$mod = 1.03;
		}
		elseif ($wmlevel < 40) {
			$buffname = "Adept White Mage";
			$mod = 1.05;
		}
		elseif ($wmlevel < 56) {
			$buffname = "Master White Mage";
			$mod = 1.08;
		}
		else {
			$buffname = "Grand Master White Mage";
			$mod = 1.1;
		}
		apply_buff('wmbuff', array(
			"name"=>"$ccode"."$buffname`0",
			"atkmod"=>$mod,
			"defmod"=>$mod,
			"rounds"=>-1,
			"schema"=>"module-specialtywhitemage"
		));
	}		
?>