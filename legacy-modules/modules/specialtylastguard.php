<?php

function specialtylastguard_getmoduleinfo() {
	$info = array(
		"name" => "Specialty - Last Guard",
		"author" => "Aelia, with Iori",
		"version" => "1.02",
		"download" => "http://dragonprime.net",
		"category" => "AW-Specialties",
		"settings"=> array(
			"Specialty - Last Guard Settings,title",
			"mindk"=>"How many DKs do you need before the specialty is available?,int|10",
			"cost"=>"How many donation points do you need before the specialty is available?,int|0",
			"lglevelincrement"=>"How many successful level-ups result in one Class Proficiency point?,int|14",
		),
		"prefs" => array(
			"Specialty - Last Guard User Prefs,title",
			"lglevelpoints"=>"Current level points - x points = 1 level,int|0",
			"lglevel"=>"Current Last Guard level,int|0",
			"cooldown"=>"Cooldown for skills,int|0",
			"auraactive"=>"Is an aura active?,int|0",
			"laststandtimer"=>"Timer for Last Stand skill,int|0",
			"laststandlevel"=>"Level of Last Stand last used,int|0",
		),
		"requires"=>array(
			"rage"=>"1.12|By Aelia, find it on http://dragonprime.net",
		),
	);
	return $info;
}

function specialtylastguard_install() {
	module_addhook("choose-specialty");
	module_addhook("set-specialty");
	module_addhook_priority("fightnav-specialties",49);
	module_addhook("apply-specialties");
	module_addhook("incrementspecialty");
	module_addhook("specialtynames");
	module_addhook("specialtycolor");
	module_addhook("pointsdesc");
	module_addhook("rageenable");
	module_addhook("ragedegen");
	module_addhook("newday");
	module_addhook("classhof");
	module_addhook("classhofspec");
	return true;
}

function specialtylastguard_uninstall() {
	// Reset the specialty of anyone who had this specialty so they get to
	// rechoose at new day
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='AW-LG'";
	db_query($sql);
	return true;
}




function specialtylastguard_dohook($hookname,$args) {
	global $session,$resline;
	$spec = "AW-LG";
	$name = "Last Guard";
	$ccode = "`$";
	$ccode2 = "`)";
	
	switch ($hookname) {

	case "classhof":
		legacy_addnav("$ccode$name`0","runmodule.php?module=classhof&op=hof&spec=$spec");
		$args['any'] = 1;
	break;

	case "classhofspec":
		if ($args['spec'] == $spec) {
			$args['modulename']="specialtylastguard";
			$args['levelname']="lglevel";
			$args['classname']=$name;
			$args['ccode']="$ccode";
		}
	break;

		/*case "pointsdesc":
			$args['count']++;
			$format = $args['format'];
			$str = sprintf_translate("`7The `vLast Guard `7specialty is available upon reaching %s Dragon Kills and %s points.", get_module_setting("mindk"), get_module_setting("cost"));
			output($format, $str, true);
		break;*/

		case "newday":
		  if ($session['user']['specialty'] == $spec) {
				require_once("modules/lastguard/newday.php");
		  }
		break;

		case "rageenable":
		  if ($session['user']['specialty'] == $spec) {
				legacy_set_module_pref("rageenabled",1,"rage");
		  }
		break;

		case "ragedegen":
		  if ($session['user']['specialty'] == $spec) {
				require_once("modules/lastguard/ragedegen.php");
			}
		break;

		case "choose-specialty":
			if ($session['user']['specialty'] == "") {
				//$pointsavailable = $session['user']['donation'] - $session['user']['donationspent'];
				$pointsavailable = $session['user']['donation'];
				if ($session['user']['dragonkills'] < legacy_get_module_setting("mindk") || legacy_get_module_setting("cost") > $pointsavailable) break;
				if ($session['user']['dragonkills'] >= legacy_get_module_setting("mindk") && $pointsavailable >= legacy_get_module_setting("cost")){
				legacy_addnav("`b$ccode$name`b`0","newday.php?setspecialty=".$spec."$resline");
				$t1 = legacy_translate_inline("Protecting those who cannot protect themselves .");
				$t2 = legacy_appoencode(legacy_translate_inline("$ccode$name`0"));
				legacy_rawoutput("<a href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
				legacy_addnav("","newday.php?setspecialty=$spec$resline");
				} else {}
			}
		break;

		case "set-specialty":
			if ($session['user']['specialty'] == $spec) {
				$lglevel = legacy_get_module_pref("lglevel");
				page_header($name);
				output("`%Kingdoms and empires will often hold back some of their mightiest champions ");
				output("`%for the worst case scenario.  When you are the final line of defense between ");
				output("`%onrushing enemy troops and your king or emperor, there is nothing else you can ");
				output("`%rely on but your own power to keep your homeland from destruction.  This is the ");
				output("`%grim reality of the $ccode"."Last Guard`%.`0");
				output("`n`n`i`!Your current Class Proficiency Rating for this specialty is `^%s`!.`0`i`n`n",$lglevel);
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
			require_once("modules/lastguard/incrementspecialties.php");
			}
		break;

		case "fightnav-specialties":
			if ($session['user']['specialty'] == $spec) {
				$cooldown = legacy_get_module_pref("cooldown");
				if ($cooldown > 0) {
					require_once("modules/lastguard/cooldownnavs.php");
				}
				else {
					require_once("modules/lastguard/nocooldownnavs.php");
				}
			}
		break;

		case "apply-specialties":
			$skill = httpget('skill');
			if ($skill==$spec) {
				require_once("modules/lastguard/apply-specialties.php");
			}
		break;
	}
	return $args;
}

?>