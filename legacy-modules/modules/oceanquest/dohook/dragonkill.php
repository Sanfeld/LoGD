<?php
	//resets on newday if set for that
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$allprefs['pole']=0;
	$allprefs['dktrades']=0;
	legacy_set_module_pref('allprefs',serialize($allprefs));
?>