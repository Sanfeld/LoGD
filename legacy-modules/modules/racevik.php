<?php

function racevik_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Viking",
		"version"=>"1.0",
		"author"=>"`^Harry Balzitch",
		"category"=>"Races",
		"download"=>"http://dragonprime.net/users/Harry%20B/racevik.zip",
		"settings"=>array(
		"Viking Race Settings,title",
		"minedeathchance"=>"Percent chance for Vikings to die in the mine,range,0,10,1|40",
		"gemchance"=>"Percent chance for Vikings to find a gem on battle victory,range,10,100,1|10",
		"gemmessage"=>"Message to display when finding a gem|`&The Viking spies a `%gem`&!",
		"goldloss"=>"How much less gold (in percent) do the Vikings find?,range,0,10,1|15",
		"mindk"=>"How many DKs do you need before the race is available?,int|0",
		),
	);
	return $info;
}

function racevik_install(){

	module_addhook("chooserace");
	module_addhook("setrace");
	module_addhook("newday");
	module_addhook("raceminedeath");
	module_addhook("battle-victory");
	module_addhook("creatureencounter");
	module_addhook("pvpadjust");
	module_addhook("racenames");
	return true;
}

function racevik_uninstall(){
	global $session;
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Viking'";
	db_query($sql);
	if ($session['user']['race'] == 'Viking')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racevik_dohook($hookname,$args){
	global $session,$resline;

	if (is_module_active("racepirate")) {
	$city = legacy_get_module_setting("villagename", "racepirate");
	} else {
	$city = getsetting("villagename", LOCATION_FIELDS);
	}
	$race = "Viking";
	switch($hookname){
	case "racenames":
	$args[$race] = $race;
	break;
	case "pvpadjust":
	if ($args['race'] == $race) {
		$args['creaturedefense']= legacy_num($args['creaturedefense']) + legacy_num((2+floor(legacy_num($args['creaturelevel'])/5)));
		$args['creaturehealth']= legacy_num($args['creaturehealth']) - legacy_num( round(legacy_num($args['creaturehealth'])*.03, 0));
		}
		break;
	case "raceminedeath":
		if ($session['user']['race'] == $race) {
			$args['chance'] = legacy_get_module_setting("minedeathchance");
			$args['racesave'] = "Fortunately your Viking strength once again lets you escape.`n";
			$args['schema']="module-racevik";
		}
		break;
	case "chooserace":
		if ($session['user']['dragonkills'] < legacy_get_module_setting("mindk"))
			break;
		output("<a href='newday.php?setrace=Viking$resline'>From the shores of %s</a>, your race of `5Vikings`0, originally from the north land of Scandavia, traveled far to reach this land.  Your great strength and stature allows you to stand taller, stronger and be larger, something other races can only dream of.`n`n",$city, true);
		legacy_addnav("`5Viking`0","newday.php?setrace=$race$resline");
		legacy_addnav("","newday.php?setrace=$race$resline");
		break;
	case "setrace":
		if ($session['user']['race']==$race){
		output("`&As a Viking, you attack quickly and without hesitation with your mighty Battle Axe.`n");
		output("You gain extra defense!`n");
		output("Your keen eye for gems unusual for your race, but your childhood serving in your parents shops taught you to spot gems quickly.`n");
		output("You gain extra gems from forest fights, but you also gain less gold!");
		if (is_module_active("cities")) {
			if ($session['user']['dragonkills']==0 &&
			$session['user']['age']==0){
			legacy_set_module_setting("newest-$city",
				$session['user']['acctid'],"cities");
			}
			legacy_set_module_pref("homecity",$city,"cities");
			if ($session['user']['age'] == 0)
			$session['user']['location']=$city;
			}
		}
		break;
	case "battle-victory":
		if ($session['user']['race'] != $race) break;
		if ($args['type'] != "forest") break;
		if ($session['user']['level'] <=15 &&
			e_rand(1,100) <= legacy_get_module_setting("gemchance")) {
			output(legacy_get_module_setting("gemmessage")."`n`0");
			$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(1);
			debuglog("found a gem when slaying a monster, for being a Viking.");
		}
		break;

	case "creatureencounter":
		if ($session['user']['race']==$race){
			racevik_checkcity();
			$loss = (100 - legacy_num(legacy_get_module_setting("goldloss")))/100;
			$args['creaturegold']=round(legacy_num($args['creaturegold'])*legacy_num($loss),0);
		}
		break;
	case "newday":
		if ($session['user']['race']==$race){
			racevik_checkcity();
			apply_buff("racialbenefit",array(
				"name"=>"`5Viking Battle Axe`0",
				"defmod"=>"(<defense>?(1+((2+floor(<level>/5))/<defense>)):0)",
				"badguydmgmod"=>1.25,
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>100,
				"schema"=>"module-racevik",
				)
			);
		}
		break;
	}

	return $args;
}

function racevik_checkcity(){
	global $session;
	$race="Viking";
	if (is_module_active("racepirate")) {
		$city = legacy_get_module_setting("villagename", "racepirate");
	} else {
		$city = getsetting("villagename", LOCATION_FIELDS);
	}
	
	if ($session['user']['race']==$race && is_module_active("cities")){
		if (legacy_get_module_pref("homecity","cities")!=$city){
			legacy_set_module_pref("homecity",$city,"cities");
		}
	}	
	return true;
}

function racevik_run(){
}
?>