<?php
	if ($session['user']['dragonkills']>=legacy_get_module_setting("mindk")){
		if ($op==""){
			legacy_addnav("Dragon Egg Research");
			if (legacy_get_module_setting("magiclodge")>0 && legacy_get_module_pref("magicaccess")==0) $lodge=1;
			else $lodge=0;
			if ($session['user']['dragonkills']<legacy_num(legacy_get_module_setting("magicmin"))+legacy_num(legacy_get_module_setting("mindk"))) $min=1;
			else $min=0;
			if ($lodge==1 && $min==1) $c="`Q";
			elseif ($lodge==1) $c="`!";
			elseif ($min==1) $c="`^";
			else $c="`@";
			if (legacy_get_module_setting("magicopen")==1) $c="`&";
			legacy_addnav(array("%sSearch %s's Ol' Gifte Shoppe",$c,legacy_get_module_setting('gsowner','pqgiftshop')),"runmodule.php?module=dragoneggs&op=magic");
		}
	}
?>