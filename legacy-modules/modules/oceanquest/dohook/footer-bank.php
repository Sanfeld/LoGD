<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['healed']==1 && $allprefs['notary']==""){
		legacy_addnav("Notarize");
		legacy_addnav("Speak to Notary","runmodule.php?module=oceanquest&op=notarize");
	}
?>