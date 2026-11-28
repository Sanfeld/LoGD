<?php
		legacy_increment_module_pref("ellevelpoints",1);
		if (legacy_num(legacy_get_module_pref("ellevelpoints")) % legacy_num(legacy_get_module_setting("ellevelincrement")) == 0) {
			legacy_increment_module_pref("ellevel",1);
			$ellevel = legacy_get_module_pref("ellevel");
			output("`lYour `5Elementalist `lClass Proficiency Rating has risen to `^%s`l!`0`n",$ellevel);
			switch($ellevel) {
				case 2:
					output("`lYou have learned the spell $ccode4"."Flood`l!`0`n");
					break;
				case 4:
					output("`lYou have learned the spell $ccode5"."Mudslide`l!`0`n");
					break;
				case 6:
					output("`lYou have learned the spell $ccode6"."Cyclone`l!`0`n");
					break;
				case 8:
					output("`lYou will now regenerate mana at a rate of $ccode"."125%`l!`0`n");
					break;
				case 10:
					output("`lYou have raised your skills to the level of a $ccode"."Novice Elementalist`l!`0`n");
					apply_buff('elbuff', array(
						"name"=>"$ccode"."Novice Elementalist`0",
						"atkmod"=>1.03,
						"defmod"=>1.03,
						"rounds"=>-1,
						"schema"=>"module-specialtyelemental"
					));
					break;
				case 11: case 12: 
					output("`lYou did not learn a new skill this level, you will gain a new skill in $ccode"."%s`l levels.`0`n",14-legacy_num($ellevel));
					break;
				case 14:
					output("`lYou have improved your skills with the spell $ccode3"."Heatwave`l and mastered $ccode3"."Fireball`l!`0`n");
					break;
				case 16:
					output("`lYou have improved your skills with the spell $ccode4"."Flood`l and mastered $ccode4"."Monsoon`l!`0`n");
					break;
				case 18:
					output("`lYou have improved your skills with the spell $ccode5"."Mudslide`l and mastered $ccode5"."Boulder Bash`l!`0`n");
					break;
				case 20:
					output("`lYou have improved your skills with the spell $ccode6"."Cyclone`l and mastered $ccode6"."Hurricane`l!`0`n");
					break;
				case 22:
					output("`lYou will now regenerate mana at a rate of $ccode"."150%`l!`0`n");
					break;
				case 24:
					output("`lYou have raised your skills to the level of an $ccode"."Adept Elementalist`l!`0`n");
					apply_buff('elbuff', array(
						"name"=>"$ccode"."Adept Elementalist`0",
						"atkmod"=>1.05,
						"defmod"=>1.05,
						"rounds"=>-1,
						"schema"=>"module-specialtyelemental"
					));
					break;
				case 25: case 26: 
					output("`lYou did not learn a new skill this level, you will gain a new skill in $ccode"."%s`l levels.`0`n",28-legacy_num($ellevel));
					break;
				case 28:
					output("`lYou have learned the spell $ccode"."Shock`l!`0`n");
					break;
				case 30:
					output("`lYou have improved your skills with the spell $ccode3"."Fireball`l and mastered $ccode3"."Inferno`l!`0`n");
					break;
				case 32:
					output("`lYou have improved your skills with the spell $ccode4"."Monsoon`l and mastered $ccode4"."Tidal Wave`l!`0`n");
					break;
				case 34:
					output("`lYou have improved your skills with the spell $ccode5"."Boulder Bash`l and mastered $ccode5"."Avalanche`l!`0`n");
					break;
				case 36:
					output("`lYou have improved your skills with the spell $ccode6"."Hurricane`l and mastered $ccode6"."Wind Blade`l!`0`n");
					break;
				case 38:
					output("`lYou will now regenerate mana at a rate of $ccode"."175%`l!`0`n");
					break;
				case 40:
					output("`lYou have raised your skills to the level of a $ccode"."Master Elementalist`l!`0`n");
					apply_buff('elbuff', array(
						"name"=>"$ccode"."Master Elementalist`0",
						"atkmod"=>1.08,
						"defmod"=>1.08,
						"rounds"=>-1,
						"schema"=>"module-specialtyelemental"
					));
					break;
				case 41: case 42:
					output("`lYou did not learn a new skill this level, you will gain a new skill in $ccode"."%s`l levels.`0`n",44-legacy_num($ellevel));
					break;
				case 44:
					output("`lYou have improved your skills with the spell $ccode7"."Shock`l and mastered $ccode7"."Jolt`l!`0`n");
					break;
				case 45: case 46: 
					output("`lYou did not learn a new skill this level, you will gain a new skill in $ccode"."%s`l levels.`0`n",48-legacy_num($ellevel));
					break;
				case 48:
					output("`lYou have improved your skills with the spell $ccode3"."Inferno`l and mastered $ccode3"."Flames of Fury`l!`0`n");
					break;
				case 50:
					output("`lYou have improved your skills with the spell $ccode4"."Tidal Wave`l and mastered $ccode4"."Tsunami`l!`0`n");
					break;
				case 52:
					output("`lYou have improved your skills with the spell $ccode5"."Avalanche`l and mastered $ccode5"."Earthquake`l!`0`n");
					break;
				case 54:
					output("`lYou have improved your skills with the spell $ccode6"."Wind Blade`l and mastered $ccode6"."Vacuum`l!`0`n");
					break;
				case 56:
					output("`lYou will now regenerate mana at a rate of $ccode"."200%`l!`0`n");
					output("`lYou have raised your skills to the level of a $ccode"."Grand Master Elementalist`l!`0`n");
					apply_buff('elbuff', array(
						"name"=>"$ccode"."Grand Master Elementalist`0",
						"atkmod"=>1.1,
						"defmod"=>1.1,
						"rounds"=>-1,
						"schema"=>"module-specialtyelemental"
					));
					break;
				case 57: case 58: case 59: case 60: case 61: case 62:
					output("`lYou did not learn a new skill this level, you will gain a new skill in $ccode"."%s`l levels.`0`n",64-legacy_num($ellevel));
					break;
				case 64:
					output("`lYou have improved your skills with the spell $ccode7"."Jolt`l and mastered $ccode7"."Thunderbolt`l!`0`n");
					break;
				default:
					if ($ellevel > 64)
						output("`lYou are the ultimate Elementalist; there is nothing more for you to learn!`0`n");
					else
						output("`lYou did not learn a new skill this level, you will gain a new skill in $ccode"."1`l level.`0`n");
					break;
			}
		}
		else {
			output("`lYour `5Elementalist `labilities are slowly rising.`0`n");
		}
?>