<?php
		$dmlevel = legacy_get_module_pref("dmlevel");
		if ($dmlevel >= 8) {
			$drunkeness = legacy_get_module_pref("drunkeness","drinks");
			$maxpower = legacy_get_module_setting("maxdrunk","drinks");
			if ($dmlevel < 20) {
				if ($drunkeness < floor(legacy_num($maxpower)/3)) 
					legacy_set_module_pref("drunkeness",floor(legacy_num($maxpower)/3),"drinks");
			}
			elseif ($dmlevel < 38) {
				if ($drunkeness < floor(legacy_num($maxpower)*2/3)) 
					legacy_set_module_pref("drunkeness",floor(legacy_num($maxpower)*2/3),"drinks");
			}
			else {
				if ($drunkeness < $maxpower) 
					legacy_set_module_pref("drunkeness",$maxpower,"drinks");
			}
		}
?>