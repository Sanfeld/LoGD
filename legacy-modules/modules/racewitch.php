<?php
//From an idea by Caesar

function racewitch_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Witch + City",
		"version"=>"1.0",
		"author"=>"`b`!Rolland`b`^ - based on Troll by Eric Stevens",
		"category"=>"Races",
		"download"=>"",
		"settings"=>array(
			"Witch Settings,title",
			"villagename"=>"Name for the Witches village|Mageville",
			"mindk"=>"How many DKs do you need before the race is available?,int|0",
			"minedeathchance"=>"Chance for Witches to die in the mine,range,0,100,1|90",
		),
	);
	return $info;
}

function racewitch_install(){
	module_addhook("chooserace");
	module_addhook("setrace");
	module_addhook("newday");
	module_addhook("villagetext");
	module_addhook("travel");
	module_addhook("charstats");
	module_addhook("validlocation");
	module_addhook("validforestloc");
	module_addhook("moderate");
	module_addhook("changesetting");
	module_addhook("raceminedeath");
	module_addhook("pvpadjust");
	module_addhook("adjuststats");
	module_addhook("racenames");
	return true;
}

function racewitch_uninstall(){
	global $session;
	$vname = getsetting("villagename", LOCATION_FIELDS);
	$gname = legacy_get_module_setting("villagename");
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
	db_query($sql);
	if ($session['user']['location'] == $gname)
		$session['user']['location'] = $vname;
	// Force anyone who was a Witch to rechoose race
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Witch'";
	db_query($sql);
	if ($session['user']['race'] == 'Witch')
		$session['user']['race'] = RACE_UNKNOWN;

	return true;
}

