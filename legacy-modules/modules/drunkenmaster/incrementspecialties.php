<?php
		legacy_increment_module_pref("dmlevelpoints",1);
		if (legacy_num(legacy_get_module_pref("dmlevelpoints")) % legacy_num(legacy_get_module_setting("dmlevelincrement")) == 0) {
			legacy_increment_module_pref("dmlevel",1);
			$dmlevel = legacy_get_module_pref("dmlevel");
			output("`lYour `5Drunken Master `lClass Proficiency Rating has risen to `^%s`l!`0`n",$dmlevel);
			switch($dmlevel) {
				case 2:
					output("`lYou have learned the ability $ccode"."Basic Drunken Movement`l!`0`n");
					break;
				case 4:
					output("`lYou have learned the ability $ccode"."Basic Drunken Boxing`l!`0`n");
					break;
				case 6:
					output("`lYou have raised your skills to the level of a $ccode"."Novice Drunken Master`l!`0`n");
					apply_buff('dmbuff', array(
						"name"=>"$ccode"."Novice Drunken Master`0",
						"atkmod"=>1.03,
						"defmod"=>1.03,
						"rounds"=>-1,
						"schema"=>"module-specialtydrunkenmaster"
					));
					break;
				case 8:
					output("`lYou have learned the ability $ccode"."Breathe Fire`l!`0`n");
					output("`lYou will now stay $ccode"."partially drunk`l all the time!`0`n");
					$drunkeness = legacy_get_module_pref("drunkeness","drinks");
					$maxpower = legacy_get_module_setting("maxdrunk","drinks");
					if ($drunkeness < floor(legacy_num($maxpower)/3)) 
						legacy_set_module_pref("drunkeness",floor(legacy_num($maxpower)/3),"drinks");
					break;
				case 10:
					output("`lYou have improved your skills with the ability $ccode"."Minor Alcohol Healing`l and mastered $ccode"."Alcohol Healing`l!`0`n");
					break;
				case 12:
					output("`lYou have improved your skills with the ability $ccode"."Basic Drunken Movement`l and mastered $ccode"."Drunken Movement`l!`0`n");
					break;
				case 14:
					output("`lYou have improved your skills with the ability $ccode"."Basic Drunken Boxing`l and mastered $ccode"."Drunken Boxing`l!`0`n");
					break;
				case 16:
					output("`lYou have improved your skills with the ability $ccode"."Drink`l and mastered $ccode"."Drink like a Demon`l!`0`n");
					break;
				case 18:
					output("`lYou have improved your skills with the ability $ccode"."Breathe Fire`l and mastered $ccode"."Breathe Giant Flame`l!`0`n");
					output("`lYou have raised your skills to the level of an $ccode"."Adept Drunken Master`l!`0`n");
					apply_buff('dmbuff', array(
						"name"=>"$ccode"."Adept Drunken Master`0",
						"atkmod"=>1.05,
						"defmod"=>1.05,
						"rounds"=>-1,
						"schema"=>"module-specialtydrunkenmaster"
					));
					break;
				case 20:
					output("`lYou have improved your skills with the ability $ccode"."Drunken Movement`l and mastered $ccode"."Improved Drunken Movement`l!`0`n");
					output("`lYou will now stay $ccode"."mostly drunk`l all the time!`0`n");
					$drunkeness = legacy_get_module_pref("drunkeness","drinks");
					$maxpower = legacy_get_module_setting("maxdrunk","drinks");
					if ($drunkeness < floor(legacy_num($maxpower)*2/3)) 
						legacy_set_module_pref("drunkeness",floor(legacy_num($maxpower)*2/3),"drinks");
					break;
				case 22:
					output("`lYou have improved your skills with the ability $ccode"."Drunken Boxing`l and mastered $ccode"."Improved Drunken Boxing`l!`0`n");
					break;
				case 24:
					output("`lYou have improved your skills with the ability $ccode"."Alcohol Healing`l and mastered $ccode"."Major Alcohol Healing`l!`0`n");
					break;
				case 25: case 26: 
					output("`lYou did not learn a new skill this level, you will gain a new skill in $ccode"."%s`l levels.`0`n",28-legacy_num($dmlevel));
					break;
				case 28:
					output("`lYou have learned the ability $ccode"."Drunken Fury`l!`0`n");
					break;
				case 30:
					output("`lYou have improved your skills with the ability $ccode"."Breathe Giant Flame`l and mastered $ccode"."Breathe Inferno`l!`0`n");
					break;
				case 32:
					output("`lYou have improved your skills with the ability $ccode"."Drink like a Demon`l and mastered $ccode"."Drink like a Devil`l!`0`n");
					output("`lYou have raised your skills to the level of a $ccode"."Drunken Master`l!`0`n");
					apply_buff('dmbuff', array(
						"name"=>"$ccode"."Drunken Master`0",
						"atkmod"=>1.08,
						"defmod"=>1.08,
						"rounds"=>-1,
						"schema"=>"module-specialtydrunkenmaster"
					));
					break;
				case 34:
					output("`lYou have improved your skills with the ability $ccode"."Improved Drunken Movement`l and mastered $ccode"."Perfect Drunken Movement`l!`0`n");
					break;
				case 36:
					output("`lYou have improved your skills with the ability $ccode"."Improved Drunken Boxing`l and mastered $ccode"."Perfect Drunken Boxing`l!`0`n");
					break;
				case 38:
					output("`lYou will now stay $ccode"."totally drunk`l all the time!`0`n");
					$drunkeness = legacy_get_module_pref("drunkeness","drinks");
					$maxpower = legacy_get_module_setting("maxdrunk","drinks");
					if ($drunkeness < $maxpower) 
						legacy_set_module_pref("drunkeness",$maxpower,"drinks");
					break;
				case 40:
					output("`lYou have improved your skills with the ability $ccode"."Major Alcohol Healing`l and mastered $ccode"."Perfect Alcohol Healing`l!`0`n");
					break;
				case 42:
					output("`lYou have improved your skills with the ability $ccode"."Breathe Giant Flame`l and mastered $ccode"."Breathe Inferno`l!`0`n");
					break;
				case 44:
					output("`lYou have improved your skills with the ability $ccode"."Drunken Fury`l and mastered $ccode"."Improved Drunken Fury`l!`0`n");
					break;
				case 45: case 46: 
					output("`lYou did not learn a new skill this level, you will gain a new skill in $ccode"."%s`l levels.`0`n",48-legacy_num($dmlevel));
					break;
				case 48:
					output("`lYou have raised your skills to the level of a $ccode"."Drunken Grand Master`l!`0`n");
					apply_buff('dmbuff', array(
						"name"=>"$ccode"."Drunken Grand Master`0",
						"atkmod"=>1.1,
						"defmod"=>1.1,
						"rounds"=>-1,
						"schema"=>"module-specialtydrunkenmaster"
					));
					break;
				case 49: case 50: case 51: case 52: case 53: case 54:
					output("`lYou did not learn a new skill this level, you will gain a new skill in $ccode"."%s`l levels.`0`n",56-legacy_num($dmlevel));
					break;
				case 56:
					output("`lYou have improved your skills with the ability $ccode"."Drink like a Devil`l and mastered $ccode"."Drink like the Gods`l!`0`n");
					output("`lYou have improved your skills with the ability $ccode"."Improved Drunken Fury`l and mastered $ccode"."Perfect Drunken Fury`l!`0`n");
					break;
				default:
					if ($dmlevel > 56)
						output("`lYou are the ultimate drunken master; there is nothing more for you to learn!`0`n");
					else
						output("`lYou did not learn a new skill this level, you will gain a new skill in $ccode"."1`l level.`0`n");
					break;
			}
		}
		else {
			output("`lYour `5Drunken Master `labilities are slowly rising.`0`n");
		}
?>