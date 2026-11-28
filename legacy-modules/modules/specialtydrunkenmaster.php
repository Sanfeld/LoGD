<?php

function specialtydrunkenmaster_getmoduleinfo() {
	$info = array(
		"name" => "Specialty - Drunken Master",
		"author" => "Aelia, with Iori",
		"version" => "1.21",
		"download" => "http://dragonprime.net",
		"category" => "AW-Specialties",
		"settings"=> array(
			"Specialty - Drunken Master Settings,title",
			"mindk"=>"How many DKs do you need before the specialty is available?,int|10",
			"cost"=>"How many donation points do you need before the specialty is available?,int|0",
			"dmlevelincrement"=>"How many successful level-ups result in one Class Proficiency point?,int|14",
		),
		"prefs" => array(
			"Specialty - Drunken Master User Prefs,title",
			"dmlevelpoints"=>"Current level points - x points = 1 level,int|0",
			"dmlevel"=>"Current Drunken Master level,int|0",
			"cooldown"=>"Cooldown for skills,int|0",
		),
		"requires"=>array(
			"drinks"=>"1.1|By John J. Collins, from the core download",
		),
	);
	return $info;
}

function specialtydrunkenmaster_install() {
	module_addhook("choose-specialty");
	module_addhook("set-specialty");
	module_addhook_priority("fightnav-specialties",49);
	module_addhook("apply-specialties");
	module_addhook("incrementspecialty");
	module_addhook("specialtynames");
	module_addhook("specialtycolor");
	module_addhook("pointsdesc");
	module_addhook("newday");
	module_addhook_priority("soberup", 49, "specialtydrunkenmaster_dohook2");
	module_addhook("soberup");
	module_addhook("battle");
	module_addhook("battle-victory");
	module_addhook_priority("charstats",51);
	module_addhook("classhof");
	module_addhook("classhofspec");
	return true;
}

function specialtydrunkenmaster_uninstall() {
	// Reset the specialty of anyone who had this specialty so they get to
	// rechoose at new day
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='AW-DM'";
	db_query($sql);
	return true;
}




function specialtydrunkenmaster_dohook($hookname,$args) {
	global $session,$resline;
	$spec = "AW-DM";
	$name = "Drunken Master";
	$ccode = "`g";
	$ccode2 = "`)";
	switch ($hookname) {
		case "classhof":
			legacy_addnav("$ccode$name`0","runmodule.php?module=classhof&op=hof&spec=$spec");
			$args['any'] = 1;
		break;

		case "classhofspec":
			if ($args['spec'] == $spec) {
				$args['modulename']="specialtydrunkenmaster";
				$args['levelname']="dmlevel";
				$args['classname']=$name;
				$args['ccode']="$ccode";
			}
		break;
		

		case "charstats":
			if ($session['user']['specialty'] == $spec) {
				require_once("modules/drunkenmaster/charstats.php");
			}
		break;

		case "pointsdesc":
			$args['count']++;
			$format = $args['format'];
			$str = sprintf_translate("`7The `vDrunken Master `7specialty is available upon reaching %s Dragon Kills and %s points.", legacy_get_module_setting("mindk"), legacy_get_module_setting("cost"));
			output($format, $str, true);
		break;

		case "newday":
			if ($session['user']['specialty'] == $spec) {
				require_once("modules/drunkenmaster/newday.php");
			}
		break;

		case "soberup":
			if ($session['user']['specialty'] == $spec) {
				require_once("modules/drunkenmaster/soberup.php");
			}
		break;

		case "choose-specialty":
			if ($session['user']['specialty'] == "") {
				$pointsavailable = legacy_num($session['user']['donation']) - legacy_num($session['user']['donationspent']);
				if ($session['user']['dragonkills'] < legacy_get_module_setting("mindk") || legacy_get_module_setting("cost") > $pointsavailable)
					break;
				legacy_addnav("$ccode$name`0","newday.php?setspecialty=".$spec."$resline");
				$t1 = legacy_translate_inline("Drinking like a fiend without a thought to your age.");
				$t2 = legacy_appoencode(legacy_translate_inline("$ccode$name`0"));
				legacy_rawoutput("<a href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
				legacy_addnav("","newday.php?setspecialty=$spec$resline");
			}
		break;

		case "set-specialty":
			if ($session['user']['specialty'] == $spec) {
				$dmlevel = legacy_get_module_pref("dmlevel");
				page_header($name);
				output("`%There is more to drinking than just getting drunk;  You realized this early");
				output("`%in life.  Through rigorous training, you have increased your drinking ");
				output("`%capacity to near superhuman levels.  Along with your stamina you have also");
				output("`%developed a unique way of fighting that makes you hard to hit, and even harder");
				output("`%to predict.  Behold the power of the $ccode"."Drunken Master`%.`0");
				output("`n`n`i`lYour current Class Proficiency Rating for this specialty is `^%s`l.`0`i`n`n",$dmlevel);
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
				require_once("modules/drunkenmaster/incrementspecialties.php");
			}
		break;

		case "battle-victory":
			legacy_set_module_pref("cooldown",0);
		break;

		case "battle":
			if ($session['user']['specialty'] == $spec) {
				$cooldown = legacy_get_module_pref("cooldown");
				if ($cooldown > 0) {
					$auto = httpget('auto');
					if ($auto == 'five') $cooldown = legacy_num($cooldown) - legacy_num( 5);
					else if ($auto == 'ten') $cooldown = legacy_num($cooldown) - legacy_num( 10);
					else $cooldown--;
					if ($cooldown < 0)
						$cooldown = 0;
					legacy_set_module_pref("cooldown",$cooldown);
				}
			}
		break;

		case "fightnav-specialties":
			if ($session['user']['specialty'] == $spec) {
				$cooldown = legacy_get_module_pref("cooldown");
				if ($cooldown > 0) {
					require_once("modules/drunkenmaster/cooldownnavs.php");
				}
				else {
					require_once("modules/drunkenmaster/nocooldownnavs.php");
				}
			}
		break;

		case "apply-specialties":
			$skill = httpget('skill');
			if ($skill==$spec) {
				require_once("modules/drunkenmaster/apply-specialties.php");
			}
		break;
	}
	return $args;
}

function specialtydrunkenmaster_dohook2($hookname,$args) {
	global $session,$resline;
	$spec = "DM";
	switch ($hookname) {
		case "soberup":
			if ($session['user']['specialty'] == $spec)
				$args['soberval'] = legacy_num($args['soberval']) + legacy_num( (1 - legacy_num($args['soberval']) )/2);
		break;
	}
	return $args;
}

?>