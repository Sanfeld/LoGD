<?php
function dragoneggs_historical3(){
	global $session;
	$op = httpget("op");
	$op2 = httpget("op2");
	$op3 = httpget("op3");
	page_header("Hall of Fame");
	output("`c`b`^The Hall of Fame`b`c`@`n");
	if ($op2=="no"){
		output("You realize there's something suspicious about this fellow so you decline.");
		legacy_addnav("Return to Hall of Fame","hof.php");
		villagenav();
	}else{
		output("Well, this sounds like a nice adventure!");
		if ($op2=="yes1") legacy_addnav("Search The Library","runmodule.php?module=dragoneggs&op=library");
		else legacy_addnav(array("Search %s Square",getsetting("villagename", LOCATION_FIELDS)),"runmodule.php?module=dragoneggs&op=town");
		if (legacy_get_module_pref("researches")>=2) legacy_increment_module_pref("researches",-2);
		else legacy_increment_module_pref("researches",-1);
		debuglog("gained 1-2 research turns by leaving to research at the library or Capital Town Square while researching dragon eggs at the Hall of Fame.");
	}
}
?>