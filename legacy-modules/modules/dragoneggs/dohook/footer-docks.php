<?php
	if ($session['user']['dragonkills']>=legacy_get_module_setting("mindk")){
		if ($op=="docks" && $op2=="enter"){
			legacy_addnav("Dragon Egg Research");
			if (legacy_get_module_setting("dockslodge")>0 && legacy_get_module_pref("docksaccess")==0) $lodge=1;
			else $lodge=0;
			if ($session['user']['dragonkills']<legacy_num(legacy_get_module_setting("docksmin"))+legacy_num(legacy_get_module_setting("mindk"))) $min=1;
			else $min=0;
			if ($lodge==1 && $min==1) $c="`Q";
			elseif ($lodge==1) $c="`!";
			elseif ($min==1) $c="`^";
			else $c="`@";
			if (legacy_get_module_setting("docksopen")==1) $c="`&";
			legacy_addnav(array("%sSearch the Docks",$c),"runmodule.php?module=dragoneggs&op=docks");
		}
	}
?>