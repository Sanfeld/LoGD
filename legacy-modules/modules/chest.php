<?php
require_once("lib/http.php");
require_once("lib/villagenav.php");
function chest_getmoduleinfo(){
	$info = array(
		"name"=>"Treasure Chest",
		"author"=>"Spider Inn cellar edited by the great `1k`)illin`1m`)achine - Kalisiin Modifications",
		"version"=>"1.6",
		"category"=>"Village",
		"download"=>"notavailable",
		"settings"=>array(
			"specialchance"=>"Chance for an event in the Chest,range,0,100,1|100",
			"chestmoves"=>"How many chest moves do users have per day?,int|7",
			"Treasure Chest Location,title",
   			"chestloc"=>"Where does the chest appear,location|".getsetting("villagename", LOCATION_FIELDS)
		),
		"prefs"=>array(
			"Chest User Preferences,title",
			"moves"=>"Chest moves left today,int|5",
		)
	);
	return $info;
}
function chest_install(){
	module_addhook("changesetting");
	module_addhook("village");
	module_addhook("newday");
	module_addeventhook("chest","return 100;");
	return true;
}
function chest_uninstall(){
	return true;
}
function chest_dohook($hookname, $args){
	global $session;
	switch($hookname){
	case "changesetting":
    if ($args['setting'] == "villagename") {
    if ($args['old'] == legacy_get_module_setting("chestloc")) {
       legacy_set_module_setting("chestloc", $args['new']);
       }
    }
    break;
  	case "village":
		if ($session['user']['location'] == legacy_get_module_setting("chestloc")) {
		tlschema($args['schemas']['marketnav']);
        legacy_addnav($args['marketnav']);
		tlschema();
        legacy_addnav("`VTreasure Cave","runmodule.php?module=chest&op=enter");
	}
    break;
	case "chest":
		legacy_addnav("Things to do");
		legacy_addnav("E?Open A Chest","runmodule.php?module=chest");
		break;
	case "newday":
		legacy_set_module_pref("moves",legacy_get_module_setting("chestmoves"));
		break;
	}
	return $args;
}
function chest_run(){
	global $session;
	require_once("lib/commentary.php");
	require_once("lib/events.php");
	require_once("lib/http.php");
	addcommentary();
	$op = httpget('op');
	page_header("Treasure Cave");
	$cm = legacy_get_module_pref("moves");
	if ($cm<1){
		output("`c`bTreasure Cave`b`c");
		output("You walk towards a cave full of treasure chests and hear voices behind you, spinning around you hear another sound in the other direction.  ");
		output("`4The voices shout, Get the hell out of here!`n`n");
		legacy_addnav("Return to the village","village.php");
	}
	elseif ($op=="search"){
		$cm--;
		legacy_set_module_pref("moves",$cm);
		output("`c`bTreasure Cave`b`c");
		output("You enter a cave full of treasure chests.  Feeling extra brave, you want to open the chests to find treasure or something interesting...`n`n");
		$skipchestdesc = handle_event("chest");
		if (module_events("chest", legacy_get_module_setting("specialchance", "chest")) != 0) {
			if (checknavs()) {
				page_footer();
			} else {
				$session['user']['specialinc'] = "";
				$session['user']['specialmisc'] = "";
				$skipchestdesc=true;
				$op = "";
				httpset("op", "");
			}
		}
		if ($cm>0){
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
		}
		legacy_addnav("Return to the village","village.php");
		if (!$skipchestdesc) {
			output("`&You find `@Lucky Charms.`n`n");
		}
		$cm = legacy_get_module_pref("moves");
		output("`0You have `6%s `0chest openings left today`n`n",$cm);
		module_display_events("chest", "runmodule.php?module=chest");
	}
	else{
		output("`c`bTreasure Cave`b`c");
		output("You walk into a dark room, taking a moment for your eyes to accustom themselves to the darkness you prepare to open hundreds of treasure chests...hoping for something...`n`n");
		$cm = legacy_get_module_pref("moves");
		output("You have `6%s `0chest openings left today`n`n",$cm);
		legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
		legacy_addnav("Return to the village","village.php");
	}
	page_footer();
}
function chest_runevent($type){
	global $session;
        $outcome = 21;
require_once("modules/lib/donator.php");
$donator=donator_test();
if ($donator == 1){
        $outcome = legacy_num($outcome) + legacy_num(9);
}else if($donator !=1){}
require_once("lib/buffs.php");
$has=has_buff("`^Felix Felicitas`0");
if ($has==true){
         $outcome = legacy_num($outcome) + legacy_num(10);
}else{}
	$move = e_rand(1,$outcome);
	switch($move){
		case 1:
			output("`%In the darkness `1Bluebeard the Pirate `%takes a bunch of your gold.`n`n");
			$sgold=$session['user']['gold'];
			$gold=round(legacy_num($session['user']['level'])*50*r_rand(0.9,1.1));
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($gold);
			if ($session['user']['gold']<0){
				$session['user']['gold']=0;
				output("`1Bluebeard the Pirate laughs, Bloody Pirates.`n`n");
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
				debuglog("lost " . $sgold . " gold while searching a chest");
			}
			else{
				output("You lose `^%s `%gold.`n`n",$gold);
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
				debuglog("lost " . $gold . " gold while searching a chest");
			}
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 2: case 22: case 31:
			output("`%You see a chest full of gold!`n`n");
			$gold=round(legacy_num($session['user']['level'])*500*r_rand(0.9,1.1));
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold);
			debuglog("found " . $gold . " gold in a chest");
			output("You find `^%s `%gold.`n`n",$gold);
			$cm = legacy_get_module_pref("moves");
			output("`%You have `6%s `%chest openings left today`n`n",$cm);
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 3:
			if ($session['user']['armordef']<150){
				$shield=$session['user']['armor'];
				output("`%You find an upgraded version of your %s!!`n`n",$shield);
				output("`%Your %s's power just increased by `@2`%!!`n`n",$shield);
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
				$session['user']['defense']= legacy_num($session['user']['defense']) + legacy_num(2);
				$session['user']['armordef']= legacy_num($session['user']['armordef']) + legacy_num(2);
				$session['user']['weaponvalue']= legacy_num($session['user']['weaponvalue']) + legacy_num(2000); 
			}
			else{
				output("`)You find Captain Jacks underwear.`n"); 
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
			}
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 4:
			if ($session['user']['weapondmg']<150){
				$sword=$session['user']['weapon'];
				output("`%You find an upgraded version of your %s!`n`n",$sword);
				output("`%Your %s's power just increased by `@2`%!!`n`n",$sword);
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
				$session['user']['attack']= legacy_num($session['user']['attack']) + legacy_num(2);
				$session['user']['weapondmg']= legacy_num($session['user']['weapondmg']) + legacy_num(2);
				$session['user']['weaponvalue']= legacy_num($session['user']['weaponvalue']) + legacy_num(2000);
			}
			else{
				output("`&You catch Kalisiin sneaking around wearing an eyepatch and dancing with a pirate!`n");
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
			}
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 5: case 23: case 32:
                        if ($session['user']['gems']>=4){
			output("`%You dig deeper into the chest.`n");
			output("Soon you see something shiny..You found 4 gems.`n`n");
			$cm = legacy_get_module_pref("moves");
			output("`%You have `6%s `%chest openings left today`n`n",$cm);
			$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(4);
			debuglog("found 4 gems in the chest");
}else{
                         output("`&You find an empty chest.`n");
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
}
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 6:
			output("`%You bump into another chest and your purse splits open.`n`n");
				if ($session['user']['gems']==0){
				$sgold=$session['user']['gold'];
				$gold=round(legacy_num($session['user']['level'])*50*r_rand(0.9,1.1));
				$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($gold);
				if ($session['user']['gold']<0){
					$session['user']['gold']=0;
					output("That sucks!`n`n");
					$cm = legacy_get_module_pref("moves");
					output("`%You have `6%s `%chest openings left today`n`n",$cm);
					debuglog("lost " . $sgold . " gold searching the chest");
				}
				else{
					output("You lose `^%s `%gold!`n`n",$gold);
					$cm = legacy_get_module_pref("moves");
					output("`%You have `6%s `%chest openings left today`n`n",$cm);
					debuglog("lost " . $gold . " gold searching the chest");
				}
			}
			else{
                                $oldgems = $session['user']['gems'];
                                        if($oldgems >=4){
				$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num(4);
				debuglog("lost 4 gem in the  pirates cellar");
				output("You lose 4 gems!`n`n");
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
                                         }else if($oldgems < 4){
                                         $session['user']['gems']==0;
            			         debuglog("lost %s gem in the  pirates cellar",$oldgems);
				         output("You lose %s gems!`n`n",$oldgems);
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
                                          }
			}
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 7: case 24: case 33:
			output("`2You see a chest full of `^gold!`n`n");
			$gold=round(legacy_num($session['user']['level'])*500*r_rand(0.9,1.1));
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold);
			debuglog("found " . $gold . " gold in a chest");
			output("You find `^%s `%gold.`n`n",$gold);
			$cm = legacy_get_module_pref("moves");
			output("`%You have `6%s `%chest openings left today`n`n",$cm);
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 8:
if($session['user']['hitpoints']>1){
			output("`7A pirate with a cutlass jumps out at you and it scares you half to death, you lose half of your hitpoints.`n`n");
			$hploss=round(legacy_num($session['user']['hitpoints'])*0.5);
			$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num($hploss);
			output("You lose `^%s `%hitpoints.`n`n",$hploss);
}else{
                        output("You find nothing.");
}
			$cm = legacy_get_module_pref("moves");
			output("`%You have `6%s `%chest openings left today`n`n",$cm);
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 9:
			if ($session['user']['weapondmg']<100){
				$sword=$session['user']['weapon'];
				output("`%You find an upgraded version of your %s!!`n`n",$sword);
				output("`%Your %s's power just increased by `@3`%!!`n`n",$sword);
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
				$session['user']['attack']= legacy_num($session['user']['attack']) + legacy_num(3);
				$session['user']['weapondmg']= legacy_num($session['user']['weapondmg']) + legacy_num(3);
				$session['user']['weaponvalue']= legacy_num($session['user']['weaponvalue']) + legacy_num(3000);
			}
			else{
				output("`&You find an empty chest.`n");
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
			}
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 10:
			if ($session['user']['armordef']<100){
				$shield=$session['user']['armor'];
				output("`%You find an upgraded version of your %s!!`n`n",$shield);
				output("`%Your %s's power just increased by `@3`%!!`n`n",$shield);
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
				$session['user']['defense']= legacy_num($session['user']['defense']) + legacy_num(3);
				$session['user']['armordef']= legacy_num($session['user']['armordef']) + legacy_num(3);
				$session['user']['weaponvalue']= legacy_num($session['user']['weaponvalue']) + legacy_num(3000); 
			}
			else{
				output("`7You find absolutely nothing.`n"); 
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
			}
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 11: case 25: case 34:
                        if ($session['user']['gems']>=3){
			output("`%You dig deeper into the chest.`n");
			output("Soon you see something shiny..You found 3 gems.`n`n");
			$cm = legacy_get_module_pref("moves");
			output("You have `6%s `%chest openings left today`n`n",$cm);
			$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(3);
			debuglog("found 3 gems in the chest");
}else{
                        output("`&You find Captain Jack's underwear!!`n");
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
}    
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 12:
			output("`%You bump into another chest and your purse rips open.`n");
			$cm = legacy_get_module_pref("moves");
			if ($session['user']['gems']==0){
				$sgold=$session['user']['gold'];
				$gold=round(legacy_num($session['user']['level'])*50*r_rand(0.9,1.1));
				$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($gold);
				if ($session['user']['gold']<0){
					$session['user']['gold']=0;
					output("`1Bluebeard`& just robbed your ass, that sucks!`n`n");
					$cm = legacy_get_module_pref("moves");
					output("`%You have `6%s `%chest openings left today`n`n",$cm);
					debuglog("lost " . $sgold . " gold while searching the chest");
				}
				else{
					output("You lose `^%s `%gold!`n`n",$gold);
					$cm = legacy_get_module_pref("moves");
					output("`%You have `6%s `%chest openings left today`n`n",$cm);
					debuglog("lost " . $gold . " gold while searching the chest");
				}
			}
			else{
                                $oldgems = $session['user']['gems'];
                                        if($oldgems >=3){
				$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num(3);
				debuglog("lost 3 gem while searching the chest");
				output("You lose 3 gems!`n`n");
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
			}else if($oldgems < 3){
                                         $session['user']['gems']==0;
            			         debuglog("lost %s gem in the  pirates cellar",$oldgems);
				         output("You lose %s gems!`n`n",$oldgems);
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
                                          }
			}
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 13: case 26: case 35:
			output("`%You open the chest and find some gold.`n`n");
			$gold=round(legacy_num($session['user']['level'])*50*r_rand(0.9,1.1));
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold);
			debuglog("found " . $gold . " gold in the chest");
			output("You find `^%s `%gold.`n`n",$gold);
			$cm = legacy_get_module_pref("moves");
			output("`%You have `6%s `%chest openings left today`n`n",$cm);
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 14: case 27: case 36:
                        if ($session['user']['gems']>=5){
			output("`%You dig deeper into the chest.`n");
			output("Soon you see something shiny..You found 5 gems.`n`n");
			$cm = legacy_get_module_pref("moves");
			output("`%You have `6%s `%chest openings left today`n`n",$cm);
			$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(5);
			debuglog("found 5 gems in the chest");
}else{
                        output("`&You find Captain Jack's underwear!!`n");
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
}
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 15:
			output("`%You bump into another chest and your purse rips open!`n");
			if ($session['user']['gems']==0){
				$sgold=$session['user']['gold'];
				$gold=round(legacy_num($session['user']['level'])*50*r_rand(0.9,1.1));
				$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($gold);
				if ($session['user']['gold']<0){
					$session['user']['gold']=0;
					output("You lost it all, that sucks!`n`n");
					$cm = legacy_get_module_pref("moves");
					output("`%You have `6%s `%chest openings left today`n`n",$cm);
					debuglog("lost " . $sgold . " gold searching the chest");
				}
				else{
					output("You lose `^%s `%gold!`n`n",$gold);
					$cm = legacy_get_module_pref("moves");
					output("`%You have `6%s `%chest openings left today`n`n",$cm);
					debuglog("lost " . $gold . " gold searching the chest");
				}
			}
			else{
                                $oldgems = $session['user']['gems'];
                                        if($oldgems >=4){
				$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num(4);
				debuglog("lost 4 gem in the  pirates cellar");
				output("You lose 4 gems!`n`n");
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
                                         }else if($oldgems < 4){
                                         $session['user']['gems']==0;
            			         debuglog("lost %s gem in the  pirates cellar",$oldgems);
				         output("You lose %s gems!`n`n",$oldgems);
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
                                          }
			}
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 16: case 28: case 37:
			output("`%You find `^goooolllllddddd!  `%SCORE!!`n`n");
			$gold=round(legacy_num($session['user']['level'])*1500*r_rand(0.9,1.1));
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold);
			debuglog("found " . $gold . " gold in a chest");
			output("You find `^%s `%gold.`n`n",$gold);
			$cm = legacy_get_module_pref("moves");
			output("`%You have `6%s `%chest openings left today`n`n",$cm);
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 17: case 29: case 38:
                        if ($session['user']['gems']>=6){
			output("`%You dig deeper into the chest.`n");
			output("Soon you see something shiny..You found 6 gems.`n`n");
			$cm = legacy_get_module_pref("moves");
			output("You have `6%s `%chest openings left today`n`n",$cm);
			$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(6);
			debuglog("found 6 gems in the chest");
}else{
                         output("`&You find an empty chest.`n");
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
}
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 18:
if($session['user']['hitpoints']>1){
			output("`%You notice `1Bluebeard `%in the corner and it scares you half to death.`n`n");
			$hploss=round(legacy_num($session['user']['hitpoints'])*0.2);
			$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num($hploss);
			output("You lose `^%s `%hitpoints.`n`n",$hploss);
}else{
                        output("You find nothing.");
}
			$cm = legacy_get_module_pref("moves");
			output("`%You have `6%s `%chest openings left today`n`n",$cm);
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 19:
			if ($session['user']['weapondmg']<250){
				$sword=$session['user']['weapon'];
				output("`%You find an upgraded version of your %s!!`n`n",$sword);
				output("`%Your %s's power just increased by `@5`%!!`n`n",$sword);
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
				$session['user']['attack']= legacy_num($session['user']['attack']) + legacy_num(5);
				$session['user']['weapondmg']= legacy_num($session['user']['weapondmg']) + legacy_num(5);
				$session['user']['weaponvalue']= legacy_num($session['user']['weaponvalue']) + legacy_num(5000);
			}
			else{
				output("You see Kalisiin and, thinking you are a hairy pirate, she kisses you!`n");
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
			}
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
		case 20:
			if ($session['user']['armordef']<250){
				$shield=$session['user']['armor'];
				output("You find an upgraded version of your %s!!`n`n",$shield);
				output("`%Your %s's power just increased by `@5`%!!`n`n",$shield);
				$cm = legacy_get_module_pref("moves");
				output("You have `6%s `%chest openings left today`n`n",$cm);
				$session['user']['defense']= legacy_num($session['user']['defense']) + legacy_num(5);
				$session['user']['armordef']= legacy_num($session['user']['armordef']) + legacy_num(5);
				$session['user']['weaponvalue']= legacy_num($session['user']['weaponvalue']) + legacy_num(5000); 
			}
			else{
				output("You see Kalisiin kissing a hairy pirate!`n"); 
				$cm = legacy_get_module_pref("moves");
				output("`%You have `6%s `%chest openings left today`n`n",$cm);
			}
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
                        break;
		case 39:
			output("`%You find `^goooolllllddddd!  `%SCORE!!`n`n");
                        output("`QToday sure IS your lucky day!!`n`n");
			$gold=round(legacy_num($session['user']['level'])*2500*r_rand(0.9,1.1));
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold);
			debuglog("found " . $gold . " gold in a chest");
			output("You find `^%s `%gold.`n`n",$gold);
			$cm = legacy_get_module_pref("moves");
			output("`%You have `6%s `%chest openings left today`n`n",$cm);
			legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
			break;
                case 21: case 30: case 40:
