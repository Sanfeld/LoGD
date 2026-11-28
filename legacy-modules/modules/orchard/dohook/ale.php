<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['seed']==4){
		legacy_addnav("Other");
		legacy_addnav("Ask about fruit seed", "runmodule.php?module=orchard&op=cedrick");
	}
?>