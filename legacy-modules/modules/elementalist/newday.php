<?php
		legacy_set_module_pref("cooldown",0);
		$ellevel = legacy_get_module_pref("ellevel");
		if ($ellevel >= 10) {
			if ($ellevel < 24) {
				$buffname = "Novice Elementalist";
				$mod = 1.03;
			}
			elseif ($ellevel < 40) {
				$buffname = "Adept Elementalist";
				$mod = 1.05;
			}
			elseif ($ellevel < 56) {
				$buffname = "Master Elementalist";
				$mod = 1.08;
			}
			else {
				$buffname = "Grand Master Elementalist";
				$mod = 1.1;
			}
			apply_buff('elbuff', array(
				"name"=>"$ccode"."$buffname`0",
				"atkmod"=>$mod,
				"defmod"=>$mod,
				"rounds"=>-1,
				"schema"=>"module-specialtyelementalist"
			));
		}		
?>