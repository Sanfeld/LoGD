<?php
	if ($session['user']['gems'] >= legacy_get_module_setting("cost")){
$rename = legacy_get_module_setting("re");
			output("`3You can give your Squire a name.  It will cost you %s gold to rename your Squire later.`n",$rename);
                ///$names = array();
		///$squire = explode(",",get_module_setting("names"));
		///$i = e_rand(1,count($squire));
		///$name = $names[$i];
		///set_module_pref("name",$name);
		legacy_set_module_pref("active",1);
		legacy_set_module_pref("dead",0);
		legacy_set_module_pref("acc",e_rand(50,65));
		legacy_set_module_pref("user_showstats",1);
		legacy_set_module_pref("user_bio",1);
		output("`6Dycedarg fetches a Squire from the wall and returns.");
		output("\"`&This one shall serve you well.");
		output("The Squire bows and stands at your side.");
		$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num(legacy_num(legacy_get_module_setting("cost")));
legacy_addnav("Name Squire","runmodule.php?module=academy&op=train&type=rename");
	}else{
		output("`6Dycedarg snatches you from the scruff of the neck and tosses you to the ground.");
		output("\"`&One of the things that we teach here is honesty.... now get out!`6\"");
	}
?>



