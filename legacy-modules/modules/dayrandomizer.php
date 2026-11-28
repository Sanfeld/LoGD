<?php
function dayrandomizer_getmoduleinfo(){
	$info = array(
		"name"=>"Day Randomizer",
		"author"=>"DaveS",
		"version"=>"1.0",
		"category"=>"Administrative",
		"settings"=>array(
			"Day Randomizer,title",
			"shortday"=>"Most Number of days per day?,range,1,12|4",
			"longday"=>"Fewest Number of days per day?,range,1,12|4",
			"random"=>"Chance of day being randomized?,enum,100,Never,20,Very Rare,10,Rare,4,Common,2,Very Common,1,Always|4",
			"standardday"=>"Usual Number of days per day?,range,1,12|4",
		),
	);
	return $info;
}
function dayrandomizer_install(){
	module_addhook("newday-runonce");
	module_addhook("newday");
	return true;
}
function dayrandomizer_uninstall(){
	return true;
}
function dayrandomizer_dohook($hookname, $args){
	global $session;
	switch($hookname){
		case "newday-runonce":
			$chance=0;
			if (legacy_get_module_setting("random")<100) $chance=e_rand(1,legacy_get_module_setting("random"));
			if ($chance==1){
				$daysperday=e_rand(legacy_get_module_setting("shortday"),legacy_get_module_setting("longday"));
				savesetting("daysperday",$daysperday);
			}else savesetting("daysperday",legacy_get_module_setting("standardday"));
		break;
	}
	return $args;
}
function dayrandomizer_run(){
}
?>