<?php

function raceangel_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Angel",
		"version"=>"1.0",
		"author"=>"Shannon Brown(racecat) and Jigain To'lerean(raceangel),compiled by Iori",
		"category"=>"Races",
		"download"=>"",
		"settings"=>array(
			"Angel Race Settings,title",
			"minedeathchance"=>"Percent chance for Angels to die in the mine,range,0,100,1|80",
			"mindk"=>"How many DKs do you need before the race is available?,int|18",
		),
	);
	return $info;
}

function raceangel_install(){
	// The Angels share the city with celestials, so..
	if (!is_module_installed("racecelestial")) {
		output("The Angel only choose to live with Celestials.   You must install that race module.");
		return false;
	}
	module_addhook("chooserace");
	module_addhook("setrace");
	module_addhook("newday");
	module_addhook("raceminedeath");
	module_addhook("pvpadjust");
	module_addhook("adjuststats");
	module_addhook("racenames");
	return true;
}

function raceangel_uninstall(){
	global $session;
	// Force anyone who was a Angel to rechoose race
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Angel'";
	db_query($sql);
	if ($session['user']['race'] == 'Angel')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function raceangel_dohook($hookname,$args){
	//yeah, the $resline thing is a hack.  Sorry, not sure of a better way
	//to handle this.
	// It could be passed as a hook arg?
	global $session,$resline;

	if (is_module_active("racecelestial")) {
		$city = legacy_get_module_setting("villagename", "racecelestial");
	} else {
		$city = getsetting("villagename", LOCATION_FIELDS);
	}
	$race = "Angel";
	$align=legacy_get_module_pref("alignment","alignment");
 	$evilalign=legacy_get_module_setting('evilalign','alignment');
 	$goodalign=legacy_get_module_setting('goodalign','alignment');
	switch($hookname){
	case "racenames":
		$args[$race] = $race;
		break;
	case "pvpadjust":
		if ($args['race'] == $race) {
			$args['creaturedefense']= legacy_num($args['creaturedefense']) + legacy_num((1+floor(legacy_num($args['creaturelevel'])/5)));
		}
		break;
	case"adjuststats":
		if ($args['race'] == $race) {
 			$args['defense'] = legacy_num($args['defense']) + legacy_num( (1+floor(legacy_num($args['level'])/5)));
		}
		break;
	case "raceminedeath":
		if ($session['user']['race'] == $race) {
			$args['chance'] = legacy_get_module_setting("minedeathchance");
		}
		break;
	case "chooserace":
 		if ($session['user']['dragonkills'] < legacy_get_module_setting("mindk")) break;
 		if ($align>$goodalign){
 			output("<a href='newday.php?setrace=$race$resline'>Originating from the sky,</a> the Angels walk among mortals, protecting them from all harm.`n`n", true);
 			legacy_addnav("`^Angel`0","newday.php?setrace=$race$resline");
 			legacy_addnav("","newday.php?setrace=$race$resline");
 		}
		break;
	case "setrace":
		if ($session['user']['race']==$race){ // it helps if you capitalize correctly
 			output("`^As an Angel, your faith protects you from the evil creatures in the forest!`n");
 			output("You gain extra defense!");
			if (is_module_active("cities")) {
				if ($session['user']['dragonkills']==0 &&
						$session['user']['age']==0){
					//new farmthing, set them to wandering around this city.
					legacy_set_module_setting("newest-$city",$session['user']['acctid'],"cities");
				}
				legacy_set_module_pref("homecity",$city,"cities");
				if ($session['user']['age'] == 0)
					$session['user']['location']=$city;
			}
		}
		break;
	case "newday":
 		if ($session['user']['race']==$race){
 			raceangel_checkcity();
 			apply_buff("racialbenefit",array(
 				"name"=>"`@Angelic Faith`0",
 				"defmod"=>"(<defense>?(1+((1+floor(<level>/5))/<defense>)):0)",
 				"allowinpvp"=>1,
 				"allowintrain"=>1,
 				"rounds"=>-1,
 				"schema"=>"module-raceangel",
 				)
 			);
 		}
		break;
	}

	return $args;
}

function raceangel_checkcity(){
	global $session;
	$race="Angel";
	if (is_module_active("racecelestial")) {
		$city = legacy_get_module_setting("villagename", "racecelestial");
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

function raceangel_run(){
}
?>
