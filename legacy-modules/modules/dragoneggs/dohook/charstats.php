<?php
	//modified slightly from backpack module by Webpixie
	global $session;
	if($session['user']['dragonkills']>=legacy_get_module_setting("mindk")){
		
		$left=legacy_num(legacy_get_module_setting("research"))-legacy_num(legacy_get_module_pref("researches"));
		if (!strstr($SCRIPT_NAME, "village")){
			$info="`b".$left."`b";
		}else{
			$vc=legacy_translate_inline(" `&`b[`^Info`&]`b");
			//$info="<a href='runmodule.php?module=dragoneggs&op=explain' onClick=\"".popup("runmodule.php?module=dragoneggs&op=explain").";return false;\" target='_blank' align='center' class=\"charinfo\" style=\"font-size:12px\">"."`^".$left.$vc."</a>";
			$info="<a href='runmodule.php?module=dragoneggs&op=explain'\">`^"."`b".$left."`b".$vc."</a>";
			legacy_addnav("","runmodule.php?module=dragoneggs&op=explain");
		}
	
		if (legacy_get_module_pref("retainer")==1) $ret=legacy_translate_inline("`bYes`b");
		elseif (legacy_get_module_pref("retainer")==2) $ret=legacy_translate_inline("`bPending`b");
		else $ret=legacy_translate_inline("`bNone`b");
		if (!strstr($SCRIPT_NAME, "village")){
			$info3=$ret;
		}else{
			$ret.=legacy_translate_inline(" `&`b[`^Info`&]`b");
			//$info3="<a href='runmodule.php?module=dragoneggs&op=retainer' onClick=\"".popup("runmodule.php?module=dragoneggs&op=retainer").";return false;\" target='_blank' align='center' class=\"charinfo\" style=\"font-size:12px\">"."`^".$ret."</a>";
			$info3="<a href='runmodule.php?module=dragoneggs&op=retainer'\">`^".$ret."</a>";
			//output("`^<a href=\"runmodule.php?module=oceanquest&op=docks&op2=hints\">.$ret.</a>",true);
			legacy_addnav("","runmodule.php?module=dragoneggs&op=retainer");
		}
		addcharstat("`rDragon Egg Info`0");
		addcharstat("Dragon Egg Searches",$info);
		addcharstat("Retainer",$info3);
	}
?>