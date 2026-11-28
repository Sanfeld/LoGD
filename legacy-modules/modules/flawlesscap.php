<?php 

function flawlesscap_getmoduleinfo(){
	$info = array(
		"name"=>"Flawless Fight Cap",
		"author"=>"<a href='http://www.sixf00t4.com' target=_new>Sixf00t4</a> - hints by XChrisX",
		"version"=>"20050909",
		"description"=>"Limits the number of flawless fight rewards",
		"category"=>"Forest",
		"download"=>"core_module",
		"description"=>"Caps turn rewards from flawless fights.",
		"settings"=>array(
			"maxflaw"=>"How many Flawless wins allowed per day?,int|5",	
		),
		"prefs"=>array(
			"flaw"=>"How many Flawless wins today?,int|0",
 			"flawless"=>"How many Flawless wins total?,int|0",               
			"dkflawless"=>"How many Flawless wins this DK?,int|0",
		),
	);
	return $info;
}

function flawlesscap_install(){
	module_addhook("battle-victory"); 
	module_addhook("newday"); 
        module_addhook("dragonkill");
	return true;
}

function flawlesscap_uninstall(){
	return true;
}

function flawlesscap_dohook($hookname, $args){
	
	switch($hookname) {
	case "battle-victory"; 
		if ($args['type'] == "forest" && $args['diddamage'] != 1) {
                        legacy_increment_module_pref("flawless",1,"flawlesscap");
                        legacy_increment_module_pref("dkflawless",1,"flawlesscap");
			//flawless fight
			if(legacy_get_module_pref("flaw","flawlesscap") >=
					legacy_get_module_setting("maxflaw","flawlesscap")){
				$args['denyflawless'] = "`nYou have already received the maximum flawless fight rewards for today.`n`n";
			}else{
				legacy_set_module_pref("flaw",legacy_num(legacy_get_module_pref("flaw","flawlesscap"))+1,"flawlesscap");
			}
		}
		break;
        case "dragonkill";
		legacy_set_module_pref("dkflawless",0,"flawlesscap");
		break;
	case "newday";	

////note, for donators, set the module pref to -5, affording donators an extra five flawless in a day...

require_once("modules/lib/donator.php");
$donator=donator_test();
if ($donator == 1){
		legacy_set_module_pref("flaw",-5,"flawlesscap");
}else if ($donator !=1){
		legacy_set_module_pref("flaw",0,"flawlesscap");
}
		break;
	}
	return $args;
}

function flawlesscap_run() {
}
?>
