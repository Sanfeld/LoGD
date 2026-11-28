<?php
// City-Less Functionality adapted from racefelyne of core. Shares city with Amazons and Barbarians.

function racemagi_getmoduleinfo(){
    $info = array(
        "name"=>"Race - Magician",
        "version"=>"1.0",
        "author"=>"Chris Vorndran (raceamaz) and Jonathan Newton (racederyni), compiled by Iori",
        "category"=>"Races",
        "download"=>"",
        "settings"=>array(
            "Magician Race Settings,title",
            "minedeathchance"=>"Chance for Magician to die in the mine,range,0,100,1|25",
			"mindk"=>"How many DKs do you need before the race is available?,int|5",
			"ranchloc"=>"Where does Pandora appear,location|".getsetting("villagename", LOCATION_FIELDS)
        ),
        );
    return $info;
}

function racemagi_install(){
	module_addhook("chooserace");
	module_addhook("setrace");
	module_addhook("newday");
	module_addhook("racenames");
	module_addhook("raceminedeath");
	module_addhook("stablelocs");
	module_addhook("stabletext");
	module_addhook("village");
	return true;
}

function racemagi_uninstall(){
	global $session;
	$vname = getsetting("villagename", LOCATION_FIELDS);
	$gname = legacy_get_module_setting("villagename");
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
	db_query($sql);
	if ($session['user']['location'] == $gname)
		$session['user']['location'] = $vname;
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Magician'";
	db_query($sql);
	if ($session['user']['race'] == 'Magician')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racemagi_dohook($hookname,$args){
    //yeah, the $resline thing is a hack.  Sorry, not sure of a better way
    //to handle this.
    // It could be passed as a hook arg?
    global $session,$resline;
	if (is_module_active("racebarb")) {
		$city = legacy_get_module_setting("villagename", "racebarb");
	} else {
		$city = getsetting("villagename", LOCATION_FIELDS);
	}
    $race = "Magician";
    switch($hookname){
    case "raceminedeath":
        if ($session['user']['race'] == $race) {
            $args['chance'] = legacy_get_module_setting("minedeathchance");
            $args['racesave'] = "Fortunately your magical skill let you escape unscathed.`n";
        }
        break;
	case "racenames":
		$args[$race] = $race;
		break;
    case "chooserace":
		if ($session['user']['dragonkills'] < legacy_get_module_setting("mindk"))
			break;
        output("<a href='newday.php?setrace=Magician$resline'>Deep in the forest </a> `^in the city of %s, learning great tricks of magic and illusion.`n`n", $city, true);
        legacy_addnav("`#Magician`0","newday.php?setrace=Magician$resline");
        legacy_addnav("","newday.php?setrace=Magician$resline");
        break;
	case "newday":
		if ($session['user']['race']==$race){
			racemagi_checkcity();
			$args['turnstoday'] .= ", Race (magician): 1";
			$session['user']['turns']++;
			output("`n`&Because you are a Magician, you gain `^an extra`& forest fight for today!`n`0");
		}
		break;
    case "setrace":
        if ($session['user']['race']==$race){
		output("`&As a Magician, your skill in magic and illusion makes you quicker in combat.`n`^You gain an extra forest fight each day!");
            if (is_module_active("cities")) {
                if ($session['user']['dragonkills']==0 &&
                        $session['user']['age']==0){
                    //new farmthing, set them to wandering around this city.
                    legacy_set_module_setting("newest-$city",
                            $session['user']['acctid'],"cities");
                }
                legacy_set_module_pref("homecity",$city,"cities");
                $session['user']['location']=$city;
            }
        }
        break;
	case "village":
		if ($session['user']['location'] == legacy_get_module_setting("ranchloc")) {
			tlschema($args['schemas']['tavernnav']);
			legacy_addnav($args['tavernnav']);
			tlschema();
			legacy_addnav("P?`b`tPandora's Ranch`b","ranch.php");
		}
		break;
	case "stabletext":
		if ($session['user']['location'] != $city) break;
		$args['title'] = "Pandora's Ranch";
		$args['schemas']['title'] = "module-racemagi";
		$args['desc'] = "`6Just outside the outskirts of the village, you see a huge Ranch with a training area and riding range.  Many people from all across the land mingle as Pandora, a lovely Lady with an eye-catching smile, extols the virtues of each of the creatures in her care.  As you approach, Pandora smiles broadly, \"`^Ahh! how can I help you today, my %s?`6\" she asks in a lovely voice.";
		$args['schemas']['desc'] = "module-racemagi";
		$args['lad']="friend";
		$args['schemas']['lad'] = "module-racemagi";
		$args['lass']="friend";
		$args['schemas']['lass'] = "module-racemagi";
		$args['nosuchbeast']="`6\"`^I'm sorry, I don't stock any such animal.`6\", Pandora says apologetically.";
		$args['schemas']['nosuchbeast'] = "module-racederyni";
		$args['finebeast']=array(
			"`6\"`^Yes, yes, that's one of my finest beasts!`6\" says Pandora.`n`n",
			"`6\"`^Not even Dustin has a finer specimen than this!`6\" Pandora boasts.`n`n",
			"`6\"`^Doesn't this one have fine musculature?`6\" she asks.`n`n",
			"`6\"`^You'll not find a better trained creature in all the land!`6\" exclaims Pandora.`n`n",
			"`6\"`^And a bargain this one'd be at twice the price!`6\" booms Pandora.`n`n",
			);
		$args['schemas']['finebeast'] = "module-racemagi";
		$args['toolittle']="`6Pandora looks over the gold and gems you offer and turns up her nose, \"`^Obviously you misheard my price.  This %s will cost you `&%s `^gold  and `%%s`^ gems and not a penny less.`6\"";
		$args['schemas']['toolittle'] = "module-racemagi";
		$args['replacemount']="`6Patting %s`6 on the rump, you hand the reins as well as the money for your new creature, and Pandora hands you the reins of a `&%s`6.";
		$args['schemas']['replacemount'] = "module-racemagi";
		$args['newmount']="`6You hand over the money for your new creature, and Pandora hands you the reins of a new `&%s`6.";
		$args['schemas']['newmount'] = "module-racemagi";
		$args['nofeed']="`6\"`^I'm terribly sorry %s, but I don't stock feed here.  I'm not a common stable after all!  Perhaps you should look elsewhere to feed your creature.`6\"";
		$args['schemas']['nofeed'] = "module-racemagi";
		$args['nothungry']="`&%s`6 picks briefly at the food and then ignores it.  Pandora, being honest, shakes her head and hands you back your gold.";
		$args['schemas']['nothungry'] = "module-racemagi";
		$args['halfhungry']="`&%s`6 dives into the provided food and gets through about half of it before stopping.  \"`^Well, %s wasn't as hungry as you thought.`6\" says Pandora as she hands you back all but %s gold.";
		$args['schemas']['halfhungry'] = "module-racemagi";
		$args['hungry']="`6%s`6 seems to inhale the food provided.  %s`6, the greedy creature that it is, then goes snuffling at Pandora's pockets for more food.`nPandora shakes her head in amusement and collects `&%s`6 gold from you.";
		$args['schemas']['hungry'] = "module-racemagi";
		$args['mountfull']="`n`6\"`^Well, %s, your %s`^ is full up now.  Come back tomorrow if it hungers again, and I'll be happy to sell you more.`6\" says Pandora with a genial smile.";
		$args['schemas']['mountfull'] = "module-racemagi";
		$args['nofeedgold']="`6\"`^I'm sorry, but that is just not enough money to pay for food here.`6\"  Pandora turns her back on you, and you lead %s away to find other places for feeding.";
		$args['schemas']['nofeedgold'] = "module-racemagi";
		$args['confirmsale']="`n`n`6Pandora eyes your mount up and down, checking it over carefully.  \"`^Are you quite sure you wish to part with this creature?`6\"";
		$args['schemas']['confirmsale'] = "module-racemagi";
		$args['mountsold']="`6With but a single tear, you hand over the reins to your %s`6 to Pandora's ranchhand.  The tear dries quickly, and the %s in hand helps you quickly overcome your sorrow.";
		$args['schemas']['mountsold'] = "module-racemagi";
		$args['offer']="`n`n`6Pandora strokes your creature's flank and offers you `&%s`6 gold and `%%s`6 gems for %s`6.";
		$args['schemas']['offer'] = "module-racemagi";
		break;
	case "stablelocs":
		tlschema("mounts");
		$args[$city]=sprintf_translate("The City of %s", $city);
		tlschema();
		break;
    }
    return $args;
}

function racemagi_checkcity(){
    global $session;
    $race="Magician";
    if (is_module_active("racebarb")) {
		$city = legacy_get_module_setting("villagename", "racebarb");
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

function racemagi_run(){
}
?>