<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['first']==1){
		$allprefs['dkstart']= legacy_num($allprefs['dkstart']) + legacy_num(1);
	}
	if ($allprefs['dkstart']>=legacy_get_module_setting("dkreset")){
		$allprefs['encountered']="";
		$allprefs['first']="";
		$allprefs['random']="";
		$allprefs['rdinofight']="";
		$allprefs['randop2']="";
		$allprefs['dkstart']="";
		$allprefs['pterodactyl']="";
		$allprefs['pteroday']="";
		$allprefs['pterofight']="";
		$allprefs['pteronest']="";
		$allprefs['pterocliffg']="";
		$allprefs['pterothrow']="";
		$allprefs['plain']="";
		$allprefs['shaman']="";
		$allprefs['village']="";
		$allprefs['gemtrade']="";
		$allprefs['buyelixir']="";
		$allprefs['buyfood']="";
		$allprefs['buyweapon']="";
		$allprefs['mystic']="";
		$allprefs['cavevisit']="";
		$allprefs['haslight']="";
		$allprefs['cave2']="";
		$allprefs['cavefind']="";
		$allprefs['killdino']="";
		$allprefs['dinoegg']="";
	}
	legacy_set_module_pref('allprefs',serialize($allprefs));
?>