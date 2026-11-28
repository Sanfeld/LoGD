<?php
	if ($session['user']['dragonkills']>=legacy_get_module_setting("mindk")){
		if($op==""){
			legacy_addnav("Dragon Egg Research");
			if (legacy_get_module_setting("banklodge")>0 && legacy_get_module_pref("bankaccess")==0) $lodge=1;
			else $lodge=0;
			if ($session['user']['dragonkills']<legacy_num(legacy_get_module_setting("bankmin"))+legacy_num(legacy_get_module_setting("mindk"))) $min=1;
			else $min=0;
			if ($lodge==1 && $min==1) $c="`Q";
			elseif ($lodge==1) $c="`!";
			elseif ($min==1) $c="`^";
			else $c="`@";
			if (legacy_get_module_setting("bankopen")==1) $c="`&";
			legacy_addnav(array("%sSearch Ye Olde Bank",$c),"runmodule.php?module=dragoneggs&op=bank");
			if (legacy_get_module_pref("quest2")==2){
				legacy_addnav("Gift Shop Quest");
				legacy_addnav("Deliver Gem","runmodule.php?module=dragoneggs&op=magic15&op2=2");
			}
		}
	}
?>