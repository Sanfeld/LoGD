<?php
		legacy_increment_module_pref("lglevelpoints",1);
		if (legacy_num(legacy_get_module_pref("lglevelpoints")) % legacy_num(legacy_get_module_setting("lglevelincrement")) == 0) {
			legacy_increment_module_pref("lglevel",1);
			$lglevel = legacy_get_module_pref("lglevel");
			output("`!Your `5Last Guard `!Class Proficiency Rating has risen to `^%s`!!`0`n",$lglevel);
			switch($lglevel) {
				case 2:
					output("`!You have learned the skill $ccode"."Weak Shield Bash`!!`0`n");
					break;
				case 4:
					output("`!You have learned the aura $ccode"."Regeneration Aura I`!!`0`n");
					break;
				case 6:
					output("`!You have learned the skill $ccode"."Weak Defensive Stance`!!`0`n");
					break;
				case 8:
					output("`!Your rage will now subside $ccode"."10%`! slower!`0`n");
					output("`!You have learned the skill $ccode"."Weak Riposte`!!`0`n");
					break;
				case 10:
					output("`!You have raised your abilities to the level of a $ccode"."Novice Last Guard`!!`0`n");
					output("`!You have learned the aura $ccode"."Command Aura I`!!`0`n");
					apply_buff('lgbuff', array(
						"name"=>"$ccode"."Novice Last Guard`0",
						"atkmod"=>1.03,
						"defmod"=>1.03,
						"rounds"=>-1,
						"schema"=>"module-specialtylastguard"
					));
					break;
				case 12: 
					output("`!You have improved the aura $ccode"."Protection Aura I`! and learned $ccode"."Protection Aura II`!!`0`n");
					output("`!You have improved your abilities with the skill $ccode"."Weak Shield Bash`! and mastered $ccode"."Shield Bash`!!`0`n");
					break;
				case 14:
					output("`!You have improved the aura $ccode"."Regeneration Aura I`! and learned $ccode"."Regeneration Aura II`!!`0`n");
					break;
				case 16:
					output("`!You have improved your abilities with the skill $ccode"."Weak Defensive Stance`! and mastered $ccode"."Defensive Stance`!!`0`n");
					break;
				case 18:
					output("`!You have improved your abilities with the skill $ccode"."Weak Riposte`! and mastered $ccode"."Riposte`!!`0`n");
					break;
				case 20:
					output("`!Your rage will now subside $ccode"."20%`! slower!`0`n");
					break;
				case 22:
					output("`!You have improved the aura $ccode"."Command Aura I`! and learned $ccode"."Command Aura II`!!`0`n");
					break;
				case 24:
					output("`!You have raised your abilities to the level of an $ccode"."Adept Last Guard`!!`0`n");
					output("`!Your auras will now take $ccode"."25%`! less rage each round to maintain!`0`n");
					apply_buff('lgbuff', array(
						"name"=>"$ccode"."Adept Last Guard`0",
						"atkmod"=>1.05,
						"defmod"=>1.05,
						"rounds"=>-1,
						"schema"=>"module-specialtylastguard"
					));
					break;
				case 26: 
					output("`!You have improved the aura $ccode"."Protection Aura II`! and learned $ccode"."Protection Aura III`!!`0`n");
					break;
				case 28:
					output("`!You have improved your abilities with the skill $ccode"."Shield Bash`! and mastered $ccode"."Strong Shield Bash`!!`0`n");
					output("`!You have improved the aura $ccode"."Regeneration Aura II`! and learned $ccode"."Regeneration Aura III`!!`0`n");
					break;
				case 30:
					output("`!You have improved your abilities with the skill $ccode"."Defensive Stance`! and mastered $ccode"."Strong Defensive Stance`!!`0`n");
					break;
				case 32:
					output("`!You have improved your abilities with the skill $ccode"."Riposte`! and mastered $ccode"."Strong Riposte`!!`0`n");
					break;
				case 34:
					output("`!Your rage will now subside $ccode"."30%`! slower!`0`n");
					break;
				case 36:
					output("`!You have learned the aura $ccode"."Deflection Aura I`!!`0`n");
					break;
				case 38:
					output("`!You have improved the aura $ccode"."Command Aura II`! and learned $ccode"."Command Aura III`!!`0`n");
					break;
				case 40:
					output("`!You have learned the skill $ccode"."Last Stand`!!`0`n");
					break;
				case 42:
					output("`!You have improved your abilities with the skill $ccode"."Strong Shield Bash`! and mastered $ccode"."Mighty Shield Bash`!!`0`n");
					break;
				case 44:
					output("`!You have improved your abilities with the skill $ccode"."Strong Defensive Stance`! and mastered $ccode"."Mighty Defensive Stance`!!`0`n");
					break;
				case 46: 
					output("`!You have improved your abilities with the skill $ccode"."Strong Riposte`! and mastered $ccode"."Mighty Riposte`!!`0`n");
					output("`!You have improved the aura $ccode"."Deflection Aura I`! and learned $ccode"."Deflection Aura II`!!`0`n");
					break;
				case 48:
					output("`!You have raised your abilities to the level of a $ccode"."Master Last Guard`!!`0`n");
					output("`!Your auras will now take $ccode"."50%`! less rage each round to maintain!`0`n");
					output("`!You have improved the aura $ccode"."Protection Aura III`! and learned $ccode"."Protection Aura IV`!!`0`n");
					apply_buff('lgbuff', array(
						"name"=>"$ccode"."Master Last Guard`0",
						"atkmod"=>1.08,
						"defmod"=>1.08,
						"rounds"=>-1,
						"schema"=>"module-specialtylastguard"
					));
					break;
				case 50:
					output("`!You have improved the aura $ccode"."Regeneration Aura III`! and learned $ccode"."Regeneration Aura IV`!!`0`n");
					break;
				case 52:
					output("`!Your rage will now subside $ccode"."40%`! slower!`0`n");
					break;
				case 54:
					output("`!You have improved the aura $ccode"."Command Aura III`! and learned $ccode"."Command Aura IV`!!`0`n");
					break;
				case 56:
					output("`!You have improved your abilities with the skill $ccode"."Last Stand`! and mastered $ccode"."Very Last Stand`!!`0`n");
					break;
				case 58:
					output("`!You have improved the aura $ccode"."Deflection Aura II`! and learned $ccode"."Deflection Aura III`!!`0`n");
					break;
				case 60:
					output("`!You have improved your abilities with the skill $ccode"."Mighty Shield Bash`! and mastered $ccode"."Almighty Shield Bash`!!`0`n");
					break;
				case 62:
					output("`!You have improved your abilities with the skill $ccode"."Mighty Defensive Stance`! and mastered $ccode"."Almighty Defensive Stance`!!`0`n");
					break;
				case 64:
					output("`!You have raised your abilities to the level of a $ccode"."Grand Master Last Guard`!!`0`n");
					apply_buff('lgbuff', array(
						"name"=>"$ccode"."Grand Master Last Guard`0",
						"atkmod"=>1.1,
						"defmod"=>1.1,
						"rounds"=>-1,
						"schema"=>"module-specialtylastguard"
					));
					break;
				case 66:
					output("`!You have improved your abilities with the skill $ccode"."Mighty Riposte`! and mastered $ccode"."Almighty Riposte`!!`0`n");
					break;
				case 68:
					output("`!You have improved the aura $ccode"."Deflection Aura III`! and learned $ccode"."Deflection Aura IV`!!`0`n");
					break;
				case 69: case 70: 
					output("`!You did not learn a new skill this level, you will gain a new skill in $ccode"."%s`! levels.`0`n",72-legacy_num($lglevel));
					break;
				case 72:
					output("`!You have improved your abilities with the skill $ccode"."Very Last Stand`! and mastered $ccode"."Absolutely Last Stand`!!`0`n");
					break;
				default:
					if ($lglevel > 72)
						output("`!You are the ultimate Last Guard; there is nothing more for you to learn!`0`n");
					else
						output("`!You did not learn a new skill this level, you will gain a new skill in $ccode"."1`! level.`0`n");
					break;
			}
		}
		else {
			output("`!Your `5Last Guard `!abilities are slowly rising.`0`n");
		}
?>