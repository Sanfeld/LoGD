<?php
$op = httpget('op');
if (is_module_active("jail") && $op=="talk"){
	if ($session['user']['dragonkills']>=legacy_get_module_setting("mindk","dragoneggs")){
		legacy_addnav("Apply to Become a Deputy","runmodule.php?module=djail&op=deputy");
		if (is_module_active("sheldon")) legacy_addnav("Read the Want Ads","runmodule.php?module=djail&op=wantads");
		$sql = "SELECT ".db_prefix("module_userprefs").".value, ".db_prefix("accounts").".name FROM " . db_prefix("module_userprefs") . "," . db_prefix("accounts") . " WHERE acctid = userid AND modulename = 'djail' AND setting = 'deputy' AND value > 0";
		$result = db_query($sql);
		$count = db_num_rows($result);
		if ($count>0){
			output("You notice the deputy list on the wall:`n`n`b`c`^Deputy List`c`b`0");
			for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
				output("`c`2- %s `2-`n`c",$row['name']);
			}
		}
	}
}
?>