<?php
	if ($session['user']['dragonkills']>=legacy_get_module_setting("mindk")){
		if ($op==""){
			legacy_addnav("Dragon Egg Research");
			if (legacy_get_module_setting("heallodge")>0 && legacy_get_module_pref("healaccess")==0) $lodge=1;
			else $lodge=0;
			if ($session['user']['dragonkills']<legacy_num(legacy_get_module_setting("healmin"))+legacy_num(legacy_get_module_setting("mindk"))) $min=1;
			else $min=0;
			if ($lodge==1 && $min==1) $c="`Q";
			elseif ($lodge==1) $c="`!";
			elseif ($min==1) $c="`^";
			else $c="`@";
			if (legacy_get_module_setting("healopen")==1) $c="`&";
			legacy_addnav(array("%sSearch the Healer's Hut",$c),"runmodule.php?module=dragoneggs&op=hospital");	
			if (legacy_get_module_pref("quest2")==1){
				legacy_addnav("Gift Shop Quest");
				legacy_addnav("Deliver Gem","runmodule.php?module=dragoneggs&op=magic15&op2=1");
			}
			if (legacy_get_module_pref("quest1")==4) legacy_increment_module_pref("quest1",1);
		}
	}
?>