<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$module = httpget('module');
	if ($module=='crazyaudrey' &&  $allprefs['seed']==16) legacy_addnav("Mention Seeds","runmodule.php?module=orchard&op=caseed");
?>