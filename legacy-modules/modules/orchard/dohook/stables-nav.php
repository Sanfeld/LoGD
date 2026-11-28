<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['seed']==7){
		if (getsetting("villagename", LOCATION_FIELDS) == $session['user']['location']){
			legacy_addnav("Other");
			legacy_addnav("Search for fruit seed", "runmodule.php?module=orchard&op=stables");
		}
	}
?>