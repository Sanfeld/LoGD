<?php
		legacy_increment_module_pref("bslevelpoints",1);
		if (legacy_num(legacy_get_module_pref("bslevelpoints")) % legacy_num(legacy_get_module_setting("bslevelincrement")) == 0) {
			legacy_increment_module_pref("bslevel",1);
			$bslevel = legacy_get_module_pref("bslevel");
			output("`!Your `5Berserker `!Class Proficiency Rating has risen to `^%s`!!`0`n",$bslevel);
			switch($bslevel) {
				case 2:
					output("`!You have learned the skill $ccode"."Weak Dual Wield`!!`0`n");
					break;
				case 4:
					output("`!You have learned the skill $ccode"."Weak Offensive Stance`!!`0`n");
					break;
				case 6:
					output("`!You have learned the skill $ccode"."Improved Strength`!!`0`n");
					break;
				case 8:
					output("`!Your rage will now subside $ccode"."10%`! slower!`0`n");
					break;
				case 10:
					output("`!You have raised your abilities to the level of a $ccode"."Novice Berserker`!!`0`n");
					apply_buff('bsbuff', array(
						"name"=>"$ccode"."Novice Berserker`0",
						"atkmod"=>1.03,
						"defmod"=>1.03,
						"rounds"=>-1,
						"schema"=>"module-specialtyberserker"
					));
					break;
				case 12: 
					output("`!You have learned the skill $ccode"."Ignore Light Wounds`!!`0`n");
					break;
				case 14:
					output("`!You have learned the skill $ccode"."Weak Whirlwind`!!`0`n");
					break;
				case 16:
					output("`!You have improved your abilities with the skill $ccode"."Weak Berserk`! and mastered $ccode"."Berserk`!!`0`n");
					break;
				case 18:
					output("`!You have improved your abilities with the skill $ccode"."Weak Dual Wield`! and mastered $ccode"."Dual Wield`!!`0`n");
					break;
				case 20:
					output("`!Your rage will now subside $ccode"."20%`! slower!`0`n");
					break;
				case 22:
					output("`!You have improved your abilities with the skill $ccode"."Weak Offensive Stance`! and mastered $ccode"."Offensive Stance`!!`0`n");
					break;
				case 24:
					output("`!You have raised your abilities to the level of an $ccode"."Adept Berserker`!!`0`n");
					apply_buff('bsbuff', array(
						"name"=>"$ccode"."Adept Berserker`0",
						"atkmod"=>1.05,
						"defmod"=>1.05,
						"rounds"=>-1,
						"schema"=>"module-specialtyberserker"
					));
					break;
				case 26: 
					output("`!You have improved your abilities with the skill $ccode"."Improved Strength`! and mastered $ccode"."Inhuman Strength`!!`0`n");
					break;
				case 28:
					output("`!You have improved your abilities with the skill $ccode"."Ignore Light Wounds`! and mastered $ccode"."Ignore Minor Wounds`!!`0`n");
					break;
				case 30:
					output("`!You have improved your abilities with the skill $ccode"."Weak Whirlwind`! and mastered $ccode"."Whirlwind`!!`0`n");
					break;
				case 32:
					output("`!You have learned the skill $ccode"."Crushing Blow`!!`0`n");
					break;
				case 34:
					output("`!Your rage will now subside $ccode"."30%`! slower!`0`n");
					break;
				case 36:
					output("`!You have improved your abilities with the skill $ccode"."Berserk`! and mastered $ccode"."Strong Berserk`!!`0`n");
					break;
				case 38:
					output("`!You have improved your abilities with the skill $ccode"."Dual Wield`! and mastered $ccode"."Strong Dual Wield`!!`0`n");
					break;
				case 40:
					output("`!You have improved your abilities with the skill $ccode"."Offensive Stance`! and mastered $ccode"."Strong Offensive Stance`!!`0`n");
					break;
				case 42:
					output("`!You have improved your abilities with the skill $ccode"."Inhuman Strength`! and mastered $ccode"."Epic Strength`!!`0`n");
					break;
				case 44:
					output("`!You have improved your abilities with the skill $ccode"."Ignore Minor Wounds`! and mastered $ccode"."Ignore Major Wounds`!!`0`n");
					break;
				case 46: 
					output("`!You have improved your abilities with the skill $ccode"."Whirlwind`! and mastered $ccode"."Strong Whirlwind`!!`0`n");
					break;
				case 48:
					output("`!You have raised your abilities to the level of a $ccode"."Master Berserker`!!`0`n");
					apply_buff('bsbuff', array(
						"name"=>"$ccode"."Master Berserker`0",
						"atkmod"=>1.08,
						"defmod"=>1.08,
						"rounds"=>-1,
						"schema"=>"module-specialtyberserker"
					));
					break;
				case 50:
					output("`!You have improved your abilities with the skill $ccode"."Crushing Blow`! and mastered $ccode"."Destructive Blow`!!`0`n");
					break;
				case 52:
					output("`!Your rage will now subside $ccode"."40%`! slower!`0`n");
					break;
				case 54:
					output("`!You have improved your abilities with the skill $ccode"."Strong Berserk`! and mastered $ccode"."Mighty Berserk`!!`0`n");
					break;
				case 56:
					output("`!You have improved your abilities with the skill $ccode"."Strong Dual Wield`! and mastered $ccode"."Mighty Dual Wield`!!`0`n");
					break;
				case 58:
					output("`!You have improved your abilities with the skill $ccode"."Strong Offensive Stance`! and mastered $ccode"."Mighty Offensive Stance`!!`0`n");
					break;
				case 60:
					output("`!You have improved your abilities with the skill $ccode"."Epic Strength`! and mastered $ccode"."Almighty Strength`!!`0`n");
					break;
				case 62:
					output("`!You have improved your abilities with the skill $ccode"."Ignore Major Wounds`! and mastered $ccode"."Ignore Critical Wounds`!!`0`n");
					break;
				case 64:
					output("`!You have raised your abilities to the level of a $ccode"."Grand Master Berserker`!!`0`n");
					apply_buff('bsbuff', array(
						"name"=>"$ccode"."Grand Master Berserker`0",
						"atkmod"=>1.1,
						"defmod"=>1.1,
						"rounds"=>-1,
						"schema"=>"module-specialtyberserker"
					));
					break;
				case 66:
					output("`!You have improved your abilities with the skill $ccode"."Strong Whirlwind`! and mastered $ccode"."Almighty Whirlwind`!!`0`n");
					break;
				case 68:
					output("`!You have improved your abilities with the skill $ccode"."Mighty Berserk`! and mastered $ccode"."Almighty Berserk`!!`0`n");
					break;
				case 70: 
					output("`!You have improved your abilities with the skill $ccode"."Mighty Dual Wield`! and mastered $ccode"."Almighty Dual Wield`!!`0`n");
					break;
				case 72:
					output("`!You have improved your abilities with the skill $ccode"."Mighty Offensive Stance`! and mastered $ccode"."Almighty Offensive Stance`!!`0`n");
					output("`!You have improved your abilities with the skill $ccode"."Destructive Blow`! and mastered $ccode"."Devastating Blow`!!`0`n");
					break;
				default:
					if ($bslevel > 72)
						output("`!You are the ultimate Berserker; there is nothing more for you to learn!`0`n");
					else
						output("`!You did not learn a new skill this level, you will gain a new skill in $ccode"."1`! level.`0`n");
					break;
			}
		}
		else {
			output("`!Your `5Berserker `!abilities are slowly rising.`0`n");
		}
?>