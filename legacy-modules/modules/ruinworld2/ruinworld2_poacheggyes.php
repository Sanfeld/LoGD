<?php
function ruinworld2_poacheggyes(){
	global $session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	output("`#`c`bPoached Pterodactyl Egg`c`b`n`3");
	output("You settle down to eat a nice little poached egg.`n`n");
	switch(e_rand(1,9)){
		case 1: case 2:
			output("The egg settles nicely.  You feel strengthened!");
			output("`n`nYou `&Gain One Attack`3!!");
			$session['user']['attack']++;
		break;
		case 3: case 4:
			output("The egg settles nicely.  You feel invigorated!");
			output("`n`nYou `&Gain One Defense`3!!");
			$session['user']['defense']++;
		break;
		case 5: case 6:
			output("The egg settles nicely.  You feel powerful!");
			output("`n`nYou `@Gain 50 Hitpoints`3!!");
			$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num(50);
		break;
		case 7: case 8:
			if (legacy_get_module_setting("permhppter")==1){
				output("The egg settles nicely.  You feel tougher!");
				output("`n`nYou `@Gain a Permanent Hitpoint`3!!");
				$session['user']['maxhitpoints']++;
			}else{
				output("The egg settles in your stomach, but really doesn't do much for you.");
			}
		break;
		case 9:
			output("The egg settles in your stomach, but really doesn't do much for you.");
		break;
	}
	legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=exit");
}
?>