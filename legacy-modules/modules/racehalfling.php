<?php

function racehalfling_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Halfling",
		"version"=>"1.0",
		"author"=>"Sneakabout",
		"category"=>"Races",
		"download"=>"Ask Nicely!",
		"settings"=>array(
			"Halfling Race Settings,title",
			"minedeathchance"=>"Percent chance for Halflings to die in the mine,range,0,100,1|5",
			"mindk"=>"How many DKs do you need before the race is available?,int|7",
		),
		"prefs"=>array(
			"Halfling Race Preferences,title",
			"sneakpotential"=>"Is this person good enough to become a Halfling?,bool|0",
		),
	);
	return $info;
}

function racehalfling_install(){
	if (!is_module_installed("racedwarf")) {
		output("Halflings only turn up in Dwarven caverns. You must install that race module.");
		return false;
	}
	module_addhook("creatureencounter");
	module_addhook("chooserace");
	module_addhook("setrace");
	module_addhook("newday");
	module_addhook("charstats");
	module_addhook("raceminedeath");
	module_addhook("header-dragon");
	module_addhook("pvpadjust");
	module_addhook("training-victory");
	return true;
}

function racehalfling_uninstall(){
	global $session;
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Halfling'";
	db_query($sql);
	if ($session['user']['race'] == 'Halfling')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racehalfling_dohook($hookname,$args){
	global $session,$resline;

	if (is_module_active("raceelf")) {
		$city = legacy_get_module_setting("villagename", "raceelf");
	} else {
		$city = getsetting("villagename", LOCATION_FIELDS);
	}
	$race = "Halfling";
	switch($hookname){
	case "pvpadjust":
		if ($args['race'] == $race) {
			$args['creaturedefense']= legacy_num($args['creaturedefense']) + legacy_num((1+floor(legacy_num($args['creaturelevel'])/5)));
		}
		break;
	case "raceminedeath":
		if ($session['user']['race'] == $race) {
			$args['chance'] = legacy_get_module_setting("minedeathchance");
			$args['racesave'] = "Though you are showered with dust, you nip out through your great speed.`n";
			$args['schema']="module-racehalfling";
		}
		break;
	case "creatureencounter":
		if ($session['user']['race']==$race){
			//get those folks who haven't manually chosen a race
			racehalfling_checkcity();
			$args['creaturegold']=round(legacy_num($args['creaturegold'])*1.3,0);
		}
		break;
	case "charstats":
		if ($session['user']['race']==$race){
			addcharstat("Vital Info");
			addcharstat("Race", legacy_translate_inline($race));
		}
		break;
	case "chooserace":
		if ($session['user']['dragonkills'] < legacy_get_module_setting("mindk")) break;
		if (!legacy_get_module_pref("sneakpotential")) break;
		output("<a href='newday.php?setrace=Halfling$resline'>In the cavern of %s</a>, many do not spot the sneaky Halflings who nip inbetween the busy dwarves. Smaller than even their dwarven cousins, this folk take pride in being faster, less aggressive and even better at finding gold than their close relatives.`n`n",$city, true);
		legacy_addnav("`#Halfling`0","newday.php?setrace=$race$resline");
		legacy_addnav("","newday.php?setrace=$race$resline");
		break;
	case "setrace":
		if ($session['user']['race']==$race){
			output("`@You shoulder your pack and start out to conquer the world, secure in the knowledge that your size makes you hard to hit. However, you'd prefer to do it without killing anyone.`n");
			output("Though small and less hardy, your sharp eyes catch even more gold than a dwarf's!`n");
			output("You know secrets of sneakcraft hidden from the other races!`n");
			$session['user']['specialty']="TS";
			if ($session['user']['maxhitpoints']>200) {
				$session['user']['maxhitpoints']= legacy_num($session['user']['maxhitpoints']) - legacy_num(5);
			} elseif ($session['user']['maxhitpoints']>150) {
				$session['user']['maxhitpoints']= legacy_num($session['user']['maxhitpoints']) - legacy_num(3);
			} elseif ($session['user']['maxhitpoints']>100) {
				$session['user']['maxhitpoints']= legacy_num($session['user']['maxhitpoints']) - legacy_num(2);
			}
			if (is_module_active("cities")) {
				legacy_set_module_pref("homecity",$city,"cities");
				if ($session['user']['age'] == 0)
					$session['user']['location']=$city;
			}
		}
		break;
	case "header-dragon":
		if ($session['user']['race'] == $race) {
			legacy_set_module_pref("sneakpotential",1);
			break;
		}
		if (legacy_get_module_pref("skill","specialtythiefskills")>20 && $session['user']['race']=="Dwarf") {
			legacy_set_module_pref("sneakpotential",1);
		} else {
			legacy_set_module_pref("sneakpotential",0);
		}
		break;
	case "newday":
		if ($session['user']['race']==$race){
			racehalfling_checkcity();
			apply_buff("racialbenefit",array(
				"name"=>"`#Halfling's Size`0",
				"defmod"=>"(<defense>?(1+((1+floor(<level>/5))/<defense>)):0)",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racehalfling",
				)
			);
			if ($session['user']['spirits']!=-6) {
				output("You remember that you don't like attacking people.....");
				$session['user']['playerfights']--;
			}
		}
		break;
	case "training-victory";
		if ($session['user']['race']==$race){
			output("`7You look up more tricks in your Halfling's Handbook!");
			$oldskill=$session['user']['specialty'];
			$session['user']['specialty']="TS";
			require_once("lib/increment_specialty.php");
			increment_specialty("`^");
			$session['user']['specialty']=$oldskill;
		}
		break;
	}

	return $args;
}

function racehalfling_checkcity(){
	global $session;
	$race="Halfling";
	if (is_module_active("racedwarf")) {
		$city = legacy_get_module_setting("villagename", "racedwarf");
	} else {
		$city = getsetting("villagename", LOCATION_FIELDS);
	}
	
	if ($session['user']['race']==$race && is_module_active("cities")){
		//if they're this race and their home city isn't right, set it up.
		if (legacy_get_module_pref("homecity","cities")!=$city){ //home city is wrong
			legacy_set_module_pref("homecity",$city,"cities");
		}
	}	
	return true;
}

function racehalfling_run(){
}
?>