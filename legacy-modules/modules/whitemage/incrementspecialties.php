<?php
	legacy_increment_module_pref("wmlevelpoints",1);
	if (legacy_num(legacy_get_module_pref("wmlevelpoints")) % legacy_num(legacy_get_module_setting("wmlevelincrement")) == 0) {
		legacy_increment_module_pref("wmlevel",1);
		$wmlevel = legacy_get_module_pref("wmlevel");
		output("`!Your `5White Mage `!Class Proficiency Rating has risen to `^%s`!!`0`n",$wmlevel);
		switch($wmlevel) {
		case 2:
			output("`!You have learned the spell $ccode"."Protect I`!!`0`n");
			break;
		case 4:
			output("`!You have learned the spell $ccode"."Inner Spark`!!`0`n");
			break;
		case 6:
			output("`!You have learned the spell $ccode"."Regen I`!!`0`n");
			break;
		case 8:
			output("`!You will now regenerate mana at a rate of $ccode"."125%`!!`0`n");
			break;
		case 10:
			output("`!You have raised your skills to the level of a $ccode"."Novice White Mage`!!`0`n");
			apply_buff('wmbuff', array(
				"name"=>"$ccode"."Novice White Mage`0",
				"atkmod"=>1.03,
				"defmod"=>1.03,
				"rounds"=>-1,
				"schema"=>"module-specialtywhitemage"
			));
			break;
		case 11: case 12: 
			output("`!You did not learn a new skill this level, you will gain a new skill in $ccode"."%s`! levels.`0`n",14-legacy_num($wmlevel));
			break;
		case 14:
			output("`!You have improved your skills with the spell $ccode"."Cure I`! and mastered $ccode"."Cure II`!!`0`n");
			break;
		case 16:
			output("`!You have learned the spell $ccode"."Shrink`!!`0`n");
			break;
		case 18:
			output("`!You have improved your skills with the spell $ccode"."Inner Spark`! and mastered $ccode"."Inner Fire`!!`0`n");
			break;
		case 20:
			output("`!You have improved your skills with the spell $ccode"."Protect I`! and mastered $ccode"."Protect II`!!`0`n");
			break;
		case 22:
			output("`!You will now regenerate mana at a rate of $ccode"."150%`!!`0`n");
			break;
		case 24:
			output("`!You have raised your skills to the level of an $ccode"."Adept White Mage`!!`0`n");
			apply_buff('wmbuff', array(
				"name"=>"$ccode"."Adept White Mage`0",
				"atkmod"=>1.05,
				"defmod"=>1.05,
				"rounds"=>-1,
				"schema"=>"module-specialtywhitemage"
			));
			break;
		case 25: case 26: 
			output("`!You did not learn a new skill this level, you will gain a new skill in $ccode"."%s`! levels.`0`n",28-legacy_num($wmlevel));
			break;
		case 28:
			output("`!You have learned the spell $ccode"."Reflect I`!!`0`n");
			break;
		case 30:
			output("`!You have improved your skills with the spell $ccode"."Cure II`! and mastered $ccode"."Cure III`!!`0`n");
			break;
		case 32:
			output("`!You have improved your skills with the spell $ccode"."Regen I`! and mastered $ccode"."Regen II`!!`0`n");
			break;
		case 34:
			output("`!You have improved your skills with the spell $ccode"."Inner Fire`! and mastered $ccode"."Inner Flame`!!`0`n");
			break;
		case 36:
			output("`!You have improved your skills with the spell $ccode"."Shrink`! and mastered $ccode"."Mini`!!`0`n");
			break;
		case 38:
			output("`!You will now regenerate mana at a rate of $ccode"."175%`!!`0`n");
			break;
		case 40:
			output("`!You have raised your skills to the level of a $ccode"."Master White Mage`!!`0`n");
			apply_buff('wmbuff', array(
				"name"=>"$ccode"."Master White Mage`0",
				"atkmod"=>1.08,
				"defmod"=>1.08,
				"rounds"=>-1,
				"schema"=>"module-specialtywhitemage"
			));
			break;
		case 41: case 42:
			output("`!You did not learn a new skill this level, you will gain a new skill in $ccode"."%s`! levels.`0`n",44-legacy_num($wmlevel));
			break;
		case 44:
			output("`!You have improved your skills with the spell $ccode"."Protect II`! and mastered $ccode"."Protect III`!!`0`n");
			break;
		case 45: case 46: 
			output("`!You did not learn a new skill this level, you will gain a new skill in $ccode"."%s`! levels.`0`n",48-legacy_num($wmlevel));
			break;
		case 48:
			output("`!You have improved your skills with the spell $ccode"."Reflect I`! and mastered $ccode"."Reflect II`!!`0`n");
			break;
		case 50:
			output("`!You have improved your skills with the spell $ccode"."Cure III`! and mastered $ccode"."Cure IV`!!`0`n");
			break;
		case 52:
			output("`!You have learned the spell $ccode"."Renew`!!`0`n");
			break;
		case 53: case 54:
			output("`!You did not learn a new skill this level, you will gain a new skill in $ccode"."%s`! levels.`0`n",56-legacy_num($wmlevel));
			break;
		case 56:
			output("`!You will now regenerate mana at a rate of $ccode"."200%`!!`0`n");
			output("`!You have raised your skills to the level of a $ccode"."Grand Master White Mage`!!`0`n");
			apply_buff('wmbuff', array(
				"name"=>"$ccode"."Grand Master White Mage`0",
				"atkmod"=>1.1,
				"defmod"=>1.1,
				"rounds"=>-1,
				"schema"=>"module-specialtywhitemage"
			));
			break;
		case 57: case 58: case 59: case 60: case 61: case 62:
			output("`!You did not learn a new skill this level, you will gain a new skill in $ccode"."%s`! levels.`0`n",64-legacy_num($wmlevel));
			break;
		case 64:
			output("`!You have learned the spell $ccode"."Holy`!!`0`n");
			break;
		default:
			if ($wmlevel > 64)
				output("`!You are the ultimate White Mage; there is nothing more for you to learn!`0`n");
			else
				output("`!You did not learn a new skill this level, you will gain a new skill in $ccode"."1`! level.`0`n");
			break;
		}
	}
	else {
		output("`!Your `5White Mage `!abilities are slowly rising.`0`n");
	}
?>