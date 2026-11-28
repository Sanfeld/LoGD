<?php
	if ($session['user']['dragonkills']>=legacy_get_module_setting("mindk")){
		if ($op==""){
			legacy_addnav("Other");
			if (legacy_get_module_setting("animallodge")>0 && legacy_get_module_pref("animalaccess")==0) $lodge=1;
			else $lodge=0;
			if ($session['user']['dragonkills']<legacy_num(legacy_get_module_setting("animalmin"))+legacy_num(legacy_get_module_setting("mindk"))) $min=1;
			else $min=0;
			if ($lodge==1 && $min==1) $c="`Q";
			elseif ($lodge==1) $c="`!";
			elseif ($min==1) $c="`^";
			else $c="`@";
			if (legacy_get_module_setting("animalopen")==1) $c="`&";
  if ($session['user']['location'] == "Degolburg"){
			legacy_addnav(array("%sSearch For Dragon Eggs",$c),"runmodule.php?module=dragoneggs&op=animal");
}else {}
			if (legacy_get_module_pref("quest1")==3) legacy_increment_module_pref("quest1",1);
		}
	}
?>