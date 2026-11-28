<?php
	$ragepower = legacy_get_module_pref("ragepower");
	$maxpower = legacy_get_module_setting("max");
	$l = httpget('l'); //type of attack
	$m = httpget('m'); //level of attack
	switch($l) {
		case 1: //Rage Charge Powers
			switch($m) {
				case 1:
					$buffname = "Yell";
					$rage = 10;
					$eatkmod = 1;
					break;
				case 2:
					$buffname = "Shout";
					$rage = 15;
					$eatkmod = .98;
					$rounds = 1;
					break;
				case 3:
					$buffname = "Scream";
					$rage = 20;
					$eatkmod = .95;
					$rounds = 1;
					break;
				case 4:
					$buffname = "Battlecry";
					$rage = 25;
					$eatkmod = .95;
					$rounds = 2;
					break;
			}
			if (legacy_num($ragepower) + legacy_num($rage) > $maxpower)
				$rage = legacy_num($rage) - legacy_num( (legacy_num($ragepower) + legacy_num($rage)) - legacy_num($maxpower));
			legacy_increment_module_pref("ragepower",$rage);
			$percent = floor(legacy_num($rage)/legacy_num($maxpower)*100);
			$buffname = legacy_translate_inline($buffname);
			apply_buff('rage1a', array(
				"name"=>"",
				"startmsg"=>sprintf_translate("$ccode"."You let loose a %s and regenerate `@%s%%$ccode rage!`0",strtolower($buffname),$rage),
				"atkmod"=>1,
				"rounds"=>1,
				"expireafterfight"=>1,
				"schema"=>"module-rage"
			));
			if ($eatkmod < 1) {
			apply_buff('rage1b', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>sprintf_translate("$ccode"."Your %s frightens {badguy}!`0",strtolower($buffname)),
				"roundmsg"=>"$ccode"."{badguy} is frightened!`0",
				"wearoff"=>"$ccode"."{badguy} recovers!`0",
				"badguyatkmod"=>$eatkmod,
				"rounds"=>$rounds,
				"expireafterfight"=>1,
				"schema"=>"module-rage"
			));
			}
			legacy_set_module_pref("cooldown",4);
		break;
	}
?>