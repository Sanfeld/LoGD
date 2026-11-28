<?php

function rage_getmoduleinfo() {
    $info = array(
        "name" => "Rage Abilities",
        "author" => "Aelia",
        "version" => "1.12",
        "download" => "http://dragonprime.net",
        "category" => "AW-Specialties",
        "settings"=> array(
            "Rage Settings,title",
            "max"=>"What is the maximum rage?,int|100",
            "ragelevelincrement"=>"How many successful level-ups result in one rage level?,int|14",
        ),
        "prefs" => array(
            "Rage User Prefs,title",
            "rageenabled"=>"Rage enabled for player this day?,bool|0",
            "ragelevelpoints"=>"Current level points - x points = 1 level,int|0",
            "ragelevel"=>"Current rage level,int|0",
            "ragepower"=>"Current rage power,int|0",		
		"ragecounter"=>"Last seen value of the counter,int|0",
		"cooldown"=>"Cooldown for skills,int|0",
        ),
    );
    return $info;
}

function rage_install() {
    module_addhook_priority("fightnav-specialties",48);
    module_addhook("apply-specialties");
    module_addhook("incrementspecialty");
    module_addhook("newday");
    module_addhook("battle-victory");
    module_addhook("rageenable");
    module_addhook("charstats");
    module_addhook("classhof");
    module_addhook("classhofspec");
    module_addhook_priority("ragedegen",100);
    return true;
}

function rage_uninstall() {
    return true;
}




function rage_dohook($hookname,$args) {
    global $session,$resline;
    $spec = "AW-RAGE";
    $name = "Rage Abilities";
    $ccode = "`4";
    $ccode2 = "`)";
    $enabled = legacy_get_module_pref("rageenabled");
    switch ($hookname) {

	case "classhof":
		legacy_addnav("$ccode$name`0","runmodule.php?module=classhof&op=hof&spec=$spec");
		$args['any'] = 1;
	break;

	case "classhofspec":
		if ($args['spec'] == $spec) {
			$args['modulename']="rage";
			$args['levelname']="ragelevel";
			$args['classname']=$name;
			$args['ccode']="$ccode";
		}
	break;

	case "charstats":
		if ($enabled) {
			require_once("modules/rage/charstats.php");
		}
	break;

	case "newday":
		legacy_set_module_pref("cooldown",0);
		legacy_set_module_pref("ragepower",0);
		legacy_set_module_pref("rageenabled",0);
		modulehook("rageenable");
		if (legacy_get_module_pref("rageenabled")) {
			$buff = array(
			  "name"=>"",
			  "atkmod"=>1,
			  "rounds"=>100000);	
			apply_buff("ragerounds", $buff);
			legacy_set_module_pref("ragecounter",100000);
		}
	break;

	case "incrementspecialty":
		if ($enabled) {
			require_once("modules/rage/incrementspecialties.php");
		}
	break;

	case "battle-victory":
		if (has_buff("ragerounds")) {
			$rounds = legacy_num(legacy_get_module_pref("ragecounter"))- legacy_num($session['bufflist']['ragerounds']['rounds']);
			if ($rounds > 0) {
				$degen = 10;
				$degenargs = array(
					'degen'=>$degen,
					'rounds'=>$rounds);
				modulehook("ragedegen", $degenargs);
				legacy_set_module_pref("ragecounter",$session['bufflist']['ragerounds']['rounds']);
			}
		$ragelevel = legacy_get_module_pref("ragelevel");
		$regen = 10 + floor(legacy_num($ragelevel)/5);
		$ragepower = legacy_get_module_pref("ragepower");
		$maxpower = legacy_get_module_setting("max");
		if (legacy_num($ragepower) + legacy_num($regen) > $maxpower)
			$regen = legacy_num($regen) - legacy_num( (legacy_num($ragepower) + legacy_num($regen)) - legacy_num($maxpower));
		$percent = floor(legacy_num($regen)/legacy_num($maxpower)*100);
		output("`!Your rage has increased $ccode%s%%`! for defeating an enemy!`0`n",$percent);
		legacy_increment_module_pref("ragepower",$regen);
		}
	break;

	case "ragedegen":
		$degen = round($args['degen']);
		$rounds = $args['rounds'];
		$cooldown = legacy_get_module_pref("cooldown");
		if ($cooldown > 0) {
			$cooldown= legacy_num($cooldown) - legacy_num($rounds);
			if ($cooldown < 0)
				$cooldown = 0;		
			legacy_set_module_pref("cooldown",$cooldown);
		}
		$degen = (100-legacy_num($degen))/100;
		$degen = 1-pow($degen,$rounds);
		$ragepower = legacy_get_module_pref("ragepower");
		$maxpower = legacy_get_module_setting("max");
		$degen = round(legacy_num($degen)*legacy_num($ragepower));
		$percent = floor(legacy_num($degen)/legacy_num($maxpower)*100);
		output("`!Your rage has subsided $ccode%s%%`! over $ccode%s `!round%s!`0`n",$percent,$rounds,($rounds==1?"":"s"));
		legacy_increment_module_pref("ragepower",-legacy_num($degen));
	break;

	case "fightnav-specialties":
		if (has_buff("ragerounds")) {
			$rounds = legacy_num(legacy_get_module_pref("ragecounter"))- legacy_num($session['bufflist']['ragerounds']['rounds']);
			if ($rounds > 0) {
				$degen = 10;
				$degenargs = array(
					'degen'=>$degen,
					'rounds'=>$rounds);
				modulehook("ragedegen", $degenargs);
				legacy_set_module_pref("ragecounter",$session['bufflist']['ragerounds']['rounds']);
			}
		}
		if ($enabled) {
			$cooldown = legacy_get_module_pref("cooldown");
			if ($cooldown > 0) {
				require_once("modules/rage/cooldownnavs.php");
			}
			else {
				require_once("modules/rage/nocooldownnavs.php");
			}
		}
	break;

	case "apply-specialties":
		$skill = httpget('skill');
		if ($skill==$spec) {
			require_once("modules/rage/apply-specialties.php");
		}
	break;
    }
    return $args;
}

?>