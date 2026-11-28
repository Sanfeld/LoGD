<?php

function specialtyelementalist_getmoduleinfo() {
	$info = array(
		"name" => "Specialty - Elementalist",
		"author" => "Aelia, with Iori, modified by `%K`!alisiin`0",
		"version" => "1.15",
		"download" => "http://dragonprime.net",
		"category" => "AW-Specialties",
		"settings"=> array(
			"Specialty - Elementalist Settings,title",
			"mindk"=>"How many DKs do you need before the specialty is available?,int|10",
			"cost"=>"How many donation points do you need before the specialty is available?,int|0",
			"ellevelincrement"=>"How many successful level-ups result in one Class Proficiency point?,int|14",
		),
		"prefs" => array(
			"Specialty - Elementalist User Prefs,title",
			"ellevelpoints"=>"Current level points - x points = 1 level,int|0",
			"ellevel"=>"Current Elementalist level,int|0",
		"cooldown"=>"Cooldown for skills,int|0",
		),
		"requires"=>array(
			"mana"=>"1.17|By Aelia, find it on http://dragonprime.net",
		),
	);
	return $info;
}

function specialtyelementalist_install() {
	module_addhook("choose-specialty");
	module_addhook("set-specialty");
	module_addhook_priority("fightnav-specialties",49);
	module_addhook("apply-specialties");
	module_addhook("incrementspecialty");
	module_addhook("specialtynames");
	module_addhook("specialtycolor");
	module_addhook("pointsdesc");
	module_addhook("manaenable");
	module_addhook("manaregen");
	module_addhook("newday");
	module_addhook("classhof");
	module_addhook("classhofspec");

	return true;
}

function specialtyelementalist_uninstall() {
	// Reset the specialty of anyone who had this specialty so they get to
	// rechoose at new day
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='AW-EL'";
	db_query($sql);
	return true;
}




function specialtyelementalist_dohook($hookname,$args) {
	global $session,$resline;
	$spec = "AW-EL";
	$name = "Elementalist";
	$ccode = "`#";
	$ccode2 = "`)";
	///fire spellls color
	$ccode3 = "`\$";
	///water spells color
	$ccode4 = "`L";
	///earth spells color
	$ccode5 = "`e";
	///air spells color
	$ccode6 = "`&";
	///lightning spells color
	$ccode7 = "`^";
	switch ($hookname) {

		case "classhof":
			legacy_addnav("$ccode$name`0","runmodule.php?module=classhof&op=hof&spec=$spec");
			$args['any'] = 1;
		break;

		case "classhofspec":
			if ($args['spec'] == $spec) {
				$args['modulename']="specialtyelemental";
				$args['levelname']="ellevel";
				$args['classname']=$name;
				$args['ccode']="$ccode";
			}
		break;


		/*case "pointsdesc":
			$args['count']++;
			$format = $args['format'];
			$str = sprintf_translate("`7The `vElementalist `7specialty is available upon reaching %s Dragon Kills and %s points.", get_module_setting("mindk"), get_module_setting("cost"));
			output($format, $str, true);
		break;*/

		case "newday":
		  if ($session['user']['specialty'] == $spec) {
		require_once("modules/elementalist/newday.php");
		  }
		break;

		case "manaenable":
		  if ($session['user']['specialty'] == $spec) {
		legacy_set_module_pref("manaenabled",1,"mana");
		  }
		break;

		case "manaregen":
		  if ($session['user']['specialty'] == $spec) {
				$rounds = $args['rounds'];
				$cooldown = legacy_get_module_pref("cooldown");
				if ($cooldown > 0) {
					$cooldown= legacy_num($cooldown) - legacy_num($rounds);
					if ($cooldown < 0)
						$cooldown = 0;		
					legacy_set_module_pref("cooldown",$cooldown);
				}
				$ellevel = legacy_get_module_pref("ellevel");
				if ($ellevel >= 8) {
					$regen = $args['regen'];
					if ($ellevel < 22) {
						$regen = legacy_num($regen) * legacy_num( 1.25);
					}
					elseif ($ellevel < 38) {
						$regen = legacy_num($regen) * legacy_num( 1.5);
					}
					elseif ($ellevel < 56) {
						$regen = legacy_num($regen) * legacy_num( 1.75);
					}
					else {
						$regen = legacy_num($regen) * legacy_num( 2);
					}
					$args['regen']=$regen;
				}
		  }
		break;

		case "choose-specialty":
			if ($session['user']['specialty'] == "") {
				$pointsavailable = $session['user']['donation'];
				if ($session['user']['dragonkills'] < legacy_get_module_setting("mindk") || legacy_get_module_setting("cost") > $pointsavailable) break;
				if ($session['user']['dragonkills'] >= legacy_get_module_setting("mindk") && $pointsavailable >= legacy_get_module_setting("cost")){
				legacy_addnav("`b$ccode$name`0`b","newday.php?setspecialty=".$spec."$resline");
				$t1 = legacy_translate_inline("Learning control of the Elements.");
				$t2 = legacy_appoencode(legacy_translate_inline("$ccode$name`0"));
				legacy_rawoutput("<a href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
				legacy_addnav("","newday.php?setspecialty=$spec$resline");
				} else {}
			}
		break;

		case "set-specialty":
			if ($session['user']['specialty'] == $spec) {
				$ellevel = legacy_get_module_pref("ellevel");
				page_header($name);
				output("`%From an early age, you have studied the four Elements and their various uses. ");
				output("`%It gives you tremendous power.. the power to call upon the very Elements. ");
				output("`%With the powers of fire, water, earth, air and lightning under your command, ");
				output("`%you are truly a force to be reckoned with.  Behold the power ");
				output("`%of the $ccode"."Elementalist`%.`0");
				output("`n`n`i`lYour current Class Proficiency Rating for this specialty is `^%s`l.`0`i`n`n",$ellevel);
			}
		break;

		case "specialtycolor":
			$args[$spec] = $ccode;
		break;

		case "specialtynames":
			$pointsavailable = legacy_num($session['user']['donation']) - legacy_num($session['user']['donationspent']);
			if ($session['user']['superuser'] & SU_EDIT_USERS || $session['user']['dragonkills'] >= legacy_get_module_setting("mindk") || legacy_get_module_setting("cost") <= $pointsavailable){
				$args[$spec] = legacy_translate_inline($name);
			}
		break;


		case "incrementspecialty":
			if ($session['user']['specialty'] == $spec) {
				require_once("modules/elementalist/incrementspecialties.php");
			}
		break;

		case "fightnav-specialties":
			if ($session['user']['specialty'] == $spec) {
				$cooldown = legacy_get_module_pref("cooldown");
				if ($cooldown > 0) {
					require_once("modules/elementalist/cooldownnavs.php");
				}
				else {
					require_once("modules/elementalist/nocooldownnavs.php");
				}
			}
		break;

		case "apply-specialties":
			$skill = httpget('skill');
			if ($skill==$spec) {
				require_once("modules/elementalist/apply-specialties.php");
			}
		break;
	}
	return $args;
}

?>