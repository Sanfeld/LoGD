<?php
// translator ready
// addnews ready
// mail ready

function raceninjac_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Ninja (city)",
		"version"=>"1.02",
		"author"=>"Killnmachine",
		"category"=>"Races",
		"download"=>"http://dragonprime.net/users/Enhas/racebyrdc.txt",
		"settings"=>array(
			"Ninja Race Settings,title",
                  "villagename"=>"Name for the Ninja city|Ancient Japan",
			"minedeathchance"=>"Percent chance for Ninjas to die in the mine,range,0,100,1|50",
			"mindk"=>"How many DKs do you need before the race is available?,int|5",
                  "tributecost"=>"Cost to pay tribute to your master (multiplied by level),int|5",
                  "maxtribute"=>"Maximum number of times a player can pay tribute each day,range,1,10,1|3",
		),
            "prefs"=>array(
			"Ninja Race Preferences,title",
                  "tributetoday"=>"Number of times player has paid tribute today,int|0",
		)
	);
	return $info;
}

function raceninjac_install(){
	module_addhook("chooserace");
	module_addhook("setrace");
	module_addhook("villagetext");
	module_addhook("travel");
	module_addhook("village");
	module_addhook("validlocation");
	module_addhook("validforestloc");
	module_addhook("moderate");
	module_addhook("changesetting");
	module_addhook("raceminedeath");
	module_addhook("racenames");
      module_addhook("pvpadjust");
      module_addhook("adjuststats");
      module_addhook("battle-victory");
	module_addhook("battle-defeat");
      module_addhook("newday");
	return true;
}

function raceninjac_uninstall(){
	global $session;
	$vname = getsetting("villagename", LOCATION_FIELDS);
	$gname = legacy_get_module_setting("villagename");
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
	db_query($sql);
	if ($session['user']['location'] == $gname)
		$session['user']['location'] = $vname;
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Ninja'";
	db_query($sql);
	if ($session['user']['race'] == 'Ninja')
		$session['user']['race'] = RACE_UNKNOWN;
	
	return true;
}

