<?php
////minor buffs, banes and boons added by Kalisiin
function realmflavor_getmoduleinfo(){
	$info = array(
		"name"=>"Realm Flavor",
		"version"=>"2.1",
		"author"=>"`2Robert, with Modifications by `%K`!alisiin`0",
		"category"=>"Forest Specials",
		"download"=>"http://dragonprime.net/index.php?topic=2215.0",
		"settings"=>array(
			"Realm Flavor - Forest Event Settings,title",
			"building"=>"Name of abandoned building?,|`^Elf Treehouse",
			"name1"=>"Name of a Race Knight plural?,|`6Dwarf Knights",
			"name2"=>"Name of a Race Warrior plural?,|`@Troll Warriors",
			"name3"=>"Name of realm evil female?,|`3old Gypsy woman",
			"name4"=>"Name of deadly foul creature?,|`@Basilisk",
			"name5"=>"Name of friendly joyful creatures?,|`%Fairies",
			"spellcaster"=>"Name of a Spell Caster?,|`3Druid",
			"buffname1"=>"Name of Extra Defense Buff?,|`QNervousness",
			"buffname2"=>"Name of Defense Shield Buff?,|`QDefensive Aura",
			"buffname3"=>"Name of Attack Buff?,|`QBerzerker",
		),
	);
	return $info;
}

function realmflavor_install(){
	if (!is_module_active('realmflavor')){
		output("`^ Installing Realm Flavor - forest event `n`0");
	}else{
		output("`^ Up Dating Realm Flavor - forest event `n`0");
	}
	module_addeventhook("forest","return 100;");
	return true;
}

function realmflavor_uninstall(){
	output("`^ Un-installing Realm Flavor - forest event `n`0");
	return true;
}

function realmflavor_dohook($hookname,$args){
	return $args;
}

