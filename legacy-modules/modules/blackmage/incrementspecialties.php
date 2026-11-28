<?php
		legacy_increment_module_pref("bmlevelpoints",1);
		if (legacy_num(legacy_get_module_pref("bmlevelpoints")) % legacy_num(legacy_get_module_setting("bmlevelincrement")) == 0) {
			legacy_increment_module_pref("bmlevel",1);
			$bmlevel = legacy_get_module_pref("bmlevel");
			output("`!Your `5Black Mage `!Class Proficiency Rating has risen to `^%s`!!`0`n",$bmlevel);
			switch($bmlevel) {
				case 2:
					output("`!You have learned the spell $ccode"."Ice I`!!`0`n");
					break;
				case 4:
					output("`!You have learned the spell $ccode"."Bolt I`!!`0`n");
					break;
				case 6:
					output("`!You have learned the spell $ccode"."Bio I`!!`0`n");
					break;
				case 8:
					output("`!You will now regenerate mana at a rate of $ccode"."125%`!!`0`n");
					break;
				case 10:
					output("`!You have raised your skills to the level of a $ccode"."Novice Black Mage`!!`0`n");
					apply_buff('bmbuff', array(
						"name"=>"$ccode"."Novice Black Mage`0",
						"atkmod"=>1.03,
						"defmod"=>1.03,
						"rounds"=>-1,
						"schema"=>"module-specialtyblackmage"
					));
					break;
				case 11: case 12: 
					output("`!You did not learn a new skill this level, you will gain a new skill in $ccode"."%s`! levels.`0`n",14-legacy_num($bmlevel));
					break;
				case 14:
					output("`!You have improved your skills with the spell $ccode"."Fire I`! and mastered $ccode"."Fire II`!!`0`n");
					break;
				case 16:
					output("`!You have improved your skills with the spell $ccode"."Ice I`! and mastered $ccode"."Ice II`!!`0`n");
					break;
				case 18:
					output("`!You have improved your skills with the spell $ccode"."Bolt I`! and mastered $ccode"."Bolt II`!!`0`n");
					break;
				case 20:
					output("`!You have improved your skills with the spell $ccode"."Bio I`! and mastered $ccode"."Bio II`!!`0`n");
					break;
				case 22:
					output("`!You will now regenerate mana at a rate of $ccode"."150%`l!`0`n");
					break;
				case 24:
					output("`!You have raised your skills to the level of an $ccode"."Adept Black Mage`!!`0`n");
					apply_buff('bmbuff', array(
						"name"=>"$ccode"."Adept Black Mage`0",
						"atkmod"=>1.05,
						"defmod"=>1.05,
						"rounds"=>-1,
						"schema"=>"module-specialtyblackmage"
					));
					break;
				case 25: case 26: 
					output("`!You did not learn a new skill this level, you will gain a new skill in $ccode"."%s`! levels.`0`n",28-legacy_num($bmlevel));
					break;
				case 28:
					output("`!You have learned the spell $ccode"."Meteo I`!!`0`n");
					break;
				case 30:
					output("`!You have improved your skills with the spell $ccode"."Fire II`! and mastered $ccode"."Fire III`!!`0`n");
					break;
				case 32:
					output("`!You have improved your skills with the spell $ccode"."Ice II`! and mastered $ccode"."Ice III`!!`0`n");
					break;
				case 34:
					output("`!You have improved your skills with the spell $ccode"."Bolt II`! and mastered $ccode"."Bolt III`!!`0`n");
					break;
				case 36:
					output("`!You have improved your skills with the spell $ccode"."Bio II`! and mastered $ccode"."Bio III`!!`0`n");
					break;
				case 38:
					output("`!You will now regenerate mana at a rate of $ccode"."175%`!!`0`n");
					break;
				case 40:
					output("`!You have raised your skills to the level of a $ccode"."Master Black Mage`!!`0`n");
					apply_buff('bmbuff', array(
						"name"=>"$ccode"."Master Black Mage`0",
						"atkmod"=>1.08,
						"defmod"=>1.08,
						"rounds"=>-1,
						"schema"=>"module-specialtyblackmage"
					));
					break;
				case 41: case 42:
					output("`!You did not learn a new skill this level, you will gain a new skill in $ccode"."%s`! levels.`0`n",44-legacy_num($bmlevel));
					break;
				case 44:
					output("`!You have improved your skills with the spell $ccode"."Meteo I`! and mastered $ccode"."Meteo II`!!`0`n");
					break;
				case 45: case 46: 
					output("`!You did not learn a new skill this level, you will gain a new skill in $ccode"."%s`! levels.`0`n",48-legacy_num($bmlevel));
					break;
				case 48:
					output("`!You have improved your skills with the spell $ccode"."Fire III`! and mastered $ccode"."Hellfire`!!`0`n");
					break;
				case 50:
					output("`!You have improved your skills with the spell $ccode"."Ice III`! and mastered $ccode"."Absolute Zero`!!`0`n");
					break;
				case 52:
					output("`!You have improved your skills with the spell $ccode"."Bolt III`! and mastered $ccode"."Thor's Hammer`!!`0`n");
					break;
				case 54:
					output("`!You have improved your skills with the spell $ccode"."Bio III`! and mastered $ccode"."Toxic`!!`0`n");
					break;
				case 56:
					output("`!You will now regenerate mana at a rate of $ccode"."200%`!!`0`n");
					output("`!You have raised your skills to the level of a $ccode"."Grand Master Black Mage`!!`0`n");
					apply_buff('bmbuff', array(
						"name"=>"$ccode"."Grand Master Black Mage`0",
						"atkmod"=>1.1,
						"defmod"=>1.1,
						"rounds"=>-1,
						"schema"=>"module-specialtyblackmage"
					));
					break;
				case 57: case 58: case 59: case 60: case 61: case 62:
					output("`!You did not learn a new skill this level, you will gain a new skill in $ccode"."%s`! levels.`0`n",64-legacy_num($bmlevel));
					break;
				case 64:
					output("`!You have improved your skills with the spell $ccode"."Meteo II`! and mastered $ccode"."Meteo III`!!`0`n");
					break;
				default:
					if ($bmlevel > 64)
						output("`!You are the ultimate Black Mage; there is nothing more for you to learn!`0`n");
					else
						output("`!You did not learn a new skill this level, you will gain a new skill in $ccode"."1`! level.`0`n");
					break;
			}
		}
		else {
			output("`!Your `5Black Mage `!abilities are slowly rising.`0`n");
		}
?>