function racewitch_dohook($hookname,$args){
	global $session,$resline;
	$city = legacy_get_module_setting("villagename");
	$race = "Witch";
	switch($hookname){
	case "racenames":
		$args[$race] = $race;
		break;
	case "pvpadjust":
		if ($args['race'] == $race) {
			$args['creatureattack']= legacy_num($args['creatureattack']) + legacy_num((1+floor(legacy_num($args['creaturelevel'])/5)));
		}
		break;
	case "adjuststats":
		if ($args['race'] == $race) {
			$args['attack']= legacy_num($args['attack']) + legacy_num((1+floor(legacy_num($args['level'])/5)));
		}
		break;
	case "raceminedeath":
		if ($session['user']['race'] == $race) {
			$args['chance'] = legacy_get_module_setting("minedeathchance");
		}
		break;
	case "changesetting":
		if ($args['setting'] == "villagename" && $args['module']=="racedaemon") {
			if ($session['user']['location'] == $args['old'])
				$session['user']['location'] = $args['new'];
			$sql = "UPDATE " . db_prefix("accounts") .
				" SET location='" . addslashes($args['new']) .
				"' WHERE location='" . addslashes($args['old']) . "'";
			db_query($sql);
			if (is_module_active("cities")) {
				$sql = "UPDATE " . db_prefix("module_userprefs") .
					" SET value='" . addslashes($args['new']) .
					"' WHERE modulename='cities' AND setting='homecity'" .
					"AND value='" . addslashes($args['old']) . "'";
				db_query($sql);
			}
		}
		break;
	case "charstats":
		if ($session['user']['race']==$race){
			addcharstat("Vital Info");
			addcharstat("Race", legacy_translate_inline($race));
		}
		break;
	case "chooserace":
	  if ($session['user']['dragonkills'] < legacy_get_module_setting("mindk"))
			    break;
		output("<a href='newday.php?setrace=$race$resline'>In the deep caves on %s</a>, your community of witches does dwell.",$city, true);
		legacy_addnav("`2Witch`0","newday.php?setrace=$race$resline");
		legacy_addnav("","newday.php?setrace=$race$resline");
		break;
	case "setrace":
		if ($session['user']['race']==$race){
			output("`2Witches `4are known for their magic, and powerful witchcraft.`n");
			output("`2You gain attack!`n");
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
	case "validforestloc":
	case "validlocation":
		if (is_module_active("cities"))
			$args[$city] = "village-$race";
		break;
	case "moderate":
		if (is_module_active("cities")) {
			tlschema("commentary");
			$args["village-$race"]=sprintf_translate("City of %s", $city);
			tlschema();
		}
		break;
	case "newday":
		if ($session['user']['race']==$race){
			racewitch_checkcity();
			apply_buff("racialbenefit",array(
				"name"=>"`2Powerful Magic`0",
	 			"atkmod"=>"(<attack>?(1+((1+floor(<level>/5))/<attack>)):0)",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racewitch",
				)
			);
		}
		break;
	case "travel":
		$capital = getsetting("villagename", LOCATION_FIELDS);
		$hotkey = substr($city, 0, 1);
		tlschema("module-cities");
		if ($session['user']['location']==$capital){
			legacy_addnav("Safer Travel");
			legacy_addnav(array("%s?Go to %s", $hotkey, $city),"runmodule.php?module=cities&op=travel&city=$city");
		}elseif ($session['user']['location']!=$city){
			legacy_addnav("More Dangerous Travel");
			legacy_addnav(array("%s?Go to %s", $hotkey, $city),"runmodule.php?module=cities&op=travel&city=$city&d=1");
		}
		if ($session['user']['superuser'] & SU_EDIT_USERS){
			legacy_addnav("Superuser");
			legacy_addnav(array("%s?Go to %s", $hotkey, $city),"runmodule.php?module=cities&op=travel&city=$city&su=1");
		}
		tlschema();
		break;	
	case "villagetext":
		racewitch_checkcity();
		if ($session['user']['location'] == $city){
			$args['text']=array("`@`b`c%s, Home of the Witches`c`b`n`2Where magic is the way of life, and cauldrons are fashionable. And bats and toads are common, these people are strange, but powerful beyong belief.`n`n  The magic in this city,  is like nowhere else,  but you wonder, is that a good thing?`n", $city);
			$args['schemas']['text'] = "module-racewitch";
			$args['clock']="`n`@A crystal ball reveals it is `2%s`@.`n";
			$args['schemas']['clock'] = "module-racewitch";
			if (is_module_active("calendar")) {
				$args['calendar'] = "`n`@A crystal ball reveals it is `2%1\$s`@, `2%3\$s %2\$s`@, `2%4\$s`@.`n";
				$args['schemas']['calendar'] = "module-racewitch";
			}
			$args['title']=array("The magic city of %s", $city);
			$args['schemas']['title'] = "module-racewitch";
			$args['sayline']="crackles";
			$args['schemas']['sayline'] = "module-racewitch";
			$args['talk']="`n`2Nearby some witches babble on about spells:`n";
			$args['schemas']['talk'] = "module-racewitch";
			$new = legacy_get_module_setting("newest-$city", "cities");
			if ($new != 0) {
				$sql =  "SELECT name FROM " . db_prefix("accounts") .
					" WHERE acctid='$new'";
				$result = db_query_cached($sql, "newest-$city");
				$row = db_fetch_assoc($result);
				$args['newestplayer'] = $row['name'];
				$args['newestid']=$new;
			} else {
				$args['newestplayer'] = $new;
				$args['newestid']="";
			}
			if ($new == $session['user']['acctid']) {
				$args['newest']="`n`2You look around and decide this place is litteraly magical.`n`n";
			} else {
				$args['newest']="`n`2The most novice of witches is `@%s`2.";
			}
			$args['schemas']['newest'] = "module-racewitch";
			$args['gatenav']="Magic Gates";
			$args['schemas']['gatenav'] = "module-racewitch";
			$args['fightnav']="Magic Forces";
			$args['schemas']['fightnav'] = "module-racewitch";
			$args['marketnav']="Shops";
			$args['schemas']['marketnav'] = "module-racewitch";
			$args['tavernnav']="Witches Corner";
			$args['schemas']['tavernnav'] = "module-racewitch";
			$args['infonav']="Info";
			$args['schemas']['infonav'] = "module-racewitch";
			$args['section']="village-$race";
		}
		break;
	}
	return $args;
}

function racewitch_checkcity(){
	global $session;
	$race="Witch";
	$city=legacy_get_module_setting("villagename");
	
	if ($session['user']['race']==$race && is_module_active("cities")){
		//if they're this race and their home city isn't right, set it up.
		if (legacy_get_module_pref("homecity","cities")!=$city){ //home city is wrong
			legacy_set_module_pref("homecity",$city,"cities");
		}
	}	
	return true;
}

function racewitch_run(){

}
?>
