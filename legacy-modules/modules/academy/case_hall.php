<?php
	legacy_addnav("Training Hall");
	if (!$active){
		output("`6Dycedarg marches you into the Training Hall.");
		output("\"`&Here, we strive for perfection.");
		output("Not one of our student's is out of line...`6\"");
		output("`n`nJust then, fire erupts from his fingertips and flies towards one of the misbehaving students.");
		output("\"`&He was looking at my cock-eyed...");
		output("Now then, would you like to Indoctrinate a Squire?`6\"");
		legacy_addnav("Indoctrinate Squire","runmodule.php?module=academy&op=buy");
	}else{
		if ($class == 2) {
			$classout = $pclassarray[$pclass];
		} else {
			$classout = $classarray[$class];
		}
		output("`6Dycedarg looks at you, \"`&How many I be of service outside of renaming your %s for `^%s `&gold?`6\"",$classout,legacy_get_module_setting("re"));
		legacy_addnav(array("Rename %s",$name),"runmodule.php?module=academy&op=train&type=rename");
		if ($dead){
			output("`n`n`6Dycedarg frowns and looks solemn.");
			output("\"`&It is quite sad that we have to meet once more on this occasion... ");
			output("As I am your %s's master, I would like to do the honors in reviving him.",$classout);
			if (legacy_get_module_setting("favor") > 0 && legacy_get_module_setting("gold-revive") <= 0){
				output("It will cost `\$%s `&Favor.`6\"",legacy_get_module_setting("favor"));
				legacy_addnav(array("Revive %s (%s Favor)",$classout,	legacy_get_module_setting("favor")),
					"runmodule.php?module=academy&op=train&type=revive");
			}elseif (legacy_get_module_setting("favor") <= 0 && legacy_get_module_setting("gold-revive") > 0){
				output("It will cost `\$%s `&Gold.`6\"",legacy_get_module_setting("gold-revive"));
				legacy_addnav(array("Revive %s (%s Gold)",$classout,	legacy_get_module_setting("gold-revive")),
					"runmodule.php?module=academy&op=train&type=revive");
			}else{
				output("It will cost `\$%s `&Favor and `\$%s `&Gold.`6\"",
					legacy_get_module_setting("favor"), legacy_get_module_setting("gold-revive"));
				legacy_addnav(array("Revive %s (%s Favor and %s Gold)",$classout,
					legacy_get_module_setting("favor"),legacy_get_module_setting("gold-revive")),
					"runmodule.php?module=academy&op=train&type=revive");
			}
		}
		if (legacy_get_module_pref("lsl") >= legacy_get_module_setting("level") && !$dead){
			legacy_addnav(array("Train %s", $classout),"runmodule.php?module=academy&op=train&type=level");
			output("`n`n`6Dycedarg smiles, \"`&So, I see that %s has grown quite strong.",$name);
			output("I shall allow him to level, IF he can best me in battle.");
			output("Would you care to submit him into battle?`6\"");					
		}
		if (legacy_get_module_pref("level") == $max[$class] && !$dead){
			output("`n`n`6\"`&Splendid, simply splendid!");
			output("If you come with me, we shall make your servant much better!`6\"");
			legacy_addnav("Advance Class","runmodule.php?module=academy&op=train&type=upgrade");
		}
		if (!$dead && $session['user']['gems'] > 9 && legacy_get_module_pref("class") == 2) {
			legacy_addnav("Change Technique","runmodule.php?module=academy&op=train&type=change");
			output("`n`n`6Dycedarg smile at your %s, and offers to teach him in other disciplines.",$pclassarray[$pclass]);
		}
		if (!legacy_get_module_pref("tacc") && !$dead && legacy_get_module_pref("acc") < legacy_get_module_setting("miss")){
			output("`n`n`6\"`&I see... so, you would like to train your servant's accuracy today.");
			output("Very well then...`6\"");
			legacy_addnav("Train Accuracy","runmodule.php?module=academy&op=train&type=acc");
		}
	}
?>