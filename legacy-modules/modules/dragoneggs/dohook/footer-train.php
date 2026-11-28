<?php
	if ($session['user']['dragonkills']>=legacy_get_module_setting("mindk")){
		if ($op==""){
			legacy_addnav("Dragon Egg Research");
			if (legacy_get_module_setting("unilodge")>0 && legacy_get_module_pref("uniaccess")==0) $lodge=1;
			else $lodge=0;
			if ($session['user']['dragonkills']<legacy_num(legacy_get_module_setting("unimin"))+legacy_num(legacy_get_module_setting("mindk"))) $min=1;
			else $min=0;
			if ($lodge==1 && $min==1) $c="`Q";
			elseif ($lodge==1) $c="`!";
			elseif ($min==1) $c="`^";
			else $c="`@";
			if (legacy_get_module_setting("uniopen")==1) $c="`&";
			legacy_addnav(array("%sSearch For Dragon Eggs",$c),"runmodule.php?module=dragoneggs&op=train");
		}
	}
?>