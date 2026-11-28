<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$stat=legacy_get_module_pref("user_stat");
	$squares=$allprefs['squares'];
	if ($squares>0){ 
		if ($stat==1) setcharstat("`qBuilding Materials`0", "Wood", "`b`^$squares`b");
		elseif ($stat==2) setcharstat("Materials","Wood", "`b`^$squares`b");
	}
?>