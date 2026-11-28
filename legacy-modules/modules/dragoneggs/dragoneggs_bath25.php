<?php
function dragoneggs_bath25(){
	global $session;
	page_header("The Outhouse");
	output("`n`c`b`2The Outhouse`b`c`2`n");
	if ($op2=="no"){
		output("Who wants adventure anyway?");
		legacy_addnav("Return to the Outhouse","runmodule.php?module=outhouse");
		legacy_addnav("Return to the Forest","forest.php");
	}else{
		output("Well, this sounds like a good idea!");
		$dks=$session['user']['dragonkills'];
		if(legacy_get_module_setting("weaponsopen")==1 ||($dks>=legacy_num(legacy_get_module_setting("weaponsmin"))+legacy_num(legacy_get_module_setting("mindk")) && ((legacy_get_module_setting("weaponslodge")>0 && legacy_get_module_pref("weaponsaccess")>0) || legacy_get_module_setting("weaponslodge")==0))) legacy_addnav("Secret Passageway","runmodule.php?module=dragoneggs&op=weapons");
		else legacy_addnav("Secret Passageway","runmodule.php?module=dragoneggs&op=town");
		if (legacy_get_module_pref("researches")>=2) legacy_increment_module_pref("researches",-2);
		else legacy_increment_module_pref("researches",-1);
		debuglog("gained 1-2 research turns by leaving to research at the weapons shop or Capital Town Square while researching dragon eggs at the Outhouse.");
	}
}
?>