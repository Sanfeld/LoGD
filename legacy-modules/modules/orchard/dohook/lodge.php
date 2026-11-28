<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['seed']==19) legacy_addnav(array("Star Fruit Seed (%s points)", legacy_get_module_setting("lodgeseed")),"runmodule.php?module=orchard&op=starseedbuy");
?>