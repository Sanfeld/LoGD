<?php
	$ragepower = legacy_get_module_pref("ragepower","rage");
	$lglevel = legacy_get_module_pref("lglevel");
	$l = httpget('l'); //type of attack
	$m = httpget('m'); //level of attack
	if ($lglevel >= 24) {
		if ($lglevel < 48) {
			$costmult = .75;
		}
		elseif ($lglevel < 72) {
			$costmult = .5;
		}
		else {
			$costmult = .25;
		}
	}
	else $costmult = 1;
	switch($l) {
		case 1: //Protection Aura
			switch($m) {
				case 1:
					$buffname = "Protection Aura I";
					$defmod = 1.15;
					$cost = 3;
					break;
				case 2:
					$buffname = "Protection Aura II";
					$defmod = 1.25;
					$cost = 5;
					break;
				case 3:
					$buffname = "Protection Aura III";
					$defmod = 1.35;
					$cost = 7;
					break;
				case 4:
					$buffname = "Protection Aura IV";
					$defmod = 1.5;
					$cost = 10;
					break;
			}
			$cost = legacy_num($cost) * legacy_num( $costmult);
			legacy_increment_module_pref("ragepower",-floor($cost),"rage");
			legacy_set_module_pref("auraactive",1);
			apply_buff('lgaura', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>"$ccode"."An aura of protection surrounds you.`0",
				"roundmsg"=>"$ccode"."Your aura of protection increases your defense.`0",
				"defmod"=>$defmod,
				"rounds"=>-1,
				"cost"=>$cost,
				"schema"=>"module-specialtylastguard"
			));
		break;

		case 2: //Regeneration Aura
			switch($m) {
				case 1:
					$buffname = "Regeneration Aura I";
					$regen = .5;
					$cost = 3;
					break;
				case 2:
					$buffname = "Regeneration Aura II";
					$regen = .75;
					$cost = 5;
					break;
				case 3:
					$buffname = "Regeneration Aura III";
					$regen = 1;
					$cost = 7;
					break;
				case 4:
					$buffname = "Regeneration Aura IV";
					$regen = 1.5;
					$cost = 10;
					break;
			}
			$cost = legacy_num($cost) * legacy_num( $costmult);
			legacy_increment_module_pref("ragepower",-floor($cost),"rage");
			legacy_set_module_pref("auraactive",2);
			apply_buff('lgaura', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>"$ccode"."An aura of regeneration surrounds you.`0",
				"effectmsg"=>"$ccode"."The aura heals you for `@{damage}$ccode health.`0",
				"effectnodmgmsg"=>"$ccode"."You have no wounds to heal.`0",
				"effectfailmsg"=>"$ccode"."You have no wounds to heal.`0",
				"regen"=>legacy_num($regen)*legacy_num($session['user']['level']),
				"aura"=>true,
				"auramsg"=>$ccode."Your {companion}$ccode regenerates for `@{damage}$ccode health due to your healing aura.`0",
				"rounds"=>-1,
				"cost"=>$cost,
				"schema"=>"module-specialtylastguard"
			));
		break;

		case 3: //Command Aura
			switch($m) {
				case 1:
					$buffname = "Command Aura I";
					$dmgbonus = .15;
					$cost = 4;
					break;
				case 2:
					$buffname = "Command Aura II";
					$dmgbonus = .25;
					$cost = 6;
					break;
				case 3:
					$buffname = "Command Aura III";
					$dmgbonus = .35;
					$cost = 9;
					break;
				case 4:
					$buffname = "Command Aura IV";
					$dmgbonus = .5;
					$cost = 12;
					break;
			}
			$cost = legacy_num($cost) * legacy_num( $costmult);
			legacy_increment_module_pref("ragepower",-floor($cost),"rage");
			legacy_set_module_pref("auraactive",3);
			apply_buff('lgaura', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>"$ccode"."A commanding aura surrounds you.`0",
				"effectmsg"=>"$ccode"."The aura allows you to deal `\${damage}$ccode extra damage!`0",
				"effectnodmgmsg"=>"",
				"effectfailmsg"=>"",
				"damageshield"=>-legacy_num($dmgbonus),
				"rounds"=>-1,
				"cost"=>$cost,
				"schema"=>"module-specialtylastguard"
			));
		break;

		case 4: //Deflection Aura
			switch($m) {
				case 1:
					$buffname = "Deflection Aura I";
					$dmgbonus = .1;
					$cost = 6;
					break;
				case 2:
					$buffname = "Deflection Aura II";
					$dmgbonus = .2;
					$cost = 8;
					break;
				case 3:
					$buffname = "Deflection Aura III";
					$dmgbonus = .3;
					$cost = 11;
					break;
				case 4:
					$buffname = "Deflection Aura IV";
					$dmgbonus = .4;
					$cost = 15;
					break;
			}
			$cost = legacy_num($cost) * legacy_num( $costmult);
			legacy_increment_module_pref("ragepower",-floor($cost),"rage");
			legacy_set_module_pref("auraactive",4);
			apply_buff('lgaura', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>"$ccode"."An aura of deflection surrounds you.`0",
				"effectmsg"=>"",
				"effectnodmgmsg"=>"",
				"effectfailmsg"=>"$ccode"."The aura allows you to deflect `@{damage}$ccode of the damage dealt to you!`0",
				"lifetap"=>-legacy_num($dmgbonus),
				"rounds"=>-1,
				"cost"=>$cost,
				"schema"=>"module-specialtylastguard"
			));
		break;

		case 5: //Unactivate Aura	
			legacy_set_module_pref("auraactive",0);			
			apply_buff('lgaura', array(
				"name"=>"",
				"startmsg"=>"$ccode"."Your aura dissipates!`0",
				"atkmod"=>1,
				"rounds"=>1,
				"schema"=>"module-specialtylastguard"
			));
		break;

		case 6: //Shield Bash
			switch($m) {
				case 1:
					$buffname = "Weak Shield Bash";
					$initialdamage = 1.5;
					$edefmod = .8;
					$rounds = 5;
					$cost = 10;
					break;
				case 2:
					$buffname = "Shield Bash";
					$initialdamage = 2.25;
					$edefmod = .7;
					$rounds = 6;
					$cost = 20;
					break;
				case 3:
					$buffname = "Strong Shield Bash";
					$initialdamage = 3;
					$edefmod = .6;
					$rounds = 7;
					$cost = 30;
					break;
				case 4:
					$buffname = "Mighty Shield Bash";
					$initialdamage = 3.75;
					$edefmod = .5;
					$rounds = 8;
					$cost = 40;
					break;
				case 5:
					$buffname = "Almighty Shield Bash";
					$initialdamage = 4.5;
					$edefmod = .4;
					$rounds = 10;
					$cost = 50;
					break;
			}
			legacy_increment_module_pref("ragepower",-legacy_num($cost),"");
			apply_buff('lg6a', array(
				"name"=>"",
				"effectmsg"=>$ccode."You rush up and hit {badguy}$ccode in the face with your shield, dealing `\${damage}$ccode damage.`0",
				"effectnodmgmsg"=>"$ccode{badguy}$ccode is not harmed by your shield.`0",
				"minioncount"=>1,
				"minbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($initialdamage)),
				"maxbadguydamage"=>ceil(legacy_num($session['user']['level'])*legacy_num($initialdamage))+1,
				"rounds"=>1,
				"schema"=>"module-specialtylastguard"
			));
			apply_buff('lg6b', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>"$ccode{badguy}$ccode is stunned by the sudden attack!`0",
				"roundmsg"=>"$ccode{badguy}$ccode is stunned and cannot dodge your attacks as easily.`0",
				"wearoff"=>"$ccode{badguy}$ccode recovers from the stun.`0",
				"badguydefmod"=>$edefmod,
				"rounds"=>$rounds,
				"expireafterfight"=>1,
				"schema"=>"module-specialtylastguard"
			));
			legacy_set_module_pref("cooldown",5);
		break;

		case 7: //Riposte
			switch($m) {
				case 1:
					$buffname = "Weak Riposte";
					$damageshield = .25;
					$rounds = 5;
					$cost = 10;
					break;
				case 2:
					$buffname = "Riposte";
					$damageshield = .5;
					$rounds = 6;
					$cost = 20;
					break;
				case 3:
					$buffname = "Strong Riposte";
					$damageshield = .75;
					$rounds = 7;
					$cost = 30;
					break;
				case 4:
					$buffname = "Mighty Riposte";
					$damageshield = 1;
					$rounds = 8;
					$cost = 40;
					break;
				case 5:
					$buffname = "Almighty Riposte";
					$damageshield = 1.5;
					$rounds = 10;
					$cost = 50;
					break;
			}
			legacy_increment_module_pref("ragepower",-legacy_num($cost),"rage");
			apply_buff('lg7', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>"$ccode"."You ready yourself to return {badguy}$ccode's attacks!`0",
				"effectmsg"=>"$ccode"."You return `\${damage}$ccode damage back to {badguy}$ccode!`0",
				"effectnodmgmsg"=>"$ccode"."You fail to return the attack.`0",
				"effectfailmsg"=>"$ccode"."You fail to return the attack.",
				"wearoff"=>"$ccode"."Your stance begins to falter.`0",
				"damageshield"=>$damageshield,
				"rounds"=>$rounds,
				"expireafterfight"=>1,
				"schema"=>"module-specialtylastguard"
			));
			legacy_set_module_pref("cooldown",5);
		break;

		case 8: //Defensive Stance
			switch($m) {
				case 1:
					$buffname = "Weak Defensive Stance";
					$eatkmod = .85;
					$rounds = 5;
					$cost = 10;
					break;
				case 2:
					$buffname = "Defensive Stance";
					$eatkmod = .7;
					$rounds = 6;
					$cost = 20;
					break;
				case 3:
					$buffname = "Strong Defensive Stance";
					$eatkmod = .55;
					$rounds = 7;
					$cost = 30;
					break;
				case 4:
					$buffname = "Mighty Defensive Stance";
					$eatkmod = .4;
					$rounds = 8;
					$cost = 40;
					break;
				case 5:
					$buffname = "Almighty Defensive Stance";
					$eatkmod = .25;
					$rounds = 10;
					$cost = 50;
					break;
			}
			legacy_increment_module_pref("ragepower",-legacy_num($cost),"rage");
			apply_buff('lg8', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>$ccode."Your defensive stance makes it difficult for {badguy}$ccode to attack you !`0",
				"roundmsg"=>"$ccode{badguy}$ccode cannot find an opening in your stance!`0",
				"wearoff"=>"$ccode{badguy}$ccode destroys your stance with a well timed strike.`0",
				"badguyatkmod"=>$eatkmod,
				"rounds"=>$rounds,
				"expireafterfight"=>1,
				"schema"=>"module-specialtylastguard"
			));
			legacy_set_module_pref("cooldown",5);
		break;

		case 9: //Last Stand
			switch($m) {
				case 1:
					$buffname = "Last Stand";
					$mod = 5;
					$rounds = 3;
					$cost = 35;
					break;
				case 2:
					$buffname = "Very Last Stand";
					$mod = 7.5;
					$rounds = 4;
					$cost = 60;
					break;
				case 3:
					$buffname = "Absolutely Last Stand";
					$mod = 10;
					$rounds = 5;
					$cost = 85;
					break;
			}
			legacy_increment_module_pref("ragepower",-legacy_num($cost),"rage");
			legacy_set_module_pref("laststandtimer",legacy_num($rounds)+1);
			legacy_set_module_pref("laststandlevel",$m);			
			apply_buff('lg9a', array(
				"name"=>"$ccode"."$buffname`0",
				"startmsg"=>$ccode."Sensing the end is near, your body surpasses its own limits; this is truly the `b$buffname`b!`0",
				"roundmsg"=>$ccode."Your power seems unending!`0",
				"wearoff"=>$ccode."Your power fades.....`0",
				"atkmod"=>$mod,
				"defmod"=>$mod,
				"rounds"=>$rounds,
				"schema"=>"module-specialtylastguard"
			));
			legacy_set_module_pref("cooldown",16);
		break;

	}
?>