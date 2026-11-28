<?php
	if ($class == 2) {
		$classout = $pclassarray[$pclass];
	} else {
		$classout = $classarray[$class];
	}
	switch (httpget('type')){
		case "revive":
			if ($session['user']['deathpower'] >= legacy_get_module_setting("favor") && 
				$session['user']['gold'] >= legacy_get_module_setting("gold-revive")){
				output("`6Dycedarg looks to the sky and spreads his arms.");
				output("His eyes roll to the back of his skull and low murmers escape his throat.");
				output("Suddenly, your %s's body rises into thin air and a light pierces him.",$classout);
				legacy_set_module_pref("dead",0);
				$session['user']['deathpower']= legacy_num($session['user']['deathpower']) - legacy_num(legacy_num(legacy_get_module_setting("favor")));
				$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(legacy_num(legacy_get_module_setting("gold-revive")));
				output("`n`nDycedarg looks at you, \"`&It is done...`6\"");
			}else{
				output("`6Dycedarg frowns, \"`&With not enough supplies, I am unable to make a bargain with Ramius.");
				output("Please come back when you have more supplies.`6\"");
			}
			break;
		case "level":
			// Sanity check
			if (legacy_get_module_pref("lsl") < legacy_get_module_setting("level")){
				output("`6Dycedarg looks stunned, \"`&I don't know who you are trying to fool... but your %s is not strong enough to face me.`6\"",$classout);
			}else{
				$excesslevel = legacy_num(legacy_get_module_pref("lsl"))-legacy_num(legacy_get_module_setting("level"));
				legacy_set_module_pref("lsl",$excesslevel);
				// This makes sure to carry over any levels.
				// Even though extra lsl's can not be gained
				// It is best to keep this in, just in case
				// If it equates to 0, that is what we want. :)
				legacy_increment_module_pref("level",1);
				output("`6Dycedarg shows you into a small room, that is highly decorated with little furnishing.");
				output("He pulls out his sword and looks at %s, \"`&Come at me!`6\"",$name);
				output("Your %s runs at Dycedarg and slashes him across the front.",$classout);
				output("Dycedarg stands and pokes %s in the forehead, making him topple over.",$name);
				output("Your %s wipes the blood from his chin and strikes against Dycedarg once more.",$classout);
				output("Amazingly, he is able to strike Dycedarg down!");
				output("\"`&Very good, my faithful servant.`6\"");
				output("`n`n%s gained a level!",$name);
				output("His attack has increased!");
			}
			break;
		case "acc":
			if (legacy_get_module_pref("acc") < legacy_get_module_setting("miss")){
				output("`6\"`&So, you would like to train your %s's accuracy?`6\"",$classout);
				output("`6Dycedarg draws up a target on the wall.");
				output("\"`&Now, %s, focus your energy on the center, and let's see if you can hit the target.`6\"`n`n",$name);
				output("`6You can see that %s is straining on the target.",$name);
				output("Your eyes begin to strain and you begin to see a red dot circling around the target.");
				switch(e_rand(1,4)){
					case 1: case 2: case 3:
						output("For a brief instant, the dot stays in the center and Dycedarg smiles.");
						output("\"`&Very good job...`6\"");
						legacy_increment_module_pref("acc",1);
						break;
					case 4:
						output("`6You can see that %s is unable to focus on the target.",$name);
						output("After five minutes, Dycedarg takes down the target and retreats into the back room.");
						break;
					}
				legacy_set_module_pref("tacc",1);
			}else{
				output("`6Dycedarg looks at %s.",$name);
				output("\"`&He is about as accurate as he is going to get.`6\"");
			}
			break;
		case "rename":
			$newname = httppost('name');
			$set = legacy_translate_inline("Set Name");
			if ($session['user']['gold'] >= legacy_get_module_setting("re") || legacy_get_module_pref ("namedyet") == 0){
				if ($newname ==	""){
					output("`6Dycedarg walks forward, looking at you.");
					output("\"`&Let's get this over with.");
					output("Write the name you want here, and I shall transfer it over.`6\"`n`n");
					legacy_rawoutput("<form action='runmodule.php?module=academy&op=train&type=rename' method='post'>");
					legacy_rawoutput("<input name='name' size='20'>");
					legacy_rawoutput("<input type='submit' class='button' value='$set'></form>");
				}else{
					output("`6\"`&There we go, your %s has been named  %s`&.`6\"",$classout,$newname);
					legacy_set_module_pref("name",$newname."`0");
if (legacy_get_module_pref ("namedyet") != 0){
					$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(legacy_num(legacy_get_module_setting("re")));
}else{
legacy_set_module_pref ("namedyet",1);
}
				}
			}else{
				output("`6\"`&What do you think this is, a free clinic?");
				output("Get out of here before I rend your limbs from your body.`6\"");
			}			legacy_addnav("","runmodule.php?module=academy&op=train&type=rename");
			break;
		case "upgrade":
			$advance = httpget('ad');
			$current = $classout;
			$next = $classarray[legacy_num($class)+1];
			// Sanity Check
			if (legacy_get_module_pref("level") != $max[$class]){
				output("`6\"`&I have no idea how you got in here, but I want you out!`6\"");
			}else{
				if ($advance == ""){
					output("`6You approach Dycedarg, your %s at your side.",$current);
					if($class == 2){
						output("`6Dycedarg shakes his head, \"`&I am sorry, but %s is as strong as he will ever be.`6\"",$name);
					}else{
						output("`6Dycedarg looks at your %s, \"`&Ah... so I see that %s would like to train for a new class.",$current,$name);
						output("You do know that class would happen to be %s and is far more powerful than your %s class?`6\"",$next,$current);
						output("`n`nYou nod in agreement.");
						output("\"`&So then, let's get started...`6\"");
						legacy_addnav(array("Upgrade to %s",$next),"runmodule.php?module=academy&op=train&type=upgrade&ad=yes");
					}
				}elseif($advance == "yes"){
					$class++;
					legacy_set_module_pref("class",$class);
					legacy_set_module_pref("lsl",0);
					legacy_set_module_pref("level",0);
					output("`6%s heads into another room with Dycedarg.",$name);
					output("You hear clanging of weapons and the breaking of skin.");
					output("A cloth rips and you hear liquid hit the floor.");
					output("Hours later, he returns with a heavily inked tattoo on his arm.");
					output("\"`&Meet your new %s.`6\"",$next);
				}
			}
			break;
				case "change":
					$pc = httpget('pc');
					$current = $classarray[$class];
					output("`6So you would like me to train your %s `6in a different combat technique. Very well. These are the techniques that I am willing to teach.",$pclassarray[$pclass]);
					output("Each technique change is difficult, and therefore, I will charge a fee of `&10 `%Gems `6per change.`n");
					if ($pc == "") {
						$pclass = legacy_get_module_pref("pclass");
						if ($pclass != 0) {
							legacy_addnav("`7Paladin`0","runmodule.php?module=academy&op=train&type=change&pc=0");
							output("`c`7Paladin`c`0`n");
							output("`c`i`^The sturdy Paladin wields a longsword in each hand with skill. This class is well rounded and reliable.`0`c`i`n");
						}
						if ($pclass != 1) {
							legacy_addnav("`&Templar`0","runmodule.php?module=academy&op=train&type=change&pc=1");
							output("`c`&Templar`c`0");
							output("`c`i`#The Templar are masters of defense. Their unique protection spells and solid defense makes them ideal for longer battles.`0`c`i`n");
						}
						if ($pclass != 2) {
							legacy_addnav("`QBerserker`0","runmodule.php?module=academy&op=train&type=change&pc=2");
							output("`c`QBerserker`c`0");
							output("`c`i`\$The Berserker have enormous strength and prefers the axe for its sheer power. A proficient Berserker will be able to utilise his rage to reach inhuman levels of power.`0`i`n`c");
						}
						if ($pclass != 3) {
							output("`c`1Ninja`c`0");
							output("`c`i`@The Ninja are speedy warriors specialised in the art of concealment, assassination and multidexterity. Ninjas make use of their agility to preemptively strike down opponents with accuracy.`0`i`n`c");
							legacy_addnav("`1Ninja`0","runmodule.php?module=academy&op=train&type=change&pc=3");
						}
					} elseif ($pc == 0) {
						output("`6Dycedarg summons your %s `6into a back room. After several hours, your former %s `6reappears, now in the attire of a `7Paladin`6, looking more confident than before.`0",$pclassarray[$pclass],$pclassarray[$pclass]);
						legacy_set_module_pref("pclass",0);
						$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num(10);
					} elseif ($pc == 1) {
						output("`6Dycedarg summons your %s `6into a back room. After several hours, your former %s `6reappears, now in the attire of a `&Templar`6, looking more adept than before.`0",$pclassarray[$pclass],$pclassarray[$pclass]);
						legacy_set_module_pref("pclass",1);
						$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num(10);
					} elseif ($pc == 2) {
						output("`6Dycedarg summons your %s `6into a back room. After several hours, your former %s `6reappears, now in the attire of a `QBerserker`6, looking more savage than before.`0",$pclassarray[$pclass],$pclassarray[$pclass]);
						legacy_set_module_pref("pclass",2);
						$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num(10);
					} elseif ($pc == 3) {
						output("`6Dycedarg summons your %s `6into a back room. After several hours, your former %s `6reappears, now in the attire of a `1Ninja`6, looking cooler than before.`0",$pclassarray[$pclass],$pclassarray[$pclass]);
						legacy_set_module_pref("pclass",3);
						$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num(10);
					}
					break;
		}
?>