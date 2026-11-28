<?php
	$manapower = legacy_get_module_pref("manapower","mana");
	$wmlevel = legacy_get_module_pref("wmlevel");
	$l = httpget('l'); //type of attack
	$m = httpget('m'); //level of attack
	switch($l) {
		case 1: //Cure Spells
			switch($m) {
				case 1:
					$heal = .15;
					$cost = 50;
					break;
				case 2:
					$heal = .25;
					$cost = 75;
					break;
				case 3:
					$heal = .35;
					$cost = 125;
					break;
				case 4:
					$heal = .5;
					$cost = 175;
					break;
			}
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('wm1', array(
				"name"=>"",
				"startmsg"=>"$ccode"."The warm light of healing envelops you.`0",
				"effectmsg"=>"$ccode"."You are healed for `@{damage}$ccode damage.`0",
				"effectnodmgmsg"=>"$ccode"."You have no wounds to heal`0",
				"effectfailmsg"=>"$ccode"."You have no wounds to heal`0",
				"regen"=>ceil(legacy_num($session['user']['maxhitpoints'])*legacy_num($heal)),
				"rounds"=>1,
				"schema"=>"module-specialtywhitemage"
			));
			legacy_set_module_pref("cooldown",3);
		break;

		case 2: //Protect Spells
			switch($m) {
				case 1:
					$buffname = "Protect I";
					$defmod = 1.25;
					$rounds = 5;
					$cost = 75;
					break;
				case 2:
					$buffname = "Protect II";
					$defmod = 1.35;
					$rounds = 7;
					$cost = 150;
					break;
				case 3:
					$buffname = "Protect III";
					$defmod = 1.5;
					$rounds = 10;
					$cost = 225;
					break;
			}
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('wm2', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>"$ccode"."A shield of force surrounds you.`0",
				"roundmsg"=>"$ccode"."Your shield of force absorbs part of the enemy's attack.`0",
				"wearoff"=>"$ccode"."Your shield of force fades.`0",
				"defmod"=>$defmod,
				"rounds"=>$rounds,
				"schema"=>"module-specialtywhitemage"
			));
			legacy_set_module_pref("cooldown",4);
		break;

		case 3: //Inner Fire Spells
			switch($m) {
				case 1:
					$buffname = "Inner Spark";
					$atkmod = 1.1;
					$rounds = 5;
					$cost = 75;
					break;
				case 2:
					$buffname = "Inner Fire";
					$atkmod = 1.15;
					$rounds = 7;
					$cost = 125;
					break;
				case 3:
					$buffname = "Inner Flame";
					$atkmod = 1.25;
					$rounds = 10;
					$cost = 175;
					break;
			}
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('wm3', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>"$ccode"."Your soul ignites with passion!`0",
				"roundmsg"=>"$ccode"."Your soul burns with passion!`0",
				"wearoff"=>"$ccode"."Your passion dies down.`0",
				"effectmsg"=>"$ccode"."You absorb `@{damage}$ccode damage from your attack.`0",
				"effectnodmgmsg"=>"$ccode"."You cannot absorb damage if you are not hurt.`0",
				"effectfailmsg"=>"",
				"atkmod"=>$atkmod,
				"lifetap"=>.1,
				"rounds"=>$rounds,
				"schema"=>"module-specialtywhitemage"
			));
			legacy_set_module_pref("cooldown",6);
		break;

		case 4: //Regen Spells
			switch($m) {
				case 1:
					$buffname = "Regen I";
					$regen = .75;
					$rounds = 5;
					$cost = 100;
					break;
				case 2:
					$buffname = "Regen II";
					$regen = 1.5;
					$rounds = 10;
					$cost = 200;
					break;
			}
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('wm4', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>"$ccode"."The light begins to heal your wounds.`0",
				"effectmsg"=>"$ccode"."The light heals you for `@{damage}$ccode health.`0",
				"effectnodmgmsg"=>"$ccode"."You have no wounds to heal.`0",
				"effectfailmsg"=>"$ccode"."You have no wounds to heal.`0",
				"wearoff"=>"$ccode"."You stop healing.`0",
				"regen"=>legacy_num($regen)*legacy_num($session['user']['level']),
				"rounds"=>$rounds,
				"schema"=>"module-specialtywhitemage"
			));
			legacy_set_module_pref("cooldown",6);
		break;

		case 5: //Shrink Spells
			switch($m) {
				case 1:
					$buffname = "Shrink";
					$mod = .75;
					$rounds = 5;
					$cost = 175;
					break;
				case 2:
					$buffname = "Mini";
					$mod = .5;
					$rounds = 8;
					$cost = 250;
					break;
			}
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('wm5', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>"$ccode"."{badguy} shrinks to a fraction of its size!`0",
				"roundmsg"=>"$ccode"."{badguy}'s shrunken state hampers its actions.`0",
				"wearoff"=>"$ccode"."{badguy} returns to normal size.`0",
				"badguyatkmod"=>$mod,
				"badguydefmod"=>$mod,
				"rounds"=>$rounds,
				"expireafterfight"=>1,
				"schema"=>"module-specialtywhitemage"
			));
			legacy_set_module_pref("cooldown",6);
		break;

		case 6: //Reflect Spells
			switch($m) {
				case 1:
					$buffname = "Reflect I";
					$defmod = 1.1;
					$damageshield = .5;
					$rounds = 4;
					$cost = 250;
					break;
				case 2:
					$buffname = "Reflect II";
					$defmod = 1.15;
					$damageshield = 1;
					$rounds = 6;
					$cost = 350;
					break;
			}
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('wm2', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>"$ccode"."A mirror of force surrounds you!`0",
				"effectmsg"=>"$ccode"."The mirror of force reflects `\${damage}$ccode damage back to {badguy}!`0",
				"effectnodmgmsg"=>"$ccode"."The mirror of force fails to reflect the attack.`0",
				"effectfailmsg"=>"$ccode"."The mirror of force fails to reflect the attack.",
				"wearoff"=>"$ccode"."Your mirror of force fades.`0",
				"defmod"=>$defmod,
				"damageshield"=>$damageshield,
				"rounds"=>$rounds,
				"schema"=>"module-specialtywhitemage"
			));
			legacy_set_module_pref("cooldown",8);
		break;

		case 7: //Renew
			$cost = 450;
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('wm7', array(
				"name"=>"",
				"startmsg"=>"$ccode"."Your body glows radiantly with healing light!`0",
				"effectmsg"=>"$ccode"."You are healed for `@{damage}$ccode damage.`0",
				"effectnodmgmsg"=>"$ccode"."You have no wounds to heal`0",
				"effectfailmsg"=>"$ccode"."You have no wounds to heal`0",
				"regen"=>ceil($session['user']['maxhitpoints']),
				"rounds"=>1,
				"schema"=>"module-specialtywhitemage"
			));
			legacy_set_module_pref("cooldown",12);
		break;

		case 8: //Holy
			$buffname = "Holy";
			$initialdamage = 15;
			$eatkmod = .5;
			$rounds = 10;
			$cost = 650;
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('wm8a', array(
				"name"=>"",
				"effectmsg"=>"$ccode"."All light in the surrounding area is drawn to {badguy} for a split second, then explodes in a light show of white magic, causing `\${damage}$ccode damage!!`0",
				"effectnodmgmsg"=>"$ccode{badguy} is not harmed by the light.`0",
				"effectfailmsg"=>"$ccode{badguy} is not harmed by the light.`0",
				"minioncount"=>1,
				"minbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($initialdamage)),
				"maxbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($initialdamage))+1,
				"rounds"=>1,
				"schema"=>"module-specialtywhitemage"
			));
			apply_buff('wm8b', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>"$ccode{badguy} is blinded by the flash of light!`0",
				"roundmsg"=>"$ccode{badguy} is temporarily blinded and cannot see to attack!`0",
				"wearoff"=>"$ccode{badguy} can see clearly again.`0",
				"badguyatkmod"=>$eatkmod,
				"rounds"=>$rounds,
				"expireafterfight"=>1,
				"schema"=>"module-specialtywhitemage"
			));
			legacy_set_module_pref("cooldown",16);
		break;


	}
?>