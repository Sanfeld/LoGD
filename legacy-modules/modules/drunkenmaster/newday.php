<?php
		$dmlevel = legacy_get_module_pref("dmlevel");
		if ($dmlevel >= 6) {
			if ($dmlevel < 18) {
				$buffname = "Novice Drunken Master";
				$mod = 1.03;
			}
			elseif ($dmlevel < 32) {
				$buffname = "Adept Drunken Master";
				$mod = 1.05;
			}
			elseif ($dmlevel < 48) {
				$buffname = "Drunken Master";
				$mod = 1.08;
			}
			else {
				$buffname = "Drunken Grand Master";
				$mod = 1.1;
			}
			apply_buff('dmbuff', array(
				"name"=>"$ccode"."$buffname`0",
				"atkmod"=>$mod,
				"defmod"=>$mod,
				"rounds"=>-1,
				"schema"=>"module-specialtydrunkenmaster"
			));
		}		
		if ($dmlevel >= 8) {
			if ($dmlevel < 20) {
				legacy_set_module_pref("drunkeness",floor(legacy_num(legacy_get_module_setting("maxdrunk","drinks"))/3),"drinks");
			}
			elseif ($dmlevel < 38) {
				legacy_set_module_pref("drunkeness",floor(legacy_num(legacy_get_module_setting("maxdrunk","drinks"))*2/3),"drinks");
			}
			else {
				legacy_set_module_pref("drunkeness",legacy_get_module_setting("maxdrunk","drinks"),"drinks");
			}
		}
?>