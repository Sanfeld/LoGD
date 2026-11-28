<?php
		legacy_set_module_pref("cooldown",0);
		$bmlevel = legacy_get_module_pref("bmlevel");
		if ($bmlevel >= 10) {
			if ($bmlevel < 24) {
				$buffname = "Novice Black Mage";
				$mod = 1.03;
			}
			elseif ($bmlevel < 40) {
				$buffname = "Adept Black Mage";
				$mod = 1.05;
			}
			elseif ($bmlevel < 56) {
				$buffname = "Master Black Mage";
				$mod = 1.08;
			}
			else {
				$buffname = "Grand Master Black Mage";
				$mod = 1.1;
			}
			apply_buff('bmbuff', array(
				"name"=>"$ccode"."$buffname`0",
				"atkmod"=>$mod,
				"defmod"=>$mod,
				"rounds"=>-1,
				"schema"=>"module-specialtyblackmage"
			));
		}		
?>