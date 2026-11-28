<?php
//addnews ready
// mail ready
// translator ready

function specialtywarriorskills_getmoduleinfo(){
	$info = array(
		"name" => "Specialty - Warrior Skills",
		"author" => "Daniel Cannon",
		"version" => "1.0",
		"download" => "http://www.dragonprime.net/users/hammerhead/specialtywarriorskills.zip",
		"category" => "Specialties",
		"prefs" => array(
			"Specialty - Warrior Skills User Prefs,title",
			"skill"=>"Skill points in Warrior Skills,int|0",
			"uses"=>"Uses of Warrior Skills allowed,int|0",
		),
	);
	return $info;
}

function specialtywarriorskills_install(){
	$sql = "DESCRIBE " . db_prefix("accounts");
	$result = db_query($sql);
	$specialty="DA";
	while($row = db_fetch_assoc($result)) {
		// Convert the user over
		if ($row['Field'] == "warriorskills") {
			debug("Migrating warriorskills field");
			$sql = "INSERT INTO " . db_prefix("module_userprefs") . " (modulename,setting,userid,value) SELECT 'specialtywarriorskills', 'skill', acctid, warriorskills FROM " . db_prefix("accounts");
			db_query($sql);
			debug("Dropping warriorskills field from accounts table");
			$sql = "ALTER TABLE " . db_prefix("accounts") . " DROP warriorskills";
			db_query($sql);
		} elseif ($row['Field']=="warriorskillsuses") {
			debug("Migrating warriorskills uses field");
			$sql = "INSERT INTO " . db_prefix("module_userprefs") . " (modulename,setting,userid,value) SELECT 'specialtywarrriorskills', 'uses', acctid, warriorskillsuses FROM " . db_prefix("accounts");
			db_query($sql);
			debug("Dropping warriorskillsuses field from accounts table");
			$sql = "ALTER TABLE " . db_prefix("accounts") . " DROP warriorskillsuses";
			db_query($sql);
		}
	}
	debug("Migrating Warriorskills Specialty");
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='$specialty' WHERE specialty='1'";
	db_query($sql);

	module_addhook("choose-specialty");
	module_addhook("set-specialty");
	module_addhook("fightnav-specialties");
	module_addhook("apply-specialties");
	module_addhook("newday");
	module_addhook("incrementspecialty");
	module_addhook("specialtynames");
	module_addhook("specialtymodules");
	module_addhook("specialtycolor");
	module_addhook("dragonkill");
	return true;
}

function specialtywarriorskills_uninstall(){
	// Reset the specialty of anyone who had this specialty so they get to
	// rechoose at new day
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='WS'";
	db_query($sql);
	return true;
}

