<?php
	$manalevel = legacy_get_module_pref("manalevel");
	$manapower = legacy_get_module_pref("manapower");
	$maxpower = legacy_num(legacy_get_module_setting("minmax")) + legacy_num($manalevel)*legacy_num(legacy_get_module_setting("increment"));
	$l = httpget('l'); //type of attack
	$m = httpget('m'); //level of attack
	switch($l) {
		case 1: //Mana Charge Powers
			switch($m) {
				case 1:
					$mana = 25;
					break;
				case 2:
					$mana = 50;
					break;
				case 3:
					$mana = 100;
					break;
				case 4:
					$mana = 150;
					break;
			}
			if (legacy_num($manapower) + legacy_num($mana) > $maxpower)
				$mana = legacy_num($mana) - legacy_num( (legacy_num($manapower) + legacy_num($mana)) - legacy_num($maxpower));
			legacy_increment_module_pref("manapower",$mana);
			apply_buff('mana1', array(
				"name"=>"",
				"startmsg"=>sprintf_translate("$ccode"."You focus your mind and regenerate `@%s"." $ccode"."mana!`0",$mana),
				"atkmod"=>1,
				"rounds"=>1,
				"expireafterfight"=>1,
				"schema"=>"module-mana"
			));
			legacy_set_module_pref("cooldown",5);
		break;
	}
?>