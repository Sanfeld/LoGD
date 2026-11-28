<?php
	if ($session['user']['dragonkills']>=legacy_get_module_setting("mindk")){
		if ($op==""){
			legacy_addnav("Other");
			if (legacy_get_module_setting("gypsylodge")>0 && legacy_get_module_pref("gypsyaccess")==0) $lodge=1;
			else $lodge=0;
			if ($session['user']['dragonkills']<legacy_num(legacy_get_module_setting("gypsymin"))+legacy_num(legacy_get_module_setting("mindk"))) $min=1;
			else $min=0;
			if ($lodge==1 && $min==1) $c="`Q";
			elseif ($lodge==1) $c="`!";
			elseif ($min==1) $c="`^";
			else $c="`@";
			if (legacy_get_module_setting("gypsyopen")==1) $c="`&";
			legacy_addnav(array("%sSearch For Dragon Eggs",$c),"runmodule.php?module=dragoneggs&op=gypsy");
		}
	}
?>