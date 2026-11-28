<?php
// addnews ready
// mail ready
// translator ready

function skillbar_getmoduleinfo(){
	$info = array(
		"name"=>"Skill Bar",
		"version"=>"1.0",
		"author"=>"Christian Rutsch",
		"category"=>"Stat Display",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1141",
		"prefs"=>array(
			"Skill Bar Module Preferences,title",
			"max"=>"An array of all available specialties",
		)
		
	);
	return $info;
}

function skillbar_install(){
	module_addhook("charstats");
	module_addhook_priority("incrementspecialty", 1, "skillbar_dohook");
	module_addhook_priority("incrementspecialty", INT_MAX, "skillbar_dohook2");
	module_addhook_priority("newday", INT_MAX);
	return true;
}

function skillbar_uninstall(){
	return true;
}

function skillbar_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "newday":
			$max = array();
			$specialties = modulehook("specialtymodules", array());
			foreach($specialties as $spec => $name) {
				$max[$spec] = legacy_get_module_pref("uses", $name);
				$skills[$spec] = legacy_get_module_pref("skill", $name);
			}
			legacy_set_module_pref("max", serialize($max));
			legacy_set_module_pref("skills", serialize($skills));
			break;
		case "charstats":
		  $max = @unserialize(legacy_get_module_pref("max"));
		  $skills = @unserialize(legacy_get_module_pref("skills"));
		  $specialties = modulehook("specialtymodules", array());
		  $specialtynames = modulehook("specialtynames", array());
		  $specialtycolor = modulehook("specialtycolor", array());
		  foreach ($specialties as $spec=>$modulename) {
			  $name = $specialtynames[$spec];
			  $ccode = $specialtycolor[$spec];
			  $uses = legacy_get_module_pref("uses", $modulename);
			  if ($uses >= 1) {
global $SCRIPT_NAME;
if ($SCRIPT_NAME != "village.php" && $SCRIPT_NAME != "train.php"){
				  setcharstat("`^Magical Powers`0", $ccode.$name."`0", 
skillbar_bar($uses, $max[$spec]));
}
			  }else{}
		  }
		  break;
		case "incrementspecialty":
			global $tempuses;
			$tempuses = array();
			$specialties = modulehook("specialtymodules", array());
			foreach($specialties as $spec => $name) {
				$tempuses[$spec] = legacy_get_module_pref("uses", $name);
			}
			break;
	}
	return $args;
}

function skillbar_dohook2($hookname,$args){
	global $session;
	switch($hookname){
		case "incrementspecialty":
			global $tempuses;
			$max = @unserialize(legacy_get_module_pref("max"));
			$specialties = modulehook("specialtymodules", array());
			$change = false;
			foreach($specialties as $spec => $name) {
				$diff = legacy_num(legacy_get_module_pref("uses", $name)) - legacy_num($tempuses[$spec]);
				if ($diff > 0) {
					$max[$spec] = legacy_num($max[$spec]) + legacy_num( $diff);
					$change = true;
				}
			}
			if ($change) legacy_set_module_pref("max", serialize($max));
			break;
	}
	return $args;
}


function skillbar_bar($value, $max){
	$pct = round(legacy_num($value)/legacy_num($max)*100 ,0);
	$nonpct = 100 - legacy_num($pct);
	if ($pct > 60) {
		$color = "#00ff00";
		$ccode = "`@";
	} elseif ($pct > 25) {
		$color = "#ffff00";
		$ccode = "`^";
	} else {
		$color = "#ff0000";
		$ccode = "`$";
	}
	return "$value / $max <br /><table style='border: solid 1px #000000' bgcolor='#777777' cellpadding='0' cellspacing='0' width='70' height='5'><tr><td width='$pct%' bgcolor='$color'></td><td width='$nonpct%'></td></tr></table>";
}
?>
