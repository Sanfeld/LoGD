<?php
/*

This is part of a series of specialties I'm making to recreate the core D&D classes in LoGD.

-- Enderandrew


*/

function specialtycleric_getmoduleinfo(){
	$info = array(
		"name" => "Specialty - Cleric",
		"author" => "`!Enderandrew",
		"version" => "1.01",
		"download" => "http://dragonprime.net/users/enderwiggin/specialitycleric.zip",
		"category" => "Specialties",
		"description"=>"This will add a D&D inspired Cleric Specialty to the game.",
		"vertxtloc"=>"http://dragonprime.net/users/enderwiggin/",
		"prefs" => array(
			"Specialty - Cleric User Prefs,title",
			"skill"=>"Skill points in Cleric Spells,int|0",
			"uses"=>"Uses of Cleric Spells allowed,int|0",
		),
		"settings"=> array(
			"Specialty - Cleric Settings,title",
			"mindk"=>"How many DKs do you need before the specialty is available?,int|5",
			"cost"=>"How many points do you need before the specialty is available?,int|5",
			"costdonation"=>"Does donation points get deducted every time the specialty is chosen?,bool|0",
		),
	);
	return $info;
}

function specialtycleric_install(){
	$specialty="CL";
	module_addhook("apply-specialties");
	module_addhook("castlelib");
	module_addhook("castlelibbook");
	module_addhook("choose-specialty");
	module_addhook("dragonkill");
	module_addhook("fightnav-specialties");
	module_addhook("incrementspecialty");
	module_addhook("newday");
	module_addhook("pointsdesc");
	module_addhook("set-specialty");
	module_addhook("specialtycolor");
	module_addhook("specialtymodules");
	module_addhook("specialtynames");
	return true;
}

function specialtycleric_uninstall(){
	// Reset the specialty of anyone who had this specialty so they get to
	// rechoose at new day
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='CL'";
	db_query($sql);
	return true;
}

