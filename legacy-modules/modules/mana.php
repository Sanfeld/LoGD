<?php

function mana_getmoduleinfo() {
	$info = array(
		"name" => "Magical Abilities",
		"author" => "Aelia",
		"version" => "1.17",
		"download" => "http://dragonprime.net",
		"category" => "AW-Specialties",
		"settings"=> array(
			"Mana Settings,title",
			"minmax"=>"What maximum mana does a player start with,int|200",
			"increment"=>"How much maximum mana does a player gain with each mana level?,int|10",
			"manalevelincrement"=>"How many successful level-ups result in one mana level?,int|14",
		),
		"prefs" => array(
			"Mana User Prefs,title",
			"manaenabled"=>"Mana enabled for player this day?,bool|0",
			"manalevelpoints"=>"Current level points - x points = 1 level,int|0",
			"manalevel"=>"Current mana level,int|0",
			"manapower"=>"Current mana power,int|0",		
			"manacounter"=>"Last seen value of the counter,int|0",
			"cooldown"=>"Cooldown for skills,int|0",
		),
	);
	return $info;
}

function mana_install() {
	module_addhook_priority("fightnav-specialties",48);
	module_addhook("apply-specialties");
	module_addhook("incrementspecialty");
	module_addhook("newday");
	module_addhook("battle-victory");
	module_addhook("charstats");
	module_addhook("classhof");
	module_addhook("classhofspec");
	module_addhook_priority("manaregen",100);
	return true;
}

function mana_uninstall() {
	return true;
}




function mana_dohook($hookname,$args) {
	global $session,$resline;
	$spec = "AW-MANA";
	$name = "Magical Abilities";
	$ccode = "`1";
	$ccode2 = "`)";
	$enabled = legacy_get_module_pref("manaenabled");
	switch ($hookname) {

		case "classhof":
			legacy_addnav("$ccode$name`0","runmodule.php?module=classhof&op=hof&spec=$spec");
			$args['any'] = 1;
		break;

		case "classhofspec":
			if ($args['spec'] == $spec) {
				$args['modulename']="mana";
				$args['levelname']="manalevel";
				$args['classname']=$name;
				$args['ccode']="$ccode";
			}
		break;

		case "charstats":
			if ($enabled) {
				require_once("modules/mana/charstats.php");
			}
		break;

		case "newday":
			legacy_set_module_pref("cooldown",0);
			legacy_set_module_pref("manapower",0);
			legacy_set_module_pref("manaenabled",0);
			modulehook("manaenable");
			if (legacy_get_module_pref("manaenabled")) {
				$buff = array(
					"name"=>"",
					"atkmod"=>1,
					"rounds"=>100000,	
				);	
				apply_buff("manarounds", $buff);
				legacy_set_module_pref("manacounter",100000);
			}
		break;


		case "incrementspecialty":
			if ($enabled) {
				require_once("modules/mana/incrementspecialties.php");
			}
		break;

		case "battle-victory":
			if (has_buff("manarounds")) {
				$rounds = legacy_num(legacy_get_module_pref("manacounter"))- legacy_num($session['bufflist']['manarounds']['rounds']);
				if ($rounds > 0) {
					$regen = 5 + floor(legacy_num(legacy_get_module_pref("manalevel"))/5);
					$regenargs = array(
						'regen'=>$regen,
						'rounds'=>$rounds);
					modulehook("manaregen", $regenargs);
					legacy_set_module_pref("manacounter",$session['bufflist']['manarounds']['rounds']);
				}
			}
		break;

		case "manaregen":
			$regen = round($args['regen']);
			$rounds = $args['rounds'];
			$cooldown = legacy_get_module_pref("cooldown");
			if ($cooldown > 0) {
				$cooldown= legacy_num($cooldown) - legacy_num($rounds);
				if ($cooldown < 0)
					$cooldown = 0;		
				legacy_set_module_pref("cooldown",$cooldown);
			}
			$regen = legacy_num($regen) * legacy_num( $rounds);
			$manalevel = legacy_get_module_pref("manalevel");
			$manapower = legacy_get_module_pref("manapower");
			$maxpower = legacy_num(legacy_get_module_setting("minmax")) + legacy_num($manalevel)*legacy_num(legacy_get_module_setting("increment"));
			if (legacy_num($manapower) + legacy_num($regen) > $maxpower)
				$regen = legacy_num($regen) - legacy_num( (legacy_num($manapower) + legacy_num($regen)) - legacy_num($maxpower));
			output("`!You have regenerated $ccode%s`! mana over $ccode%s `!round%s!`0`n",$regen,$rounds,($rounds==1?"":"s"));
			legacy_increment_module_pref("manapower",$regen);
		break;

		case "fightnav-specialties":
			if (has_buff("manarounds")) {
				$rounds = legacy_num(legacy_get_module_pref("manacounter"))- legacy_num($session['bufflist']['manarounds']['rounds']);
				if ($rounds > 0) {
					$regen = 5 + floor(legacy_num(legacy_get_module_pref("manalevel"))/5);
					$regenargs = array(
						'regen'=>$regen,
						'rounds'=>$rounds);
					modulehook("manaregen", $regenargs);
					legacy_set_module_pref("manacounter",$session['bufflist']['manarounds']['rounds']);
				}
			}
			if ($enabled) {
				$cooldown = legacy_get_module_pref("cooldown");
				if ($cooldown > 0) {
					require_once("modules/mana/cooldownnavs.php");
				}
				else {
					require_once("modules/mana/nocooldownnavs.php");
				}
			}
		break;

		case "apply-specialties":
			$skill = httpget('skill');
			if ($skill==$spec) {
				require_once("modules/mana/apply-specialties.php");
			}
		break;
	}
	return $args;
}

?>