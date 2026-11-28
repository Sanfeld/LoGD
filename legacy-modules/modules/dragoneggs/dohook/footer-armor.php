<?php
	if ($session['user']['dragonkills']>=legacy_get_module_setting("mindk")){
		if($op==""){
			legacy_addnav("Dragon Egg Research");
			if (legacy_get_module_setting("armorlodge")>0 && legacy_get_module_pref("armoraccess")==0) $lodge=1;
			else $lodge=0;
			if ($session['user']['dragonkills']<legacy_num(legacy_get_module_setting("armormin"))+legacy_num(legacy_get_module_setting("mindk"))) $min=1;
			else $min=0;
			if ($lodge==1 && $min==1) $c="`Q";
			elseif ($lodge==1) $c="`!";
			elseif ($min==1) $c="`^";
			else $c="`@";
			if (legacy_get_module_setting("armoropen")==1) $c="`&";
			legacy_addnav(array("%sSearch For Dragon Eggs",$c),"runmodule.php?module=dragoneggs&op=armor");
			if (legacy_get_module_pref("lantern")>0){
				output("`n`n`#Pegasus`5 also mentions that she would be interested in any antiques if you ever find any.");
				legacy_addnav("Antiques");
				legacy_addnav("Sell Antique Lantern","runmodule.php?module=dragoneggs&op=animal13");
			}
		}
	}
?>