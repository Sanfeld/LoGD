<?php
//addnews ready
// mail ready
// translator ready
/***************************************************************************/
/* Name: Specialty - Elementalist Skills                                   */
/* ver 1.5                                                                 */
/* Billie Kennedy => dannic06@gmail.com                                    */
/*                                                                         */
/* 12-18-04                                                                */
/*    Appearntly forgot the DK and cost checking.  Added code for that and */
/*    subtracting from the active balance of used donation points          */
/* 12-21-04                                                                */
/*    Added a book for the castle.                                         */
/* 12-27-04                                                                */
/*    Added hook for Skill shop - Sichae                                   */
/* 1-6-2005                                                                */
/*    Made changes to make translator ready                                */
/***************************************************************************/

function specialtyelementalistskills_getmoduleinfo(){
	$info = array(
		"name" => "Specialty - Elementalist Skills",
		"author" => "Billie Kennedy",
		"version" => "1.5",
		"download" => "http://dragonprime.net/users/Dannic/specialtyelementalistskills.zip",
		"category" => "Specialties",
		"settings"=> array(
			"Specialty - Elementalist Settings,title",
			"mindk"=>"How many DKs do you need before the specialty is available?,int|0",
			"cost"=>"How many points do you need before the specialty is available?,int|0",
			"costdonation"=>"Does donation points get deducted every time the specialty is chosen?,bool|0",
		),
		"prefs" => array(
			"Specialty - Elementalist Skills User Prefs,title",
			"skill"=>"Skill points in Elementalist Skills,int|0",
			"uses"=>"Uses of Elementalist Skills allowed,int|0",
		),
	);
	return $info;
}

function specialtyelementalistskills_install(){
	module_addhook("choose-specialty");
	module_addhook("set-specialty");
	module_addhook("fightnav-specialties");
	module_addhook("apply-specialties");
	module_addhook("newday");
	module_addhook("incrementspecialty");
	module_addhook("specialtynames");
	module_addhook("specialtycolor");
	module_addhook("dragonkill");
	module_addhook("castlelibbook");
	module_addhook("castlelib");
	module_addhook("specialtymodules");
	module_addhook("pointsdesc");
	return true;
}

function specialtyelementalistskills_uninstall(){
	// Reset the specialty of anyone who had this specialty so they get to
	// rechoose at new day
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='EL'";
	db_query($sql);
	return true;
}

