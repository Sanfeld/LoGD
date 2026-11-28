<?php
/*  Title:    Odins' Blessing - based on Ben Wong's Ramius Blessing
 *  Author:   Ben Wong, Valhalla Modification by Kalisiin
 *
 *  Description:
 *  This is a favour reward from Odin, based on Ben Wong's Ramius' Blessing. For a (default) cost of 500 favor,
 *  one can seek to have their weapon or armor blessed, which is kept until
 *  DK. However, there is a (default) 1% chance of Odin cursing the item
 *  instead. Inspired by the rumour that there already exists something to
 *  get at 500 favour. :)
 *
 *  Version History:
 *  1.0 (2005/08/15)  - adjusted decay calcs as recommended by Kendaer
 *                    - added setting for a base multiplier to start the 
 *                      buff at (default of 1.0)
 *                    - official release
 *
 *  0.3 (2005/08/11)  - adjusted range settings for the curse chance
 *                    - added a requirement for a minimum number of 
 *                      resurrections before use (default of one)
 *                    - other minor tweaks and fixes
 *
 *  0.2 (2005/08/04)  - added a decay rate to the blessed buff effect
 *                    - changed to use the dragonkilltext hook
 *                    - other minor tweaks and fixes
 *
 *  0.1 (2005/07/20)  - first alpha release
 */
 function odinbless_getmoduleinfo() {
	$info = array(
		"name"=>"Odins' Blessing",
		"author"=>"Ben Wong (Ramius Blessing), Valhalla Modification by `%K`1alisiin",
		"version"=>"1.0",
		"category"=>"Valhalla Specials",
		"download"=>"Contact Admin For Release",
		"description"=>"For a (large) favor cost, Odin will bless (possibly curse) a player's armor or weapon.",
		"settings"=>array(
			"Odins' Blessing Settings,title",
			"blesscost"=>"Cost in favor for a blessing from Odin,int|500",
			"minrez"=>"Minimum number of resurrections the player must have accrued in a DK,range,0,10,1|0",
			"cursechance"=>"Percent chance the blessing becomes a curse,range,0,50,1|1",
			"basemultiplier"=>"Base multiplier to start the buff at,floatrange,0.25,2.0,0.25|1.0",
			"Note: This value is used as a multiplier to lifetap and damageshield.,note"
		),
		"prefs"=>array(
			"Odins' Blessing Preferences,title",
			"odinblessed"=>"Has the player been blessed by Odin this DK?,bool|0",
			"odincursed"=>"Has the player been cursed by Odin this DK?,bool|0",
			"odinarmor"=>"Was this done to the armor?,bool|0",
			"odinweapon"=>"Was this done to the weapon?,bool|0",
			"firstday"=>"Is this the first day of use for the buff?,bool|0",
			"currmultiplier"=>"Current buff effect multiplier,float|0"
		),
	);
	return $info;
}
function odinbless_install() {
	module_addhook("Odinfavors");
	module_addhook("dragonkilltext");
	module_addhook("newday");
	return true;
}
function odinbless_uninstall() {
	return true;
}
function odinbless_dohook($hookname, $args) {
	global $session;
	$blesscost = legacy_get_module_setting("blesscost");
	$minrez = legacy_get_module_setting("minrez");
	$playerfavor = $session['user']['deathpower'];
	$playerrezzes = $session['user']['resurrections'];
	$blessed = legacy_get_module_pref("odinblessed");
	$cursed = legacy_get_module_pref("odincursed");
	$odinarmor = legacy_get_module_pref("odinarmor");
	$odinweapon = legacy_get_module_pref("odinweapon");
	switch ($hookname) {
		case "dragonkilltext":
			if ($blessed || $cursed) {
				output("`n`nYou seem to hear a very faint humming noise, but as you look around for the source, it quickly fades to silence.");
			}
			legacy_set_module_pref("odinblessed", 0);
			legacy_set_module_pref("odincursed", 0);
			legacy_set_module_pref("odinarmor", 0);
			legacy_set_module_pref("odinweapon", 0);
			legacy_set_module_pref("currmultiplier", 0);
		break;
		case "Odinfavors":
			// only show the link if they have enough favor, haven't already
			// used it this DK, and have enough rezzes
			if (($playerfavor >= $blesscost) && (!($blessed || $cursed)) && ($playerrezzes >= $minrez)) {
				legacy_addnav("Odin Favors");
				legacy_addnav(array("Seek a Blessing (%s favor)", $blesscost),"runmodule.php?module=odinbless&blessop=bless");
			}
		break;
		case "newday":
			debug("odinbless debug: blessed=$blessed, cursed=$cursed, armor=$odinarmor, weapon=$odinweapon");
			if ($blessed) {
				$multiplier = legacy_get_module_pref("currmultiplier");
				$firstday = legacy_get_module_pref("firstday");
				if ($firstday) {
					legacy_set_module_pref("firstday",0);
				} else {
					$basemult = legacy_get_module_setting("basemultiplier");
					// start out with a quicker reduction, down to 20%
					if ($multiplier > 0.2) {
						$multiplier = round(legacy_num($multiplier) - legacy_num($basemult) / 7, 2);
					} else {
						// flatten out the decay after 20%
						$multiplier = round(legacy_num($multiplier) * 0.75, 2);
					}
					if ($multiplier < 0.01) {
						$multiplier = 0.01;  // bottoms out at 1% until DK
					}
					legacy_set_module_pref("currmultiplier", $multiplier);
				}
				debug("odinbless debug: multiplier=$multiplier");
				if ($odinarmor) {
					$odinbuff = array("name"=>"`#Odins' Blessed Armor",
										"rounds"=>-1,
										"defmod"=>1.25,
										"damageshield"=>$multiplier,
										"roundmsg"=>"`\$Your armor hums to life in response to the battle!",
										"effectmsg"=>"`\$You feel a shock course through your armor as it deflects {damage} damage back to {badguy}!",
										"effectnodmg"=>"",
										"effectfailmsg"=>"",
										"schema"=>"module-odinbless");
										} elseif ($odinweapon) {
					$odinbuff = array("name"=>"`#Odins' Blessed Weapon",
										"rounds"=>-1,
										"atkmod"=>1.25,
										"lifetap"=>$multiplier,
										"roundmsg"=>"`\$Your weapon hums to life as you swing it at {badguy}!",
										"effectmsg"=>"`\$You feel a shock course through your weapon as it heals you for {damage}!",
										"effectnodmg"=>"",
										"effectfailmsg"=>"",
										"schema"=>"module-odinbless");
				} else {
					debug("Error: Odin bless flagged, but not armor or weapon (odinbless)");
				}
			} elseif ($cursed) {
				if ($odinarmor) {
					$odinbuff = array("name"=>"`#Odins' Cursed Armor",
										"rounds"=>-1,
										"defmod"=>0.8,
										"badguyatkmod"=>1.25,
										"roundmsg"=>"`4Your armor hums to life in response to the battle!",
										"schema"=>"module-odinbless");
				} elseif ($odinweapon) {
					$odinbuff = array("name"=>"`#Odins' Cursed Weapon",
										"rounds"=>-1,
										"atkmod"=>0.8,
										"badguydefmod"=>1.25,
										"roundmsg"=>"`4Your weapon hums to life as you swing it at {badguy}!",
										"schema"=>"module-odinbless");
				} else {
					debug("Error: Odin curse flagged, but not armor or weapon (odinbless)");
				}
			} else {
				debug("neither blessed nor cursed are flagged (odinbless)");
			}
			if ($blessed || $cursed) {
				output("`nYou think you can hear a faint humming sound as you don your armor and grab your weapon. ");
				output("Your %s even feels slightly warmer to the touch than you remember.`n", 
					   legacy_translate_inline($odinarmor==1?"armor":"weapon"));
				apply_buff("odinbuff", $odinbuff);
			}
		break;
	}
	return $args;
}
function odinbless_run() {
	global $session;
	page_header("Seek a Blessing from Odin");
	$blessop = httpget("blessop");
	$blesscost = legacy_get_module_setting("blesscost");
	$cursechance = legacy_get_module_setting("cursechance");
	$basemultiplier = legacy_get_module_setting("basemultiplier");
	if ($blessop == "bless") {
		output("`#Odin`) speaks, \"`7You are a most persistent mortal.");
		output("For that, I shall grant you a blessing upon your equipment. ");
		output("Perhaps it will enhance your survivability in the earthly realm.`)\"");
		legacy_addnav("Bless Armor", "runmodule.php?module=odinbless&blessop=armor");
		legacy_addnav("Bless Weapon", "runmodule.php?module=odinbless&blessop=weapon");
	} elseif ($blessop == "armor") {
		output("`#Odin`) looks over the battered armor you hand him and remarks, \"`7It is no small wonder you visit so often.\"");
		output("`)Closing his eyes, he waves his hand over the armor and quietly speaks a few words you cannot make out.");
		$randcurse = e_rand(1,100);
		if ($randcurse > $cursechance) {
			// armor successfully blessed
			output("`)He finishes the incantation and sits still for a moment.`n`n");
			output("\"`7There,`)\" he says, handing you back your armor.");
			output("\"`7Perhaps this will help you when you next walk among the living.`)\"`n`n");
			output("`)You put on the armor and notice that it feels slightly warmer to the touch than you remember.");
			debuglog("spent $blesscost favor on armor blessing from Odin");
			$session['user']['deathpower'] = legacy_num($session['user']['deathpower']) - legacy_num( $blesscost);
			legacy_set_module_pref("odinblessed", 1);
			legacy_set_module_pref("odinarmor", 1);
			legacy_set_module_pref("currmultiplier",$basemultiplier);  // start at returning 3/4 x enemy damage (default)
			legacy_set_module_pref("firstday",1);
		} else {  // cursed armor!
		output("`)You hear a slight cough as he finishes the incantation and looks at your armor.`n`n");
			output("\"`7There,`)\" he says, handing it back to you.");
			output("\"`7Perhaps this will make you stronger when you next walk among the living.`)\"`n`n");
			output("`)You put on the armor and notice that it feels slightly warmer to the touch than you remember.");
			debuglog("spent $blesscost favor on armor curse from Odin");

			$session['user']['deathpower'] = legacy_num($session['user']['deathpower']) - legacy_num( $blesscost);

			legacy_set_module_pref("odincursed", 1);

			legacy_set_module_pref("odinarmor", 1);

		}

	} elseif ($blessop == "weapon") {

		output("`#Odin`) looks over the puny weapon you hand him and comments, \"`7I am impressed that you make any progress at all.\"");

		output("`)Closing his eyes, he waves his hand over the weapon and quietly speaks a few words you cannot make out.");

		$randcurse = e_rand(1,100);

		if ($randcurse > $cursechance) {

			// weapon successfully blessed

			output("`)He finishes the incantation and sits still for a moment.`n`n");

			output("\"`7There,`)\" he says, handing you back your weapon.");

			output("\"`7Perhaps this will help you when you next walk among the living.`)\"`n`n");

			output("`)You grasp the weapon and notice that it feels slightly warmer to the touch than you remember.");

			debuglog("spent $blesscost favor on weapon blessing from Odin");

			$session['user']['deathpower'] = legacy_num($session['user']['deathpower']) - legacy_num( $blesscost);

			legacy_set_module_pref("odinblessed", 1);

			legacy_set_module_pref("odinweapon", 1);

			legacy_set_module_pref("currmultiplier",$basemultiplier);  // start at healing 3/4 x damage dealt (default)

			legacy_set_module_pref("firstday",1);

		} else { // cursed weapon!

			output("`)You hear a slight cough as he finishes the incantation and looks at your weapon.`n`n");

			output("\"`7There,`)\" he says, handing it back to you.");

			output("\"`7Perhaps this will make you stronger when you next walk among the living.`)\"`n`n");

			output("`)You grasp the weapon and notice that it feels slightly warmer to the touch than you remember.");

			debuglog("spent $blesscost favor on weapon curse from Odin");

			$session['user']['deathpower'] = legacy_num($session['user']['deathpower']) - legacy_num( $blesscost);

			legacy_set_module_pref("odincursed", 1);

			legacy_set_module_pref("odinweapon", 1);

		}

	} else {

		output("`)Looking up at his grim visage, you reconsider asking for a blessing. ");

		output("As you turn to leave, `\#Odin`) speaks, ");

		output("\"`7An impressive feat, mortal. You should not have been able to get here. Please Petition.`)\"");

	}

	legacy_addnav("Places");
legacy_addnav("A?Return to the Ancient Hall","runmodule.php?module=valhalla&location=ancienthall&op=enter");

	page_footer();

}
?>