function specialtywarriorskills_dohook($hookname,$args){
	global $session,$resline;

	$spec = "WS";
	$name = "Warrior Skills";
	$ccode = "`$";

	switch ($hookname) {
	case "dragonkill":
		legacy_set_module_pref("uses", 0);
		legacy_set_module_pref("skill", 0);
		break;
	case "choose-specialty":
		if ($session['user']['specialty'] == "" ||
				$session['user']['specialty'] == '0') {
			legacy_addnav("$ccode$name`0","newday.php?setspecialty=$spec$resline");
			$t1 = legacy_translate_inline("Killing a lot of nasty and venomous creatures.");
			$t2 = legacy_appoencode(legacy_translate_inline("$ccode$name`0"));
			legacy_rawoutput("<a href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
			legacy_addnav("","newday.php?setspecialty=$spec$resline");
		}
		break;
	case "set-specialty":
		if($session['user']['specialty'] == $spec) {
			page_header($name);
			output("`5Growing up, you recall killing many nasty and venomous creatures, insisting that they were plotting against you.");
			output("Your parents, concerned that you had taken to killing the creatures barehanded, bought you your very first pointy twig.");
			output("It wasn't until your teenage years that you began performing dark rituals with the creatures, disappearing into the forest for days on end, no one quite knowing where those sounds came from.");
		}
		break;
	case "specialtycolor":
		$args[$spec] = $ccode;
		break;
	case "specialtynames":
		$args[$spec] = legacy_translate_inline($name);
		break;
	case "specialtymodules":
		$args[$spec] = "specialtywarriorskills";
		break;
	case "incrementspecialty":
		if($session['user']['specialty'] == $spec) {
			$new = legacy_num(legacy_get_module_pref("skill")) + 1;
			legacy_set_module_pref("skill", $new);
			$c = $args['color'];
			output("`n%sYou gain a level in `&%s%s to `#%s%s!",
					$c, $name, $c, $new, $c);
			$x = legacy_num($new) % 3;
			if ($x == 0){
				output("`n`^You gain an extra use point!`n");
				legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) + 1);
			}else{
				if (3-legacy_num($x) == 1) {
					output("`n`^Only 1 more skill level until you gain an extra use point!`n");
				} else {
					output("`n`^Only %s more skill levels until you gain an extra use point!`n", (3-legacy_num($x)));
				}
			}
			output_notl("`0");
		}
		break;
	case "newday":
		$bonus = getsetting("specialtybonus", 1);
		if($session['user']['specialty'] == $spec) {
			if ($bonus == 2) {
				output("`n`2For being interested in %s%s`2, you receive `^1`2 extra `&%s%s`2 use for today.`n",$ccode, $name, $ccode, $name);
			} else {
				output("`n`2For being interested in %s%s`2, you receive `^%s`2 extra `&%s%s`2 uses for today.`n",$ccode, $name,$bonus, $ccode,$name);
			}
		}
		$amt = (int)(legacy_num(legacy_get_module_pref("skill")) / 3);
		if ($session['user']['specialty'] == $spec) $amt = legacy_num($amt) + legacy_num($bonus);
		legacy_set_module_pref("uses", $amt);
		break;
	case "fightnav-specialties":
		$uses = legacy_get_module_pref("uses");
		$script = $args['script'];
		if ($uses > 0) {
			legacy_addnav(array("$ccode$name (%s points)`0", $uses),"");
			legacy_addnav(array("$ccode &#149; Skeleton Crew`7 (%s)`0", 1), 
					$script."op=fight&skill=$spec&l=1", true);
		}
		if ($uses > 1) {
			legacy_addnav(array("$ccode &#149; Voodoo`7 (%s)`0", 2),
					$script."op=fight&skill=$spec&l=2",true);
		}
		if ($uses > 2) {
			legacy_addnav(array("$ccode &#149; Curse Spirit`7 (%s)`0", 3),
					$script."op=fight&skill=$spec&l=3",true);
		}
		if ($uses > 4) {
			legacy_addnav(array("$ccode &#149; Wither Soul`7 (%s)`0", 5),
					$script."op=fight&skill=$spec&l=5",true);
		}
		break;
	case "apply-specialties":
		$skill = httpget('skill');
		$l = httpget('l');
		if ($skill==$spec){
			if (legacy_get_module_pref("uses") >= $l){
				switch($l){
				case 1:
					apply_buff('da1',array(
						"startmsg"=>"`\$You call on the Gods of Klingdum, and huge metal blades claw at {badguy} from thin air.",
						"name"=>"`\$Metal Blades",
						"rounds"=>5,
						"wearoff"=>"Your huge metal blades vanish into thin air.",
						"minioncount"=>round(legacy_num($session['user']['level'])/3)+1,
						"maxbadguydamage"=>round(legacy_num($session['user']['level'])/2,0)+1,
						"effectmsg"=>"`)An blade hits {badguy}`) for `^{damage}`) damage.",
						"effectnodmgmsg"=>"`)An blade tries to hit {badguy}`) but `\$MISSES`)!",
						"schema"=>"specialtywarriorskills"
					));
					break;
				case 2:
					apply_buff('da2',array(
						"startmsg"=>"`\$You pull out a big shiny red button which has a picture of {badguy}'s face on it.",
						"effectmsg"=>"You press the red button and {badguy} gets hurt for `^{damage}`) points!",
						"minioncount"=>1,
						"maxbadguydamage"=>round(legacy_num($session['user']['attack'])*3,0),
						"minbadguydamage"=>round(legacy_num($session['user']['attack'])*1.5,0),
						"schema"=>"specialtywarriorskills"
					));
					break;
				case 3:
					apply_buff('da3',array(
						"startmsg"=>"`\$You go back in time and blow up {badguy}'s ancestors.",
						"name"=>"`\$Time Machine",
						"rounds"=>5,
						"wearoff"=>"Your enemy's family does not die as planned.",
						"badguydmgmod"=>0.5,
						"roundmsg"=>"{badguy} starts to fade and then reappears again, and deals only half damage.",
						"schema"=>"specialtywarriorskills"
					));
					break;
				case 5:
					apply_buff('da5',array(
						"startmsg"=>"`\$You remove from your pocket a mini marshmallow and flick it straight into {badguy}'s mouth and {badguy} begins to choke.",
						"name"=>"`\$Choking",
						"rounds"=>5,
						"wearoff"=>"Your victim vomits on the ground and the mini marshmallow flys out from it mouth.",
						"badguyatkmod"=>0,
						"badguydefmod"=>0,
						"roundmsg"=>"{badguy} claws at its throat, trying to breathe properly, and cannot attack or defend.",
						"schema"=>"specialtywarriorskills"
					));
					break;
				}
				legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) - legacy_num($l));
			}else{
				apply_buff('da0', array(
					"startmsg"=>"Exhausted, you try your darkest tactical manouvre, a staring contest.  {badguy} looks at you for a minute and finally blinks.  Eyes watering, it swings at you again.",
					"rounds"=>1,
					"schema"=>"specialtywarriorskills"
				));
			}
		}
		break;
	}
	return $args;
}

function specialtywarriorskills_run(){
}
?>