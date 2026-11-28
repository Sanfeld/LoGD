<?php

function specialtygladiator_getmoduleinfo(){
	$info = array(
		"name" => "Specialty - Gladiator",
		"author" => "`!`bRolland`b`0 - based on Mystic Powers by Eric Stevens",
		"version" => "1.0",
		"download" => "http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1288",
		"category" => "Specialties",
		"prefs" => array(
		  "Specialty - Gladiator User Prefs,title",
		  "skill"=>"Skill points in Gladiator,int|0",
		  "uses"=>"Uses of Gladiator allowed,int|0",
		),
	);
	return $info;
}

function specialtygladiator_install(){
	$sql = "DESCRIBE " . db_prefix("accounts");
	$result = db_query($sql);
	$specialty="GL";
	while($row = db_fetch_assoc($result)) {
		if ($row['Field'] == "gladiator") {
			debug("Migrating gladiator field");
			$sql = "INSERT INTO " . db_prefix("module_userprefs") . " (modulename,setting,userid,value) SELECT 'specialtygladiator', 'skill', acctid, gladiator FROM " . db_prefix("accounts");
			db_query($sql);
			debug("Dropping gladiator field from accounts table");
			$sql = "ALTER TABLE " . db_prefix("accounts") . " DROP gladiator";
			db_query($sql);
		} elseif ($row['Field']=="gladiatoruses") {
			debug("Migrating gladiator uses field");
			$sql = "INSERT INTO " . db_prefix("module_userprefs") . " (modulename,setting,userid,value) SELECT 'specialtygladiator', 'uses', acctid, gladiatoruses FROM " . db_prefix("accounts");
			db_query($sql);
			debug("Dropping gladiatoruses field from accounts table");
			$sql = "ALTER TABLE " . db_prefix("accounts") . " DROP gladiatoruses";
			db_query($sql);
		}
	}
	debug("Migrating Gladiator Specialty");
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='$specialty' WHERE specialty='2'";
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

function specialtygladiator_uninstall(){
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='GL'";
	db_query($sql);
	return true;
}

function specialtygladiator_dohook($hookname,$args){
	global $session,$resline;

	$spec = "GL";
	$name = "Gladiator";
	$ccode = "`7";

	switch ($hookname) {
	case "dragonkill":
		legacy_set_module_pref("uses", 0);
		legacy_set_module_pref("skill", 0);
		break;
	case "choose-specialty":
		if ($session['user']['specialty'] == "" ||
				$session['user']['specialty'] == '0') {
			legacy_addnav("$ccode$name`0","newday.php?setspecialty=".$spec."$resline");
			$t1 = legacy_translate_inline("Courages, brave and mighty in battle.");
			$t2 = legacy_appoencode(legacy_translate_inline("$ccode$name`0"));
			legacy_rawoutput("<a href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
			legacy_addnav("","newday.php?setspecialty=$spec$resline");
		}
		break;
	case "set-specialty":
		if($session['user']['specialty'] == $spec) {
			page_header($name);
			output("`3Growing up, you spent your time wrestling, and watching gladiators in the arena.");
			output("You realized that this was your path.");
			output("Over time, you began to master the technique and skills required to be a gladiator.");
			output("You know you are a match for anyone in battle.");
		}
		break;
	case "specialtycolor":
		$args[$spec] = $ccode;
		break;
	case "specialtynames":
		$args[$spec] = legacy_translate_inline($name);
		break;
	case "specialtymodules":
		$args[$spec] = "specialtygladiator";
		break;
	case "incrementspecialty":
		if($session['user']['specialty'] == $spec) {
			$new = legacy_num(legacy_get_module_pref("skill")) + 1;
			legacy_set_module_pref("skill", $new);
			$name = legacy_translate_inline($name);
			$c = $args['color'];
			output("`n%sYou gain a level in `&%s%s to `#%s%s!",
					$c, $name, $c, $new, $c);
			$x = legacy_num($new) % 3;
			if ($x == 0){
				output("`n`^You gain an extra use point!`n");
				legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) + 1);
			}else{
				if (3-legacy_num($x) == 1) {
					output("`n`7Only 1 more skill level until you gain an extra use point!`n");
				} else {
					output("`n`7Only %s more skill levels until you gain an extra use point!`n", (3-legacy_num($x)));
				}
			}
			output_notl("`0");
		}
		break;
	case "newday":
		$bonus = getsetting("specialtybonus", 1);
		if($session['user']['specialty'] == $spec) {
			$name = legacy_translate_inline($name);
			if ($bonus == 1) {
				output("`n`7For being interested in %s%s`7, you receive `^1`7 extra `&%s%s`7 use for today.`n",$ccode,$name,$ccode,$name);
			} else {
				output("`n`7For being interested in %s%s`7, you receive `^%s`7 extra `&%s%s`7 uses for today.`n",$ccode,$name,$bonus,$ccode,$name);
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
			legacy_addnav(array("%s &#149; Gladiator Agility`7 (%s)`0", $ccode, 1),
			$script."op=fight&skill=$spec&l=1", true);
		}
		if ($uses > 1) {
			legacy_addnav(array("$ccode2 &#149; Courageous Rampage`7 (%s)`0", 2),
					$script."op=fight&skill=$spec&l=2",true);
		}
		if ($uses > 2) {
			legacy_addnav(array("$ccode2 &#149; Superhuman Strength`7 (%s)`0", 3),
					$script."op=fight&skill=$spec&l=3",true);
		}
		if ($uses > 4) {
			legacy_addnav(array("g?$ccode2 &#149; Godly Weapon`7 (%s)`0", 5),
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
					apply_buff('gl1', array(
						"startmsg"=>"`7You suddenly get a burst of energy, and feel as if you can dodge anything.",
						"name"=>"`7Gladiator Agility",
						"rounds"=>10,
						"wearoff"=>"You energy starts to fade, and you return to normal.",
						"roundmsg"=>"{badguy} slashes, swings and swipes at you, but you are easily able to dodge.",
						"badguyatkmod"=>0.9,
						"defmod"=>1.6,
						"schema"=>"specialtygladiator"
					));
					break;
				case 2:
					apply_buff('gl2', array(
						"startmsg"=>"`5Your heart turns to steel, you have no fear, you can defeat all.",
						"name"=>"`5Courageous Rampage",
						"rounds"=>10,
						"wearoff"=>"You return to normal, your rage wearing off.",
						"minioncount"=>1,
						"effectmsg"=>"You drill straight through {badguy}, not even flinching once.",
						"minbadguydamage"=>1,
						"maxbadguydamage"=>legacy_num($session['user']['level'])*3,
						"schema"=>"module-specialtygladiator"
					));
					break;
				case 3:
					apply_buff('gl3', array(
						"startmsg"=>"`3You feel your clothes tighten on your skin as your muscles expand.",
						"name"=>"`3Superhuman Strength",
						"rounds"=>5,
						"badguydefmod"=>e_rand(0.1,0.2,0.3),
						"wearoff"=>"Your muscles return to the normal size, and your strength returns to normal.",
						"roundmsg"=>"`3You punch {badguy} with your bear hands, sending them flying into a tree.",
						"schema"=>"specialtygladiator"
					));
					break;
				case 5:
					apply_buff('gl5', array(
						"startmsg"=>"`^Your {weapon} starts to glow, a magic aura surrounds it, this is clearly a gift from the Gods!",
						"name"=>"`6Godly Weapon",
						"rounds"=>5,
						"wearoff"=>"The glow surrounding your {weapon} fades, and the aura fades.",
						"damageshield"=>2,
						"effectmsg"=>"{badguy} recoils as lightning arcs out from your skin, hitting for `^{damage}`) damage.",
						"effectnodmg"=>"{badguy} is slightly injured by your {weapon}, but is still grinning at you.",
						"effectfailmsg"=>"{badguy} must have powers from the Gods, as your {weapon} fails to hurt them.",
						"schema"=>"module-specialtygladiator"
					));
					break;
				}
				legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) - legacy_num($l));
			}else{
				apply_buff('gl0', array(
					"startmsg"=>"You call upon the Gods for help, but you only get through to the answering machine.",
					"rounds"=>1,
					"schema"=>"module-specialtygladiator"
				));
			}
		}
		break;
	}
	return $args;
}

function specialtygladiator_run(){
}
?>
