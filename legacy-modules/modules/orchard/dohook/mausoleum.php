<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['seed']==6){
		legacy_addnav("Other");
		legacy_addnav("Ask Ramius about Seed", "runmodule.php?module=orchard&op=ramius");
	}
?>