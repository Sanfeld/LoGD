<?php
	//modified from backpack module by Webpixie
	global $session,$SCRIPT_NAME;
	if($session['user']['dragonkills']>=legacy_get_module_setting("mindk","dragoneggs")){
		$rumors=legacy_get_module_pref("rumors");
		$array=array("","Blood Shortage","Failed Recruiting","Bank Solvency","Abandoned Animals","Impending Invasion","End of the World","Outhouse Dragon Egg","Vampire Capture","Dragon Sympathizer Rise");
		if (!strstr($SCRIPT_NAME, "village")){
			if ($rumors>0) $info2=$array[$rumors];
			else $info2=legacy_translate_inline("`bNone`b");
		}else{
			if ($rumors>0) $ab=$array[$rumors]." `&`b[`^Info`&`b]";
			else $ab=legacy_translate_inline("`bNone `&[`^Info`&]`b");
			//$info2="<a href='runmodule.php?module=rumors&op=rumors' onClick=\"".popup("runmodule.php?module=rumors&op=rumors").";return false;\" target='_blank' align='center' class=\"charinfo\" style=\"font-size:12px\">"."`^".$ab."</a>";
			$info2="<a href='runmodule.php?module=rumors&op=rumors'\">"."`^".$ab."</a>";
			legacy_addnav("","runmodule.php?module=rumors&op=rumors");
		}
		addcharstat("`rDragon Egg Info`0");
		addcharstat("Rumors",$info2);
	}
?>