function specialtycleric_dohook($hookname,$afis){
	global $session,$resline;
	tlschema("fightnav");

	$spec = "CL";
	$name = "Cleric Spells";
	$ccode = "`L";
	$cost = legacy_get_module_setting("cost");
	$op69 = httpget('op69');

	switch ($hookname) {

	case "apply-specialties":
		$skill = httpget('skill');
		$l = httpget('l');
		if ($skill==$spec){
			if (legacy_get_module_pref("uses") >= $l){
				switch($l){
				case 1:
					apply_buff('cl1', array(
						"startmsg"=>"`LYou call upon your deity's powers and cast Cure Light Wounds.",
						"name"=>"`LCure Light Wounds",
						"rounds"=>5,
						"wearoff"=>"Your spell begins to wear off!",
						"regen"=>$session['user']['level'],
						"effectmsg"=>"You cast Cure Light Wounds and cure {damage} health.",
						"effectnodmgmsg"=>"You have no wounds to heal.",
						"schema"=>"specialtycleric"
					));
					break;
				case 2:
					apply_buff('cl2', array(
						"startmsg"=>"`LYou grip your holy symbol tight and outstretch a palm towards {badguy} as you cast Hold Person!",
						"name"=>"`LHold Person",
						"rounds"=>5,
						"wearoff"=>"{badguy} wriggles free of the spell's effects.",
						"badguyatkmod"=>0.4,
						"schema"=>"specialtycleric"
					));
					break;
				case 3:
					apply_buff('cl3', array(
						"startmsg"=>"`LYou shove your holy symbol in {badguy}'s face and blast them with divine fury as you cast Searing Light!",
						"name"=>"`LSearing Light",
						"rounds"=>5,
						"wearoff"=>"Your spiritual reserves are tapped.",
						"effectmsg"=>"`LBurning, divine light blasts {badguy} for {damage} damage.",
						"effectnodmgmsg"=>"`LYour beam of divine light blasts right past {badguy}, missing completely!",
						"atkmod"=>2.5,
						"schema"=>"specialtycleric"
					));
					break;
				case 5:
					apply_buff('cl5', array(
						"startmsg"=>"`LYour god shines down brightly on you, allowing you to heal the most serious of wounds.",
						"name"=>"`LRegeneration",
						"rounds"=>5,
						"wearoff"=>"You have stopped regenerating",
						"regen"=>round(legacy_num($session['user']['level'])*3.5),
						"effectmsg"=>"Divine strength fills you, healing {damage} health.",
						"effectnodmgmsg"=>"You have no wounds to regenerate.",
						"schema"=>"specialtycleric"
					));
					break;
				}
				legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) - legacy_num($l));
			}else{
				apply_buff('cl0', array(
					"startmsg"=>"`LYou reach for your holy symbol, but seem to have misplaced it.",
					"rounds"=>1,
					"schema"=>"specialtycleric"
				));
			}
		}
		break;

	/*case "castlelib":
		if ($op69 == 'cleric'){
			output("You sit down and open up the Ye Olde Bible.`n");
			output("You read for a while... in the time it takes you to read you use up`n");
			output("3 Turns.`n`n");
			output("You spend some quality time with the good book of your choosen deity, and they are,`n");
			output("quite pleased.  You learn more about your deity, and how to appease them.  You grow`n");
			output("in power as a Cleric, and your deity gives you a merit badge to boot!`n");
			$session['user']['turns']-=3;
			set_module_pref('skill',(get_module_pref('skill','specialtycleric') + 1),'specialtycleric');
			set_module_pref('uses', get_module_pref("uses",'specialtycleric') + 1,'specialtycleric');
			addnav("Continue","runmodule.php?module=lonnycastle&op=library");
			}
		break;*/

	/*case "castlelibbook":
		output("Ye Olde Bible. (3 Turns  Clerics Only)`n");
		if ($session['user']['specialty'] == "CL") {
		addnav("Read a Book");
		addnav("Ye Olde Bible","runmodule.php?module=lonnycastle&op=library&op69=cleric");
		} else {}
		break;*/

	case "choose-specialty":
		if ($session['user']['dragonkills']>=legacy_get_module_setting("mindk")) {
		$pointsavailable = $session['user']['donation'];
			if ($session['user']['specialty'] == "" ||
				$session['user']['specialty'] == '0') {
				if ($pointsavailable >= $cost){
				legacy_addnav("`b$ccode$name`b`0","newday.php?setspecialty=".$spec."$resline");
				$t1 = legacy_translate_inline("Going to Seminary school");
				$t2 = legacy_appoencode(legacy_translate_inline("$ccode$name`0"));
				legacy_rawoutput("<a href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
				legacy_addnav("","newday.php?setspecialty=$spec$resline");
				} else {}
			}
		}
		break;
		
	case "dragonkill":
		legacy_set_module_pref("uses", 0);
		legacy_set_module_pref("skill", 0);
		break;

	case "fightnav-specialties":
		$uses = legacy_get_module_pref("uses");
		$script = $afis['script'];
		if ($uses > 0) {
			legacy_addnav(array("%s%s (%s points)`0", $ccode, $name, $uses), "");
			legacy_addnav(array("%s &#149; Cure Light Wounds`7 (%s)`0", $ccode, 1), 
					$script."op=fight&skill=$spec&l=1", true);
		}
		if ($uses > 1) {
			legacy_addnav(array("%s &#149; Hold Person`7 (%s)`0", $ccode, 2),
					$script."op=fight&skill=$spec&l=2",true);
		}
		if ($uses > 2) {
			legacy_addnav(array("%s &#149; Searing Light`7 (%s)`0", $ccode, 3),
					$script."op=fight&skill=$spec&l=3",true);
		}
		if ($uses > 4) {
			legacy_addnav(array("%s &#149; Regenerate`7 (%s)`0", $ccode, 5),
					$script."op=fight&skill=$spec&l=5",true);
		}
		break;

	case "incrementspecialty":
		if($session['user']['specialty'] == $spec) {
			$new = legacy_num(legacy_get_module_pref("skill")) + 1;
			legacy_set_module_pref("skill", $new);
			$c = $afis['color'];
			output("`n%sYou gain a level in `&%s%s to `#%s%s!",
					$c, $name, $c, $new, $c);
			$x = legacy_num($new) % 3;
			if ($x == 0){
				output("`n`LYou gain an extra use point!`n");
				legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) + 1);
			}else{
				if (3-legacy_num($x) == 1) {
					output("`n`LOnly 1 more skill level until you gain an extra use point!`n");
				} else {
					output("`n`LOnly %s more skill levels until you gain an extra use point!`n", (3-legacy_num($x)));
				}
			}
			output_notl("`0");
		}
		break;

	case "newday":
		$bonus = getsetting("specialtybonus", 1);
		if($session['user']['specialty'] == $spec) {
			if ($bonus == 1) {
				output("`n`2For being interested in %s%s`2, you receive `^1`2 extra `&%s%s`2 use for today.`n",$ccode,$name,$ccode,$name);
			} else {
				output("`n`2For being interested in %s%s`2, you receive `^%s`2 extra `&%s%s`2 uses for today.`n",$ccode,$name,$bonus,$ccode,$name);
			}
		}
		$amt = (int)(legacy_num(legacy_get_module_pref("skill")) / 3);
		if ($session['user']['specialty'] == $spec) $amt++;
		legacy_set_module_pref("uses", $amt);
		break;

	/*case "pointsdesc":
		$cost = get_module_setting("cost");
		if ($cost > 0){
			$afis['count']++;
			$format = $afis['format'];
			$str = translate("The Cleric Specialty is availiable upon reaching %s Dragon Kills and %s points.");
			$str = sprintf($str, get_module_setting("mindk"),$cost);
		}
		output($format, $str, true);
		break;*/

	case "set-specialty":
		if($session['user']['specialty'] == $spec) {
			page_header($name);
			if (legacy_get_module_setting('costdonation') == 1) {
			$session['user']['donationspent'] = legacy_num($session['user']['donationspent']) + legacy_num($cost);
			}
			output("`LThese have been dark times to grow up as a child, what with `@Dragons`L running about and all. ");
			output("Many grabbed weapons, and trained themselves to defend themselves and others.  They often ");
			output("did so out of fear for their own life.  The `@Dragon`L is mighty, and many have fallen prey to ");
			output("the `@Dragon`L's power.  For those with no Faith, fear of death is quite natural.  You, well ");
			output("you were different.  Everyone could sense a certain internal strength about you.  You have ");
			output("Faith, and that Faith will not only guide you, but it will save this land from the `@Dragon`2.`n`n");
			output("Well, you were also a rotten kid that acted very naughty, so maybe you're trying to earn some ");
			output("brownie points with your deity now...`n`n");
		}
		break;

	case "specialtycolor":
		$afis[$spec] = $ccode;
		break;

	case "specialtymodules":
		$afis[$spec] = "specialtycleric";
		break;

	case "specialtynames":
		$pointsavailable = legacy_num($session['user']['donation']) - legacy_num($session['user']['donationspent']);
		if ($session['user']['superuser'] & SU_EDIT_USERS || $session['user']['dragonkills'] >= legacy_get_module_setting("mindk") || legacy_get_module_setting("cost") <= $pointsavailable){
			$afis[$spec] = legacy_translate_inline($name);
		}
		break;
	}
	return $afis;
}

function specialtycleric_run(){
}
?>