function raceninjac_dohook($hookname,$args){
	global $session,$resline;
	$city = legacy_get_module_setting("villagename");
	$race = "Ninja";
	switch($hookname){
	case "racenames":
		$args[$race] = $race;
		break;
	
      case "pvpadjust":
            if ($args['race'] == $race) {
			apply_buff("targetracialbenefit",array(
				"name"=>"",
				"minioncount"=>1,
				"minbadguydamage"=>3,
				"maxbadguydamage"=>8,
				"effectmsg"=>"`Q{badguy}`Q's `4Hawk`Q swoops down and attacks you for `\${damage}`Q damage!",
				"allowinpvp"=>1,
				"rounds"=>-1,
				"schema"=>"module-raceninjac",
				)
                        );
                        $args['creaturedefense']= legacy_num($args['creaturedefense']) - legacy_num((legacy_num($args['creaturedefense'])*.15));
                        $args['creatureattack']= legacy_num($args['creatureattack']) + legacy_num((legacy_num($args['creatureattack'])*.2));
                        $args['creaturehealth']= legacy_num($args['creaturehealth']) - legacy_num( round(legacy_num($args['creaturehealth'])*.1, 0));
		}
		break;
      case "adjuststats":
		if ($args['race'] == $race) {
			$args['defense'] = legacy_num($args['defense']) - legacy_num( (legacy_num($args['defense'])*.15));
			$args['attack'] = legacy_num($args['attack']) + legacy_num( (legacy_num($args['attack'])*.2));
                  $args['maxhitpoints'] = legacy_num($args['maxhitpoints']) - legacy_num( round(legacy_num($args['maxhitpoints'])*.1, 0));
		}
		break;
      case "battle-victory":
	case "battle-defeat":
		if ($args['type'] == 'pvp') {
			strip_buff("targetracialbenefit");
		}
		break;
	case "raceminedeath":
		if ($session['user']['race'] == $race) {
			$args['chance'] = legacy_get_module_setting("minedeathchance");
			$args['racesave'] = "Your keen Ninja senses allow you to escape unharmed!`n";
			$args['schema']="module-raceninjac";
		}
		break;
	case "changesetting":
		if ($args['setting'] == "villagename" && $args['module']=="raceninjac") {
			if ($session['user']['location'] == $args['old'])
				$session['user']['location'] = $args['new'];
			$sql = "UPDATE " . db_prefix("accounts") .
				" SET location='" . $args['new'] .
				"' WHERE location='" . $args['old'] . "'";
			db_query($sql);
			if (is_module_active("cities")) {
				$sql = "UPDATE " . db_prefix("module_userprefs") .
					" SET value='" . $args['new'] .
					"' WHERE modulename='cities' AND setting='homecity'" .
					"AND value='" . $args['old'] . "'";
				db_query($sql);
			}
		}
		break;
	case "chooserace":
		if ($session['user']['dragonkills'] < legacy_get_module_setting("mindk"))
			break;
		output("<a href='newday.php?setrace=Ninja$resline'>High in the city, %s</a>, your elite race of `QNinjas`0 have lived in harmony with nature for generations.  The threat of `@The Green Dragon`0 looms over your people.`n`n",$city, true);
		legacy_addnav("`QNinja`0","newday.php?setrace=$race$resline");
		legacy_addnav("","newday.php?setrace=$race$resline");
		break;
	case "setrace":
		if ($session['user']['race']==$race){
			output("`^As a `QNinja`^, you are more tuned in with your surroundings than other races.`n");
			output("Your childhood was spent learning Martial Arts and the Art of War!`n`n");
                  output("Having been raised in isolation you know the ways of the hunt. You gain extra attack!`n`n");
                  output("However, your body is stronger than some other races.  You have the will to overcome any obsticle!`");
			if (is_module_active("cities")) {
				if ($session['user']['dragonkills']==0 &&
						$session['user']['age']==0){
					//new farmthing, set them to wandering around this city.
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
      case "newday":
            legacy_set_module_pref("tributetoday",0);
		if ($session['user']['race']==$race){
			raceninjac_checkcity();
			apply_buff("racialbenefit",array(
				"name"=>"`1N`7injitsu`0",
				"minioncount"=>3,
				"minbadguydamage"=>1,
				"maxbadguydamage"=>3,
				"effectmsg"=>"`QYou use your `4Ninjitsu skills to attack {badguy}`Q for `^{damage}`Q damage!",
                        	"atkmod"=>1.2,
                        	"defmod"=>0.85,
				"allowinpvp"=>1,
				"rounds"=>-1,
				"schema"=>"module-raceninjac",
				)
			);
		}
		break;	
	case "villagetext":
		raceninjac_checkcity();
		if ($session['user']['location'] == $city){
			$args['text']=array("`Q`c`b%s, city of the Ninjas `b`c`n`QYou stand within %s's central square.  A statue of the ancient hero, `2Devil Hanzo`Q, stands proud and tall in front of you.  Gaurds ask you for your weapons and search you to make sure you have nothing concealed. Some people are chatting a bit down a street to the west of you, near the `2Ancient Temple`Q.  The houses and buildings are ancient but strong, and you admire the work that must have went into them.`n", $city, $city);
			$args['schemas']['text'] = "module-raceninjac";
			$args['clock']="`n`QA massive clock face, hanging on an ancient temple, tells you the current time in the realm is `2%s`Q.`n";
			$args['schemas']['clock'] = "module-raceninjac";
			if (is_module_active("calendar")) {
				$args['calendar'] = "`n`QA calendar cleverly hanging under the clock reads `2%s`Q, `2%s %s %s`Q.`n";
				$args['schemas']['calendar'] = "module-raceninjac";
			}
			$args['title']= array("The City of %s", $city);
			$args['schemas']['title'] = "module-raceninjac";
			$args['sayline']="`7moves in stealth and whispers";
			$args['schemas']['sayline'] = "module-raceninjac";
			$args['talk']="`n`QNear the `2Ancient Temple`Q, people talk:`n";
			$args['schemas']['talk'] = "module-raceninjac";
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
				$args['newest']="`n`QYou stand within the square, taking in the sights and sounds of Ancient Japan.";
			} else {
				$args['newest']="`n`QStanding within the square, taking in the sights is `2%s`Q.";
			}
			$args['schemas']['newest'] = "module-raceninjac";
			$args['gatenav']="Bakemonojutsu Alley";
			$args['schemas']['gatenav'] = "module-raceninjac";
			$args['fightnav']="Oyagoroshi Ave";
			$args['schemas']['fightnav'] = "module-raceninjac";
			$args['marketnav']="Shinobi Ho Blvd";
			$args['schemas']['marketnav'] = "module-raceninjac";
			$args['tavernnav']="Taisabaki Way";
			$args['schemas']['tavernnav'] = "module-raceninjac";
			$args['section']="village-$race";
		}
		break;
	case "village":
		if ($session['user']['location'] == $city) {
			tlschema($args['schemas']['tavernnav']);
			legacy_addnav($args['tavernnav']);
			tlschema();
			legacy_addnav("M?Ancient Temple","runmodule.php?module=raceninjac&op=temple");
		}
		break;
	}
	return $args;
}

function raceninjac_checkcity(){
	global $session;
	$race="Ninja";
	$city= legacy_get_module_setting("villagename");
	
	if ($session['user']['race']==$race && is_module_active("cities")){
		//if they're this race and their home city isn't right, set it up.
		if (legacy_get_module_pref("homecity","cities")!=$city){ //home city is wrong
			legacy_set_module_pref("homecity",$city,"cities");
		}
	}	
	return true;
}

function raceninjac_run(){
      global $session;
	$op = httpget("op");
      $tribute=legacy_get_module_setting("tributecost");
      $maxtribute=legacy_get_module_setting("maxtribute");
      $tributetoday=legacy_get_module_pref("tributetoday");
      $level = $session['user']['level'];
      $tributecost = (legacy_num($tribute) * legacy_num($level));
	if ($op=="temple"){
		require_once("lib/villagenav.php");
		page_header("Ancient Temple");
            if ($tributetoday >= $maxtribute) {
            output("`QA ninja greets you as you enter.  `6'`2Azan`6 has blessed you enough for today.  You would be wise to return tomorrow to pay more tribute, and to line my pockets with.. er, get out!' `Qhe says, and pushes you towards the exit.`0");
            villagenav();
            }elseif ($tributetoday < $maxtribute) {
		output("`QWalking into the tall, cold stone building that is an `2Ancient Temple`Q, you have an eerie feeling about this place.  ");
            output("Inside are more statues of the great `2Devil Hanzo `Q, and of other great warriors you recognize from childhood stories.  Stopping to admire one of them, you suddenly feel something tap your shoulder from behind!`n`n");
            output("You are ready to draw your `7%s`Q, but you notice that the person is just a harmless Ninja Master.`n`n", $session['user']['weapon']);
            output("`6'Welcome, warrior!  I am Rakan.'`Q he says. `6'Sorry to have startled you, but are you here to pay tribute to the mighty `2Devil Hanzo`6?'`Q he says.`n`n");
            output("`@'Pay tribute?'`Q you ask.`n`n");
            output("`QRakan nods.  `6'`2Devil Hanzo`6 was known to reward his followers, and the stronger warrior you are the better off you will be!  Now, feel free to look around.'`0");
            legacy_addnav(array("Pay %s gold",$tributecost),"runmodule.php?module=raceninjac&op=pay");
		villagenav();
            }
            }elseif ($op=="pay"){
            require_once("lib/villagenav.php");
            page_header("Ancient Temple");
            if ($session['user']['gold'] < $tributecost){
            output("`QYou search your pockets for some gold.  However, you do not find enough!`n`n");
            output("`QRakan reminds you that `2Devil Hanzo`Q only rewards the paying, and pushes you towards the exit.`n`n`0");
            villagenav();
            }elseif ($session['user']['gold'] >= $tributecost){
            villagenav();
            $session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($tributecost);
            $tributetoday++;
            legacy_set_module_pref("tributetoday",$tributetoday);
            output("`QYou place your gold in near an ancient statue.  Rakan chants a small prayer, and you feel a sudden surge of power enter your body!`n`n");
            output("`6'`2Devil Hanzo`6 has rewarded you!  Come back any time, I.. er, `2Devil Hanzo`6 could use the extra gold!'`Q Rakan says, guiding you to the exit.`n`n`0");
            $azanbuff = array(
				"name"=>"`2Devil Blessing`0",
				"rounds"=>(legacy_num($level) + 5),
				"wearoff"=>"`2Devil Hanzos blessing fades.  Perhaps you should pay tribute once more?",
				"atkmod"=>(1.05+(legacy_num($level) / 100)),
				"roundmsg"=>"`2Devils power is with you!",
				"schema"=>"module-raceninjac"
			      );
			      apply_buff("azanbuff",$azanbuff);
      }
      }
      page_footer();
}
?>

