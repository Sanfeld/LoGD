<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if (legacy_get_module_setting("dkban")>0 && $allprefs['permaban']==1) $allprefs['dksinceban']=legacy_num($allprefs['dksinceban'])+1;
	if (legacy_get_module_setting("dkban")>0 && $allprefs['permaban']==1 && $allprefs['dksinceban']>=legacy_get_module_setting("dkban")) $allprefs['permaban']=0;
	$allprefs['incspecialty']=0;
	$allprefs['defenseboost']=0;
	$allprefs['attackboost']=0;
	$allprefs['gdefenseboost']=0;
	$allprefs['gattackboost']=0;
	$allprefs['benefit']=0;
	$allprefs['expboost']=0;
	$allprefs['dksincego']=legacy_num($allprefs['dksincego'])+1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
?>