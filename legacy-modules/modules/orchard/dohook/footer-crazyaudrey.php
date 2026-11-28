<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['seed']==16) legacy_addnav("Mention Seeds","runmodule.php?module=orchard&op=caseed");
?>