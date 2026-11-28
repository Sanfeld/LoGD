<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['seed']==18) legacy_addnav("Ask About Cranberries","runmodule.php?module=orchard&op=pegcran");
?>