function realmflavor_runevent($type,$link){
	global $session;
	$building = legacy_get_module_setting("building");
	$name1 = legacy_get_module_setting("name1");
	$name2 = legacy_get_module_setting("name2");
	$name3 = legacy_get_module_setting("name3");
	$name4 = legacy_get_module_setting("name4");
	$name5 = legacy_get_module_setting("name5");
	$spellcaster = legacy_get_module_setting("spellcaster");
	
	switch(e_rand(1,40)){
	case 1: case 21:  	
						output("`n`2 You stop for a moment, thinking you heard a noise. `n`n");
						output("A few moments pass and all you hear is the sounds of the forest, you best be careful.`n`n");
						output("Your nerves do, however, heighten your awareness and defenses for a while.");
						$buffname1 = legacy_get_module_setting("buffname1");
							apply_buff('buffname1',array(
							"name"=>$buffname1,
							"rounds"=>20,
							"wearoff"=>"You begin to relax again, and are less on edge.",
							"defmod"=>1.2,
							"schema"=>"module-realmflavor",
			)
	);
	break;
	case 2: case 22: 	
						output("`n`2 You feel a few drops of rain. `n`n");
						output("Looking up, you see a flock of birds passing over ...YUK!`n`n");
						output("You lose `@2 Charm Points!!`0");
						$session['user']['charm'] = legacy_num($session['user']['charm']) - legacy_num(2);
	break;
	case 3: case 23: 
						output("`n`2 You discover some fresh dragon tracks. `n`n");
						output("After following them for awhile they disappear ...how odd?`n`n");
						output("You wasted time equivalent to `@1 Forest Fight!!`0");
						$session['user']['turns'] = legacy_num($session['user']['turns']) - legacy_num(1);
	break;
	case 4: case 24:
						output("`n`2 You found an old %s, it looks abandoned.`n`n",$building);
						output("You search through it to find nothing of value.`n`n`");
						output("You wasted time equivalent to `@1 Forest Fight!!`0");
						$session['user']['turns'] = legacy_num($session['user']['turns']) - legacy_num(1);
	break;
	case 5: case 25:
						output("`n`2 An old bridge is before you. `n`n");
						output("Noticing the frayed rope and cracked timber, you dare not risk it and go another way.`n`n");
						output("You wasted time equivalent to `@1 Forest Fight!!`0");
						$session['user']['turns'] = legacy_num($session['user']['turns']) - legacy_num(1);
	break;
	case 6: case 26:
						output("`n`2 While resting a bit, you notice a shadow pass quickly. `n`n");
						output("Looking around you see nor hear anything ...this time!`n`n");
	break;
	case 7: case 27:
						output("`n`2 Finding a small Cavern, you enter to look around.`n`n");
						output("You quickly discover it's a bear's den, and make a hasty retreat, but");
						output("not before it takes a good swipe at you with it's sharp claws!`n`n");
						$session['user']['hitpoints'] = legacy_num($session['user']['hitpoints']) * legacy_num(0.90);
	break;
	case 8: case 28:
	 					output("`n`2 You hear the cackle of the %s `2nearby. `n`n",$name3);
	 					output("Quickly you head off in another direction.`n`n");
						output("Your way takes you through a little-explored, very overgrown part of the forest.`n`n");
						output("Just as you near the main path again, you trip over an exposed root.`n`n");
						output("You're unhurt, and you discover a `%gem `2lying on the ground next to where you fell!");
						$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(1);
	break;
	case 9: case 29:
						output("`n`2 A vile creature appears and startles you. `n`n");
						output("It also was surprised to see you and runs away!`n`n");
						output("You are slightly unnerved by this encounter...your awareness is heightened...");
						$buffname1 = legacy_get_module_setting("buffname1");
							apply_buff('buffname1',array(
							"name"=>$buffname1,
							"rounds"=>20,
							"wearoff"=>"You begin to relax again, and are less on edge.",
							"defmod"=>1.2,
							"schema"=>"module-realmflavor",
			)
	);
	break;
	case 10: case 30:
						output("`n`2 A venomous snake sends you a warning to not get any closer. `n`n");
						output("Wisely, you heed the warning and avoid getting bitten!`n`n");
						$expgain = round(legacy_num($session['user']['experience'])*0.005);
						$session['user']['experience'] = legacy_num($session['user']['experience']) + legacy_num($expgain);
						output("You have gained %s experience.",$expgain);
	break;
	case 11: case 31:
						output("`n`2 You stop dead in your tracks, as you see a %s `2ahead. `n`n",$name4);
						output("You decide that, just as discretion is the better part of valor,");
						output(" so also is cowardice the better part of discretion, and so you");
						output(" valiantly and go the other way.`n`n");
						output("Your way takes you through a little-explored, very overgrown part of the forest.`n`n");
						output("Just as you near the main path again, you trip over an exposed root.`n`n");
						output("You're unhurt, and you discover a gem lying on the ground next to where you fell!");
						$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(1);
	break;
	case 12: case 32:
						output("`n`2 You hear the voices of  %s `2 approaching. `n`n",$name2);
						output("You hide behind a large tree. You see they are a large raiding party");
						output(" and decide to remain hidden from their sight.`n`n");
						output("Behind the tree, you discover a corked vial.  Feeling brave, you quaff the contents!`n`n");
						output("The potion has a bitter taste and you nearly spit it out.  You begin to tingle all over your body.`n`n");
						$buffname2 = legacy_get_module_setting("buffname2");
						apply_buff('buffname2',array(
							"name"=>$buffname2,
							"rounds"=>20,
							"wearoff"=>"The tingling sensation in your body has faded",
							"defmod"=>1.25,
							"damageshield"=>1.0,
							"effectmsg"=>"`%You feel a shock course through your body as the aura surrounding you deflects {damage} damage back to {badguy}!",
							"effectnodmg"=>"",
							"schema"=>"module-realmflavor",
			)
		);
	break;
	case 13: case 33:
						output("`n`2 You spot an enemy who is traveling alone. `n`n");
						output("You attempt to engage him in combat but he eludes your pursuit.`n`n");
						output("You wasted time equivalent to `@1 Forest Fight!!`0");
						$session['user']['turns'] = legacy_num($session['user']['turns']) - legacy_num(1);
	break;
	case 14: case 34:
						output("`n`2 You notice in the distance two %s `2 playing joyfully. `n`n",$name5);
						output("You watch their fun for awhile and continue your journey.`n`n");
						output("Your spirits are lifted, and you feel energized by your rest.`n`n");
						$session['user']['turns'] = legacy_num($session['user']['turns'])+2;
						$session['user']['spirits'] = 2;
						output("You gain `@2 Forest Fights!!`0");
	break;
	case 15: case 35:
						output("`n`2 Hearing the voices of several %s `2 nearby,",$name1);
						output(" you duck behind a large tree before they notice you.`n`n");
						output("Behind the tree, you discover a corked vial.  Feeling brave, you quaff the contents!`n`n");
						output("The potion burns as it goes down, you cough and nearly choke on it.`n`n");
						output("You feel a fire in your belly!");
						$buffname3 = legacy_get_module_setting("buffname3");
						apply_buff('buffname3',array(
							"name"=>$buffname3,
							"rounds"=>20,
							"wearoff"=>"The burning in your belly has faded",
							"atkmod"=>1.25,
							"roundmsg"=>"`\$The burning in your belly causes you to fight harder!",
							"schema"=>"module-realmflavor",
			)
		);
	break;
	case 16: case 36:
						output("`n`2 You hear the shrill of an `7evil wisp `2close by. `n`n");
						output("Ducking behind a large rock you manage to elude this life stealing creature.`n`n");
						$expgain = round(legacy_num($session['user']['experience'])*0.0075);
						$session['user']['experience'] = legacy_num($session['user']['experience']) + legacy_num($expgain);
						output("You have gained %s experience.",$expgain);
	break;
	case 17: case 37:
						output("`n`2 Finding an old wooden chest, you open it to discover...`n`n");
						output("There's `^gold `&in that thar chest!!  Not taking the time to count it,");
						output(" you simply dump all the gold into your bags, and head on your way.");
						$goldgain = round(legacy_num($session['user']['gold'])*.20);
						$session['user']['gold'] = legacy_num($session['user']['gold']) + legacy_num($goldgain);
						output("Later, you count your gold and discover the chest contained approximately `^%s gold!",$goldgain);
	break;
	case 18: case 38:
						output("`n`2 Faintly you hear the chants of someone casting a Spell. `n`n");
						output("Quickly, you duck behind a large bush to avoid being seen.`n`n");
						output("From behind the bush you see a %s `2 and decide not to disturb them.`n`n",$spellcaster);
						output("Behind the bush, you discover a corked vial.  Feeling brave, you quaff the contents!");
						output("The potion is extremely sweet, and, as you drink it, you feel power surge through you!!");
						output("You gain `@5 Forest Fights!!`0");
						$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(5);
	break;
	case 19: case 39:
						output("`n`2 You hear the sounds of battle off in the distance. `n`nGetting closer,");
						output(" you see %s `2are fighting with %s `2and decide not to get involved. ",$name1,$name2);
	break;
	case 20: case 40:
						output("`n`2 You discover the fresh remains of several %s`2. `n`n",$name2);
						output("In the distance you see several %s `2leaving the area. `n`n",$name1);
						output("Senseless carnage ...you think to yourself. ");
	break;
	}
}

function realmflavor_run(){
}
?>