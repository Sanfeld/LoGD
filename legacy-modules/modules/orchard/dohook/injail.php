<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['seed']==12) legacy_addnav("Order Last Meal","runmodule.php?module=orchard&op=lastmeal");
?>