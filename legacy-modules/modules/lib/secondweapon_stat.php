<?php
		if (legacy_get_module_pref('weapon') <> ""){
			$weaponammo=legacy_get_module_pref('ammo');
			if (legacy_get_module_pref('weapon') == "Bow"){
				$weaponammo.=" arrow";
			}elseif(legacy_get_module_pref('weapon') == "Crossbow"){
				$weaponammo.=" bolt";
			}elseif(legacy_get_module_pref('weapon') == "Sling"){
				$weaponammo.=" stone";
			}
			if (legacy_get_module_pref('ammo') <> 1) $weaponammo.="s";
			addcharstat("`QCombat Info`0");
			addcharstat(legacy_get_module_pref('weapon'), "`b".$weaponammo."`b");
		}
?>