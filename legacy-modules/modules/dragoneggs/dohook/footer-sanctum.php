<?php
	if ($op=="" && legacy_get_module_pref("member","sanctum")>=0){
		legacy_addnav("Dragon Egg Research");
		legacy_addnav("`@Search the Inner Sanctum","runmodule.php?module=dragoneggs&op=sanctum");
		if (legacy_get_module_pref("quest1")==5){
			output("`n`n`n`n`7The finely dressed man congratulates you on completing the quest.");
			output("`n`nYou receive a `%gem`7 as a reward.");
			legacy_set_module_pref("quest1",0);
			$session['user']['gems']++;
			debuglog("gains a gem for completing a quest by searching for dragon eggs at the Inner Sanctum.");
		}
	}
?>