require_once("modules/lib/itemhandler.php");
$item=(e_rand(1,100));
if ($item > 90) {
$prize = 54;
$prizename = "`@F`^i`@zz`^y L`@i`^f`@t`0";
}elseif ($item >82){
$prize = 33;
$prizename = "`QO`&r`)e `QVou`&ch`)er`0";
}elseif ($item >73){
$prize = 34;
$prizename = "`4L`6u`4m`6b`4e`6r `4Vou`6cher`0";
}elseif ($item >64){
$prize = 35;
$prizename = "`&S`)t`&o`)n`&e Vo`)uch`&er`0";
}elseif ($item >55){
$prize = 36;
$prizename = "`%Ruins `6Voucher";
}elseif ($item >46){
$prize = 37;
$prizename = "`#F`3i`#s`3h`#i`3n`#g V`3o`#u`3c`#h`3e`#r`0";
}elseif ($item >37){
$prize = 38;
$prizename = "`@A`\$pp`1l`&e `@Vo`\$uc`1he`&r`0";
}elseif ($item >28){
$prize = 43;
$prizename = "`^Lucky Dip `@Voucher`0";
}elseif ($item >19){
$prize = 44;
$prizename = "`%Jewel `^Voucher`0";
}elseif ($item >10){
$prize = 49;
$prizename = "`\$PVP Voucher`0";
}else{
$prize =50;
$prizename = "`qBread `4Voucher`0";
}
add_item($prize);
			output("You have found treasure indeed!`n");
                        output("`7In your hands is %s`7!",$prizename);
                        $cm = legacy_get_module_pref("moves");
				output("`n`%You have `6%s `%chest openings left today`n`n",$cm);
legacy_addnav("Open A Chest","runmodule.php?module=chest&op=search");
			legacy_addnav("Return to the village","village.php");
                        break;
	}
	page_footer();
}
?>
