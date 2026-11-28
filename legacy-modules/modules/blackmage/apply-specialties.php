<?php
	$manapower = legacy_get_module_pref("manapower","mana");
	$bmlevel = legacy_get_module_pref("bmlevel");
	$l = httpget('l'); //type of attack
	$m = httpget('m'); //level of attack
	switch($l) {

		case 1: //Fire Spells
			switch($m) {
				case 1:
					$buffname = "Fire I";
					$initialdamage = 2;
					$burndamage = .25;
					$rounds = 3;
					$cost = 75;
					break;
				case 2:
					$buffname = "Fire II";
					$initialdamage = 3;
					$burndamage = .5;
					$rounds = 4;
					$cost = 125;
					break;
				case 3:
					$buffname = "Fire III";
					$initialdamage = 4;
					$burndamage = .75;
					$rounds = 5;
					$cost = 175;
					break;
				case 4:
					$buffname = "Hellfire";
					$initialdamage = 6;
					$burndamage = 1.25;
					$rounds = 8;
					$cost = 250;
					break;
			}
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('bm1a', array(
				"name"=>"",
				"effectmsg"=>"`\$The fireball explodes on impact, burning {badguy} for `^{damage}`\$ damage.`0",
				"effectnodmgmsg"=>"`\${badguy} is not harmed by the flames.`0",
				"minioncount"=>1,
				"minbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($initialdamage)),
				"maxbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($initialdamage))+1,
				"rounds"=>1,
				"schema"=>"module-specialtyblackmage"
			));
			apply_buff('bm1b', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>"`\${badguy} is hit by a fireball and lights on fire!.`0",
				"effectmsg"=>"`\${badguy} is burned for `^{damage}`\$ damage.`0",
				"effectnodmgmsg"=>"`\${badguy} is not harmed by the flames.`0",
				"wearoff"=>"`\$The fire engulfing {badguy} goes out.`0",
				"minioncount"=>1,
				"minbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($burndamage))-1,
				"maxbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($burndamage))+1,
				"rounds"=>$rounds,
				"expireafterfight"=>1,
				"schema"=>"module-specialtyblackmage"
			));
			legacy_set_module_pref("cooldown",6);
		break;

		case 2: //Ice Spells
			switch($m) {
				case 1:
					$buffname = "Ice I";
					$initialdamage = 1.5;
					$edefmod = .8;
					$rounds = 5;
					$cost = 75;
					break;
				case 2:
					$buffname = "Ice II";
					$initialdamage = 2.25;
					$edefmod = .7;
					$rounds = 6;
					$cost = 125;
					break;
				case 3:
					$buffname = "Ice III";
					$initialdamage = 3;
					$edefmod = .6;
					$rounds = 7;
					$cost = 175;
					break;
				case 4:
					$buffname = "Absolute Zero";
					$initialdamage = 4.5;
					$edefmod = .4;
					$rounds = 10;
					$cost = 250;
					break;
			}
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('bm2a', array(
				"name"=>"",
				"effectmsg"=>"`#Your ice spell shatters, hitting {badguy} for `3{damage}`# damage.`0",
				"effectnodmgmsg"=>"`#{badguy} is not harmed by the ice.`0",
				"minioncount"=>1,
				"minbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($initialdamage)),
				"maxbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($initialdamage))+1,
				"rounds"=>1,
				"schema"=>"module-specialtyblackmage"
			));
			apply_buff('bm2b', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>"`#{badguy} is frozen in ice by your spell!`0",
				"roundmsg"=>"`#{badguy} is frozen in the ice and cannot dodge your attacks easily.`0",
				"wearoff"=>"`#{badguy} breaks out of its icy prison.`0",
				"badguydefmod"=>$edefmod,
				"rounds"=>$rounds,
				"expireafterfight"=>1,
				"schema"=>"module-specialtyblackmage"
			));
			legacy_set_module_pref("cooldown",6);
		break;

		case 3: //Bolt Spells
			switch($m) {
				case 1:
					$buffname = "Bolt I";
					$initialdamage = 3;
					$cost = 75;
					break;
				case 2:
					$buffname = "Bolt II";
					$initialdamage = 4.5;
					$cost = 125;
					break;
				case 3:
					$buffname = "Bolt III";
					$initialdamage = 6;
					$cost = 175;
					break;
				case 4:
					$buffname = "Thor's Hammer";
					$initialdamage = 9;
					$cost = 250;
					break;
			}
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('bm3', array(
				"name"=>"",
				"effectmsg"=>"`^{badguy} is electrocuted by your electriciy for `6{damage}`^ damage.`0",
				"effectnodmgmsg"=>"`^{badguy} is not harmed by the lightning.`0",
				"minioncount"=>1,
				"minbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($initialdamage)),
				"maxbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($initialdamage))+1,
				"rounds"=>1,
				"schema"=>"module-specialtyblackmage"
			));
			legacy_set_module_pref("cooldown",6);
		break;

		case 4: //Bio Spells
			switch($m) {
				case 1:
					$buffname = "Bio I";
					$poisondamage = .5;
					$rounds = 10;
					$cost = 100;
					break;
				case 2:
					$buffname = "Bio II";
					$poisondamage = .75;
					$rounds = 12;
					$cost = 175;
					break;
				case 3:
					$buffname = "Bio III";
					$poisondamage = 1;
					$rounds = 15;
					$cost = 225;
					break;
				case 4:
					$buffname = "Toxic";
					$poisondamage = 1.75;
					$rounds = 25;
					$cost = 300;
					break;
			}
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('bm4', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>"`@{badguy} is afflicted by a deadly poison!`0",
				"effectmsg"=>"`@{badguy} takes `2{damage}`@ damage from the poison.`0",
				"effectnodmgmsg"=>"`\${badguy} is not harmed by the poison.`0",
				"wearoff"=>"`@{badguy} fights off the poison.`0",
				"minioncount"=>1,
				"minbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($poisondamage)*.75),
				"maxbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($poisondamage))+1,
				"rounds"=>$rounds,
				"expireafterfight"=>1,
				"schema"=>"module-specialtyblackmage"
			));
			legacy_set_module_pref("cooldown",8);
		break;

		case 5: //Meteo Spells
			switch($m) {
				case 1:
					$buffname = "Meteo I";
					$damage = 1;
					$meteors = 3;
					$rounds = 5;
					$cost = 300;
					break;
				case 2:
					$buffname = "Meteo II";
					$damage = 1.5;
					$meteors = 5;
					$rounds = 5;
					$cost = 450;
					break;
				case 3:
					$buffname = "Meteo III";
					$damage = 2;
					$meteors = 7;
					$rounds = 5;
					$cost = 600;
					break;
			}
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('bm4', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>"$ccode"."Meteors rain down on {badguy}!`0",
				"effectmsg"=>"`@{badguy} takes `2{damage}`@ damage from a meteor.`0",
				"effectnodmgmsg"=>"`\${badguy} is not harmed by the meteor.`0",
				"wearoff"=>"`@The meteors stop falling.`0",
				"minioncount"=>$meteors,
				"minbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($damage)/2),
				"maxbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($damage)),
				"rounds"=>$rounds,
				"schema"=>"module-specialtyblackmage"
			));
			legacy_set_module_pref("cooldown",15);
		break;
	}
?>