<?php
	if ($session['user']['dragonkills']>=legacy_get_module_setting("mindk")){
		if ($op=="" && $session['user']['hitpoints']>0){
			legacy_addnav("Dragon Egg Research");
			if (legacy_get_module_setting("newslodge")>0 && legacy_get_module_pref("newsaccess")==0) $lodge=1;
			else $lodge=0;
			if ($session['user']['dragonkills']<legacy_num(legacy_get_module_setting("newsmin"))+legacy_num(legacy_get_module_setting("mindk"))) $min=1;
			else $min=0;
			if ($lodge==1 && $min==1) $c="`Q";
			elseif ($lodge==1) $c="`!";
			elseif ($min==1) $c="`^";
			else $c="`@";
			if (legacy_get_module_setting("newsopen")==1) $c="`&";
			legacy_addnav(array("%sSearch the Daily News",$c),"runmodule.php?module=dragoneggs&op=news");
			if (legacy_get_module_pref("quest2")==3){
				legacy_addnav("Gift Shop Quest");
				legacy_addnav("Deliver Clue","runmodule.php?module=dragoneggs&op=magic15&op2=3");
			}
		}
	}
?>