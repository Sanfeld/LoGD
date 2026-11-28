<?php
	$ragepower = legacy_get_module_pref("ragepower","rage");
	$bslevel = legacy_get_module_pref("bslevel");
	$l = httpget('l'); //type of attack
	$m = httpget('m'); //level of attack

	switch($l) {

		case 1: //Berserk
			switch($m) {
				case 1:
					$buffname = "Weak Berserk";
					$mod = 1.15;
					$rounds = 5;
					$cost = 10;
					break;
				case 2:
					$buffname = "Berserk";
					$mod = 1.25;
					$rounds = 5;
					$cost = 20;
					break;
				case 3:
					$buffname = "Strong Berserk";
					$mod = 1.35;
					$rounds = 5;
					$cost = 30;
					break;
				case 4:
					$buffname = "Mighty Berserk";
					$mod = 1.45;
					$rounds = 5;
					$cost = 40;
					break;
				case 5:
					$buffname = "Almighty Berserk";
					$mod = 1.6;
					$rounds = 5;
					$cost = 50;
					break;
			}
			legacy_increment_module_pref("ragepower",-legacy_num($cost),"rage");
			legacy_set_module_pref("berserktimer",legacy_num($rounds)+1);
			legacy_set_module_pref("berserklevel",$m);			
			apply_buff('bs1a', array(
				"name"=>$ccode."$buffname`0",
				"startmsg"=>$ccode."You fly into an unstoppable rage!`0",
				"roundmsg"=>$ccode."Your rage seems unending!`0",
				"wearoff"=>$ccode."Your rage fades.....`0",
				"atkmod"=>$mod,
				"defmod"=>$mod,
				"rounds"=>$rounds,
				"schema"=>"module-specialtyberserker"
			));
			legacy_set_module_pref("cooldown",5);
		break;

		case 2: //Dual Wield
			switch($m) {
				case 1:
					$buffname = "Weak Dual Wield";
					$dmgbonus = .2;
					$cost = 10;
					break;
				case 2:
					$buffname = "Dual Wield";
					$dmgbonus = .4;
					$cost = 20;
					break;
				case 3:
					$buffname = "Strong Dual Wield";
					$dmgbonus = .6;
					$cost = 30;
					break;
				case 4:
					$buffname = "Mighty Dual Wield";
					$dmgbonus = .8;
					$cost = 40;
					break;
				case 5:
					$buffname = "Almighty Dual Wield";
					$dmgbonus = 1;
					$cost = 50;
					break;
			}
			legacy_increment_module_pref("ragepower",-legacy_num($cost),"rage");
			apply_buff('bs2', array(
				"name"=>$ccode."$buffname`0",
				"startmsg"=>$ccode."You unsheathe your second weapon.`0",
				"effectmsg"=>$ccode."You deal `\${damage}$ccode damage with your off-hand!`0",
				"effectnodmgmsg"=>"",
				"effectfailmsg"=>"",
				"wearoff"=>$ccode."You put your second weapon back in its sheathe",
				"damageshield"=>-legacy_num($dmgbonus),
				"rounds"=>5,
				"schema"=>"module-specialtyberserker"
			));
			legacy_set_module_pref("cooldown",5);
		break;

		case 3: //Offensive Stance
			switch($m) {
				case 1:
					$buffname = "Weak Offensive Stance";
					$edefmod = .85;
					$rounds = 5;
					$cost = 10;
					break;
				case 2:
					$buffname = "Offensive Stance";
					$edefmod = .7;
					$rounds = 6;
					$cost = 20;
					break;
				case 3:
					$buffname = "Strong Offensive Stance";
					$edefmod = .55;
					$rounds = 7;
					$cost = 30;
					break;
				case 4:
					$buffname = "Mighty Offensive Stance";
					$edefmod = .4;
					$rounds = 8;
					$cost = 40;
					break;
				case 5:
					$buffname = "Almighty Offensive Stance";
					$edefmod = .25;
					$rounds = 10;
					$cost = 50;
					break;
			}
			legacy_increment_module_pref("ragepower",-legacy_num($cost),"rage");
			apply_buff('bs3', array(
				"name"=>$ccode."$buffname`0",
				"startmsg"=>$ccode."Your Offensive stance makes it easy for you to spot openings in {badguy}'s$ccode attack patterns!`0",
				"roundmsg"=>"$ccode{badguy}$ccode is wide open to your attacks!`0",
				"wearoff"=>"$ccode{badguy}$ccode destroys your stance with a well timed strike.`0",
				"badguydefmod"=>$edefmod,
				"rounds"=>$rounds,
				"expireafterfight"=>1,
				"schema"=>"module-specialtyberserker"
			));
			legacy_set_module_pref("cooldown",6);
		break;


		case 4: //Strength
			switch($m) {
				case 1:
					$buffname = "Increased Strength";
					$atkmod = 1.15;
					$cost = 15;
					break;
				case 2:
					$buffname = "Inhuman Strength";
					$atkmod = 1.3;
					$cost = 30;
					break;
				case 3:
					$buffname = "Epic Strength";
					$atkmod = 1.45;
					$cost = 45;
					break;
				case 4:
					$buffname = "Almighty Strength";
					$atkmod = 1.6;
					$cost = 60;
					break;
			}
			legacy_increment_module_pref("ragepower",-floor($cost),"rage");
			apply_buff('bs4', array(
				"name"=>$ccode."$buffname`0",
				"startmsg"=>$ccode."You reach deep inside you and unleash incredible strength.`0",
				"roundmsg"=>$ccode."Your muscles are rippling.`0",
				"wearoff"=>$ccode."Your strength returns to normal.`0",
				"atkmod"=>$atkmod,
				"rounds"=>5,
				"schema"=>"module-specialtyberserker"
			));
			legacy_set_module_pref("cooldown",4);
		break;

		case 5: //Whirlwind Spells
			switch($m) {
				case 1:
					$buffname = "Weak Whirlwind";
					$initialdamage = 1;
					$minions = 6;
					$rounds = 2;
					$cost = 15;
					break;
				case 2:
					$buffname = "Whirlwind";
					$initialdamage = 1.25;
					$minions = 5;
					$rounds = 3;
					$cost = 30;
					break;
				case 3:
					$buffname = "Strong Whirlwind";
					$initialdamage = 1.5;
					$minions = 4;
					$rounds = 4;
					$cost = 45;
					break;
				case 4:
					$buffname = "Almighty Whirlwind";
					$initialdamage = 1.75;
					$minions = 3;
					$rounds = 5;
					$cost = 60;
					break;
			}
			legacy_increment_module_pref("manapower",-legacy_num($cost),"mana");
			apply_buff('bs5', array(
				"name"=>"",
				"effectmsg"=>$ccode."{badguy}$ccode takes `\${damage}$ccode damage from `i$buffname`i.`0",
				"effectnodmgmsg"=>$ccode."{badguy}$ccode is not harmed by the whirlwind.`0",
				"minioncount"=>ceil(legacy_num($session['user']['level'])/legacy_num($minions)),
				"minbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($initialdamage)),
				"maxbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($initialdamage))+1,
				"rounds"=>$rounds,
				"schema"=>"module-specialtyberserker"
			));
			legacy_set_module_pref("cooldown",6);
		break;

		case 6: //Ignore Wounds
			switch($m) {
				case 1:
					$buffname = "Ignore Light Wounds";
					$dmgbonus = .2;
					$cost = 20;
					break;
				case 2:
					$buffname = "Ignore Minor Wounds";
					$dmgbonus = .3;
					$cost = 30;
					break;
				case 3:
					$buffname = "Ignore Major Wounds";
					$dmgbonus = .4;
					$cost = 40;
					break;
				case 4:
					$buffname = "Ignore Critical Wounds";
					$dmgbonus = .55;
					$cost = 50;
					break;
			}
			legacy_increment_module_pref("ragepower",-floor($cost),"rage");
			apply_buff('bs6', array(
				"name"=>$ccode."$buffname`0",
				"startmsg"=>$ccode."Your trained body blocks out incoming pain.`0",
				"effectmsg"=>"",
				"effectnodmgmsg"=>"",
				"effectfailmsg"=>$ccode."You shrug off `@{damage}$ccode of the damage dealt to you!`0",
				"lifetap"=>-legacy_num($dmgbonus),
				"rounds"=>5,
				"schema"=>"module-specialtyberserker"
			));
			legacy_set_module_pref("cooldown",4);
		break;
		
		case 7: //Crushing Blow
			switch($m) {
				case 1:
					$buffname = "Crushing Blow";
					$mod = 5;
					$cost = 35;
					break;
				case 2:
					$buffname = "Destructive Blow";
					$mod = 7.5;
					$cost = 60;
					break;
				case 3:
					$buffname = "Devastating Blow";
					$mod = 10;
					$cost = 85;
					break;
			}
			legacy_increment_module_pref("ragepower",-legacy_num($cost),"rage");
			apply_buff('bs7', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>$ccode."You focus all your strength into your next blow!`0",
				"atkmod"=>$mod,
				"defmod"=>$mod,
				"rounds"=>1,
				"schema"=>"module-specialtyberserker"
			));
			legacy_set_module_pref("cooldown",11);
		break;

	}
?>