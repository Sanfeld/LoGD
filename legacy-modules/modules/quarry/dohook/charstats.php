<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$stat=legacy_get_module_pref("user_stat");
	$blocks=$allprefs['blocks'];
	if ($blocks>0){ 
		if ($stat==1) setcharstat("`qBuilding Materials`0",  "Stone", "`b`^$blocks`b");
		elseif ($stat==2) setcharstat("Materials","Stone", "`b`^$blocks`b");
	}
?>