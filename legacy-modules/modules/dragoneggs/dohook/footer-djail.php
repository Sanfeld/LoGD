<?php
	if ($session['user']['dragonkills']>=legacy_get_module_setting("mindk")){
		if ($op=="" && legacy_get_module_pref("injail","djail")==0){
			legacy_addnav("Dragon Egg Research");
			if (legacy_get_module_setting("policelodge")>0 && legacy_get_module_pref("policeaccess")==0) $lodge=1;
			else $lodge=0;
			if ($session['user']['dragonkills']<legacy_num(legacy_get_module_setting("policemin"))+legacy_num(legacy_get_module_setting("mindk"))) $min=1;
			else $min=0;
			if ($lodge==1 && $min==1) $c="`Q";
			elseif ($lodge==1) $c="`!";
			elseif ($min==1) $c="`^";
			else $c="`@";
			if (legacy_get_module_setting("policeopen")==1) $c="`&";
			legacy_addnav(array("%sSearch the Jail",$c),"runmodule.php?module=dragoneggs&op=police");
			if (legacy_get_module_pref("quest1")==1 && legacy_get_module_pref("injail","djail")==0) legacy_increment_module_pref("quest1",1);
		}
	}
?>