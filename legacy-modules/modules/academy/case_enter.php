<?php
	output("`6You wander into a grand hall.");
	output("Gazing at the ceiling, you suddenly lose track of your footing.");
	output("All of a sudden, a tall knight stands before you.");
	output("He glares gently at you, as your eyes scan over him.");
	output("You note a large Lion on his cape, his cut physique and his well-groomed beard.");
	output("`n`n\"`&Hello, my name is Dycedarg Beoulve... may I ask what you think you are doing in my Academy?`6\"");
	output("`n`nHe takes a step back and turns his back to you, ushering you forward with a single finger.");
	output("`n`nHis voice booms throughout the halls, \"`&Here, we take pride in the development of a warrior.");
	output("Our Squires are taught the most powerful techniques, the strongest moves and they are trained to their fullest potential.");
	output("If you are interested in purchasing one of my fine protege's, you shall have to pay up `%%s `&Gems.",legacy_get_module_setting("cost"));
	output("Once you pay for your Squire, it shall be indoctrinated to you.");
	output("It shall serve you until death.`6\"");
	legacy_addnav("Venture");
	legacy_addnav("`b`tTraining Hall`b","runmodule.php?module=academy&op=hall");
	if ($active && !$dead){
		output("`n`n`6Dycedarg scans his eyes over you and tilts his head to the side.");
		output("\"`&My... I didn't see you there...");
		output("Please step forward, `^%s`&.`6\"",$name);
		output("You take a quick look at your warrior and Dycedarg smiles.");
		if ($class == 2) {
			$classout = $pclassarray[$pclass];
		} else {
			$classout = $classarray[$class];
		}
		legacy_addnav(array("Dismiss %s",$classout),"runmodule.php?module=academy&op=dismiss");
		if ($session['user']['gems'] > 9 && legacy_get_module_pref("class") == 2) {
			$pclassarray = array(0=>legacy_translate_inline("Paladin"),1=>legacy_translate_inline("Templar"),2=>legacy_translate_inline("Berserker"),3=>legacy_translate_inline("Ninja"));
			$pclass = legacy_get_module_pref("pclass");
			output("`n`n`6Dycedarg notices your %s, and offers him the opportunity to train in a different style of combat.",$pclassarray[$pclass]);
		}
	}elseif($dead){
		output("`n`n`6Dycedarg notes the limp body in your arms.");
		output("\"`&I see... Well, if you will follow me into the Training Hall... I shall be able to sort this all out.`6\"");
	}
?>