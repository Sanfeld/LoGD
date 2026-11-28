<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['seed']==14) legacy_addnav("Ask About Avocados","runmodule.php?module=orchard&op=megame");
?>