<?php
	if (legacy_get_module_setting("down")==1){
		$allprefs=unserialize(legacy_get_module_pref('allprefs'));
		$allprefs['since']=legacy_num($allprefs['since'])+1;
		output("`n`0There are still miners trapped in the mine.  Will you help them today?`n");
		legacy_set_module_pref('allprefs',serialize($allprefs));
	}
	if (!legacy_get_module_setting("runonce")){
		$allprefs=unserialize(legacy_get_module_pref('allprefs'));
		$allprefs['usedmts']=0;
		$allprefs['drinkstoday']=0;
		$allprefs['found']=0;
		$allprefs['metalsold']=0;
		legacy_set_module_pref('allprefs',serialize($allprefs));
	}
?>