function specialtyelementalistskills_dohook($hookname,$args){
	global $session,$resline;


	$spec = "EL";
	$name = "Elementalist Skills";
	$ccode = "`^";
	$cost = legacy_get_module_setting("cost");
	$op69 = httpget('op69');
	
	switch ($hookname) {
	/*case "castlelibbook":
		output("Scattered, Covered, Smothered and Burned book. (3 Turns)`n");
		addnav("Read a Book");
		addnav("Scattered, Covered, Smothered and Burned","runmodule.php?module=lonnycastle&op=library&op69=elemental");
		break;
	case "castlelib":
		if ($op69 == 'elemental'){
			output("You sit down and open up the Scattered, Covered, Smothered and Burned book.`n");
			output("You read for a while... in the time it takes you to read you use up`n");
			output("3 Turns.`n`n");
			output("You learn to scatter your enemies with the wind, cover them with water till they drown,`n");
			output("smother them with earth and light their butts on fire.  Sounds almost appetizing.`n");
			output("You now know a little more about your Elementalist skills than you knew before.`n");
			$session['user']['turns']-=3;
			set_module_pref('skill',(get_module_pref('skill','specialtyelementalistskills') + 3),'specialtyelementalistskills');
			set_module_pref('uses', get_module_pref("uses",'specialtyelementalistskills') + 1,'specialtyelementalistskills');
			addnav("Continue","runmodule.php?module=lonnycastle&op=library");
			}
		break;*/
	/*case "pointsdesc":
		$args['count']++;
		$format = $args['format'];
		$str = translate("The Elementalist Specialty is availiable upon reaching %s Dragon Kills and %s points.");
		$str = sprintf($str, get_module_setting("mindk"),
		get_module_setting("cost"));
		output($format, $str, true);
		break;*/
	case "dragonkill":
		legacy_set_module_pref("uses", 0);
		legacy_set_module_pref("skill", 0);
		break;
	case "choose-specialty":
		if ($session['user']['specialty'] == "" ||
				$session['user']['specialty'] == '0') {
			//$pointsavailable = $session['user']['donation'] - $session['user']['donationspent'];
			$pointsavailable = $session['user']['donation'];
			if ($session['user']['dragonkills'] < legacy_get_module_setting("mindk") || $cost > $pointsavailable)
				break;
				if ($session['user']['dragonkills'] >= legacy_get_module_setting("mindk") && $pointsavailable >= legacy_get_module_setting("cost")) {
			legacy_addnav("`b$ccode$name`b`0","newday.php?setspecialty=".$spec."$resline");
			$t1 = legacy_translate_inline("Playing with the different elemnts of the earth");
			$t2 = legacy_appoencode(legacy_translate_inline("$ccode$name`0"));
			legacy_rawoutput("<a href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
			legacy_addnav("","newday.php?setspecialty=$spec$resline");
			} else {}
		}
		break;
	case "set-specialty":
		if($session['user']['specialty'] == $spec) {
			page_header($name);
			if (legacy_get_module_setting('costdonation') == 1) {
			$session['user']['donationspent'] = legacy_num($session['user']['donationspent']) + legacy_num($cost);
			}
			output("`3Growing up, you remember diging holes in the ground, swimming, starting fires and trying to fly like a bird.");
			output("You learned the basics of the elements of the earth.  This stuff was really facinating.  Realizing that if you could just harness these elements you could use them as weapons.  Time to train.");
			output("Over time, you began to control the ground, you could shape water, create powerful gusts of wind and create fire where others couldn't.");
			output("To your delight, it could also be used as a weapon against your foes.");		}
		break;
	case "specialtycolor":
		$args[$spec] = $ccode;
		break;
	case "specialtynames":
		$args[$spec] = legacy_translate_inline($name);
		break;
	case "specialtymodules":
		$args[$spec] = "specialtyelementalistskills";
	    break;
	case "incrementspecialty":
		if($session['user']['specialty'] == $spec) {
			$new = legacy_num(legacy_get_module_pref("skill")) + 1;
			legacy_set_module_pref("skill", $new);
			$c = $args['color'];
			$name = legacy_translate_inline($name);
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
			$name = legacy_translate_inline($name);
			if ($bonus == 1) {
				output("`n`2For being interested in %s%s`2, you receive `^1`2 extra `&%s%s`2 use for today.`n",$ccode,$name,$ccode,$name);
			} else {
				output("`n`2For being interested in %s%s`2, you receive `^%s`2 extra `&%s%s`2 uses for today.`n",$ccode,$name,$bonus,$ccode,$name);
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
			legacy_addnav(array("$ccode &#149; Air Elemental`7 (%s)`0", 1), 
					$script."op=fight&skill=$spec&l=1", true);
		}
		if ($uses > 1) {
			legacy_addnav(array("$ccode &#149; Water Elemental`7 (%s)`0", 2),
					$script."op=fight&skill=$spec&l=2",true);
		}
		if ($uses > 2) {
			legacy_addnav(array("$ccode &#149; Earth Elemental`7 (%s)`0", 3),
					$script."op=fight&skill=$spec&l=3",true);
		}
		if ($uses > 4) {
			legacy_addnav(array("$ccode &#149; Fire Elemental`7 (%s)`0", 5),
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
					apply_buff('el1',array(
						"startmsg"=>"`^You Summon an Air Elemental to create a gale force wind.",
						"name"=>"`^Wind",
						"rounds"=>5,
						"wearoff"=>"Your victim is no longer held at bay by the wind.",
						"roundmsg"=>"{badguy} is pushed back by the wind and can't fight as well.",
						"badguyatkmod"=>0.7,
						"schema"=>"specialtyelementalistskills"
					));
					break;
				case 2:
					apply_buff('el2',array(
						"startmsg"=>"`^You Summon a Water Elemental to create a large pool of water under {badguy}.",
						"name"=>"`^Pool",
						"rounds"=>5,
						"wearoff"=>"Your victim struggles above the water.",
						"atkmod"=>2,
						"roundmsg"=>"{badguy} doesn't realize they can get up out of the water.  Allowing you a better attack!", 
						"schema"=>"specialtyelementalistskills"
					));
					break;
				case 3:
					apply_buff('el3', array(
						"startmsg"=>"`^Several small stone golems rise from the ground and begin to throw stones at {badguy}.",
						"name"=>"`^Stone golems",
						"rounds"=>5,
						"wearoff"=>"The golems crumble into dust.",
						"minioncount"=>round(legacy_num($session['user']['level'])/2.5)+1,
						"maxbadguydamage"=>round(legacy_num($session['user']['level'])/1.8,0)+1,
						"effectmsg"=>"`)A golem throws a stone and hits {badguy}`) for `^{damage}`) damage.",
						"effectnodmgmsg"=>"`)A golem throws a stone and tries to hit {badguy}`) but `\$MISSES`)!",
						"schema"=>"specialtyelementalistskills"
					));
					break;
				case 5:
					apply_buff('el5',array(
						"startmsg"=>"`^Concentrating deeply, you summon a small flame in the palm of your hand.  It jumps from your hand and quickly increases in size. The flame leaps and envelopes {badguy}!",
                        "name"=>"`^Fire Elemental",
						"rounds"=>5,
						"wearoff"=>"Smoke rises from your victim as the elemental disapates!",
						"minioncount"=>1,
						"maxbadguydamage"=>round(legacy_num($session['user']['attack'])*3.5,0),
						"minbadguydamage"=>round(legacy_num($session['user']['attack'])*1.75,0),
						"roundmsg"=>"{badguy} is envolped in flames as the fire elemental surrounds them!",
						"schema"=>"specialtyelementalistskills"
					));
					break;
				}
				legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) - legacy_num($l));
			}else{
				apply_buff('el0', array(
					"startmsg"=>"You try to summon an elemental friend but end up only making a mud pie.  {badguy} has a good chuckle watching you.",
					"rounds"=>1,
					"schema"=>"specialtyelementalistskills"
				));
			}
		}
		break;
	}
	return $args;
}



function specialtyelementalistskills_run(){
}
?>