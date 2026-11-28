<?php
	$manapower = legacy_get_module_pref("manapower","mana");
	$bmlevel = legacy_get_module_pref("ellevel");
	$l = httpget('l'); //type of attack
	$m = httpget('m'); //level of attack
	switch($l) {

		case 1: //Fire Spells
			switch($m) {
				case 1:
					$buffname = "Heatwave";
					$initialdamage = 2;
					$burndamage = .30;
					$rounds = 3;
					$cost = 75;
					break;
				case 2:
					$buffname = "Fireball";
					$initialdamage = 3;
					$burndamage = .60;
					$rounds = 4;
					$cost = 125;
					break;
				case 3:
					$buffname = "Inferno";
					$initialdamage = 4;
					$burndamage = .90;
					$rounds = 5;
					$cost = 175;
					break;
				case 4:
					$buffname = "Flames of Fury";
					$initialdamage = 6;
					$burndamage = 1.20;
					$rounds = 8;
					$cost = 250;
					break;
			}
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('el1a', array(
				"name"=>"",
				"effectmsg"=>"`\$The fireball explodes on impact, burning {badguy} for `^{damage}`\$ damage.`0",
				"effectnodmgmsg"=>"`\${badguy} is not harmed by the flames.`0",
				"minioncount"=>1,
				"minbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($initialdamage)),
				"maxbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($initialdamage))+1,
				"rounds"=>1,
				"schema"=>"module-specialtyelementalist"
			));
			apply_buff('el1b', array(
				"name"=>"$ccode3"."$buffname`0",
				"startmsg"=>"`\${badguy} is hit by a fireball and lights on fire!.`0",
				"effectmsg"=>"`\${badguy} is burned for `^{damage}`\$ damage.`0",
				"effectnodmgmsg"=>"`\${badguy} is not harmed by the flames.`0",
				"wearoff"=>"`\$The fire engulfing {badguy} goes out.`0",
				"minioncount"=>1,
				"minbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($burndamage))-1,
				"maxbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($burndamage))+1,
				"rounds"=>$rounds,
				"expireafterfight"=>1,
				"schema"=>"module-specialtyelementalist"
			));
			legacy_set_module_pref("cooldown",6);
		break;

		case 2: //Water Spells
			switch($m) {
				case 1:
					$buffname = "Flood";
					$initialdamage = 1.5;
                                        $heal=.05;
					$edefmod = .8;
					$rounds = 5;
					$cost = 75;
					break;
				case 2:
					$buffname = "Monsoon";
					$initialdamage = 2.0;
                                        $heal=.10;
					$edefmod = .7;
					$rounds = 6;
					$cost = 125;
					break;
				case 3:
					$buffname = "Tidal Wave";
					$initialdamage = 2.75;
                                        $heal=.15;
					$edefmod = .6;
					$rounds = 7;
					$cost = 175;
					break;
				case 4:
					$buffname = "Tsunami";
					$initialdamage = 3.75;
                                        $heal=.25;
					$edefmod = .5;
					$rounds = 10;
					$cost = 250;
					break;
			}
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('el2a', array(
				"name"=>"",
				"effectmsg"=>"`#Your water spell takes effect, hitting {badguy} for `3{damage}`# damage.`0",
				"effectnodmgmsg"=>"`#{badguy} is not harmed by the water.`0",
				"regen"=>ceil(legacy_num($session['user']['maxhitpoints'])*legacy_num($heal)),
				"minioncount"=>1,
				"minbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($initialdamage)),
				"maxbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($initialdamage))+1,
				"rounds"=>1,
				"schema"=>"module-specialtyelementalist"
			));
			apply_buff('el2b', array(
				"name"=>"$ccode`L"."$buffname`0",
				"startmsg"=>"`#{badguy} is inundated by your spell!`0",
				"roundmsg"=>"`#{badguy} is floundering and cannot dodge your attacks easily.`0",
				"wearoff"=>"`#{badguy} escapes from your water spell.`0",
				"badguydefmod"=>$edefmod,
				"rounds"=>$rounds,
				"expireafterfight"=>1,
				"schema"=>"module-specialtyelementalist"
			));
			legacy_set_module_pref("cooldown",6);
		break;

		case 3: //Earth Spells
			switch($m) {
				case 1:
					$buffname = "Mudslide";
					$initialdamage = 3;
					$cost = 75;
					break;
				case 2:
					$buffname = "Boulder Bash";
					$initialdamage = 4.0;
					$cost = 125;
					break;
				case 3:
					$buffname = "Avalanche";
					$initialdamage = 5.25;
					$cost = 175;
					break;
				case 4:
					$buffname = "Earthquake";
					$initialdamage = 7;
					$cost = 250;
					break;
			}
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('el3', array(
				"name"=>"",
				"effectmsg"=>"`^{badguy} is overwhelmed by your control of Earth for `6{damage}`^ damage.`0",
				"effectnodmgmsg"=>"`^{badguy} is not harmed by the Earth.`0",
				"minioncount"=>1,
				"minbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($initialdamage)),
				"maxbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($initialdamage))+1,
				"rounds"=>1,
				"schema"=>"module-specialtyelementalist"
			));
			legacy_set_module_pref("cooldown",6);
		break;

		case 4: //Air Spells
			switch($m) {
				case 1:
					$buffname = "Cyclone";
					$airdamage = .5;
                                        $defmod= .10;
					$rounds = 10;
					$cost = 100;
					break;
				case 2:
					$buffname = "Hurricane";
					$airdamage = .8;
                                        $defmod = .35;
					$rounds = 12;
					$cost = 175;
					break;
				case 3:
					$buffname = "Wind Blade";
					$airdamage = 1.1;
                                        $defmod = .50;
					$rounds = 15;
					$cost = 225;
					break;
				case 4:
					$buffname = "Vacuum";
					$airdamage = 1.7;
                                        $defmod = .75;
					$rounds = 25;
					$cost = 300;
					break;
			}
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('el4', array(
				"name"=>"$ccode6"."$buffname`0",
				"startmsg"=>"`@{badguy} is blown away!`0",
				"effectmsg"=>"`@{badguy} takes `2{damage}`@ damage from the wind.`0",
				"effectnodmgmsg"=>"`\${badguy} is not harmed by the wind.`0",
				"wearoff"=>"`@{badguy} fights off the wind.`0",
                                "defmod"=>$defmod,
				"minioncount"=>1,
				"minbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($airdamage)*.75),
				"maxbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($airdamage))+1,
				"rounds"=>$rounds,
				"expireafterfight"=>1,
				"schema"=>"module-specialtyelementalist"
			));
			legacy_set_module_pref("cooldown",8);
		break;

		case 5: //Lightning Spells
			switch($m) {
				case 1:
					$buffname = "Shock";
					$damage = 1;
					$shock = 3;
					$rounds = 5;
					$cost = 300;
					break;
				case 2:
					$buffname = "Jolt";
					$damage = 1.5;
					$shock = 5;
					$rounds = 5;
					$cost = 450;
					break;
				case 3:
					$buffname = "Thunderbolt";
					$damage = 2;
					$shock = 7;
					$rounds = 5;
					$cost = 600;
					break;
			}
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('el4', array(
				"name"=>"$ccode7"."$buffname`0",
				"startmsg"=>"$ccode"."Electricity emanates from your body and shocks {badguy}!`0",
				"effectmsg"=>"`@{badguy} takes `2{damage}`@ damage from electricity.`0",
				"effectnodmgmsg"=>"`\${badguy} is not harmed by the electricity.`0",
				"wearoff"=>"`@The electricity emanating from your body fades.`0",
				"minioncount"=>$shock,
				"minbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($damage)/2),
				"maxbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($damage)),
				"rounds"=>$rounds,
				"schema"=>"module-specialtyelementalist"
			));
			legacy_set_module_pref("cooldown",15);
		break;
	}
?>