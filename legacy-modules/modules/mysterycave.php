<?php
//A thanks to Thricebornphoenix, for finding a few errors that were overlooked.
function mysterycave_getmoduleinfo() {
	$info = array(
		"name"=>"Cave of Mystery",
		"author"=>"Akutozo, Kalazaar, `%K`1alisiin",
		"version"=>"1.0-kal",
		"download"=>"http://www.kalisiin.com/downloads/mysterycave.zip",
		"category"=>"Forest Specials",
		"settings"=>array(
			"Cave of Mystery Settings,title",
			"addgems"=>"MAX Gems Found per DK of user,int|3",
			"addgold"=>"MAX Gold Found per DK of user,int|100",
			"First Buff (Healing),title",
			"buffname1"=>"Name of the buff,text|`#Nectar of the Gods",
			"hpgain"=>"How many HP per round should player regenerate?,int|10",
			"Second Buff (Bounce Damage),title",
			"buffname2"=>"Name of the buff,text|`%Aura of Reflection",
			"Third Buff (Attack Boost),title",
			"buffname3"=>"Name of the buff,text|`\$Flames of Fury",
			"Fourth Buff (Attack Penalty),title",
			"buffname4"=>"Name of the buff,text|`4Nausea",
			"Fifth Buff (Defense Boost),title",
			"buffname5"=>"Name of the buff,text|`QLightning Reflexes",
			"Sixth Buff (Defense Penalty),title",
			"buffname6"=>"Name of the buff,text|`)Lethargy",
			),
		"prefs"=>array(
			"today" => "Has the player seen this special today?, bool|0",
			),
		);
	return $info;
}
function mysterycave_chance() {
	global $session;
	if (legacy_get_module_pref('today','mysterycave',$session['user']['acctid'])==1) return 0;
	else if ($session['user']['turns'] <= 20) {
	return 100;
	} else {
	return 0;
	}
}
function mysterycave_install(){
	module_addeventhook("forest","require_once(\"modules/mysterycave.php\"); return mysterycave_chance();");
	module_addhook("newday");
	return true;
}
function mysterycave_uninstall() {
	return true;
}
function mysterycave_dohook($hookname, $args) {
	global $session;
	switch($hookname) {
		case "newday":
			legacy_set_module_pref("today",0);
		break;
	}
	return $args;
}
function mysterycave_runevent() {
	global $session;
	page_header("Cave of Mystery");
	$op=httpget('op');
	$session['user']['specialinc'] = "module:mysterycave";
	if ($op=="" || $op=="search") {
		legacy_set_module_pref("today",1);
		output("You come across a mysterious Cave. Curious, you wonder if you should look inside or go back to the forest.");
		legacy_addnav("Look","runmodule.php?module=mysterycave&op=look");
		legacy_addnav("Forest","forest.php");
		$session['user']['specialinc'] = "";
 	}
}
function mysterycave_run() {
	global $session;
	$op=httpget('op');
	page_header("Cave of Mystery");
	if($op=="look") {
		switch (e_rand(1,25)) {
			case 1:
			output("You are blinded by the bright light of a new day as you enter the cave. You stumble and fall like an idiot. Luckly, you still have the new day.");
			$session['user']['lasthit'] = "0000-00-00 00:00";
			$session['user']['restorepage'] = "forest.php";
			legacy_addnews(" %s found the fabled New Day Cave!",$session['user']['name']);
			break;

			case 2:
			$addgems = legacy_get_module_setting("addgems");
			output ("You are blinded by the bright light of a new day. You stumble and fall like an idiot, and notice some gems. You grab them greedily and lose the new day.");
			$max = legacy_num($session['user']['dragonkills']) * legacy_num($addgems);
			$gems = e_rand(1,$max);
			$session['user']['gems'] = legacy_num($session['user']['gems']) + legacy_num( $gems);
			break;

			case 3:
			output ("You see a dim light in the distance. As you walk, you realize you are lost! Luckily for you, you stumble into a transportation vortex that takes you back outside of the cave.");
			break;
					
			case 4:
			output ("You see a dark tunnel and stumble through it like an idiot. You get cut and bruises all over yourr body, leaving you with 1 HP and half your forest fights. You notice a hole in your purse. Your gold was lost as well!");
			$session['user']['hitpoints'] = 1;
			$session['user']['turns'] = legacy_num($session['user']['turns']) * legacy_num( 0.5);
			$session['user']['gold'] = 0;
			break;

			case 5:
			//same sex, amused
			$sql = "SELECT acctid,name,sex FROM ".db_prefix("accounts")." WHERE alive=1 and acctid<>'$id' and acctid<>8 and sex<>'$sex' ORDER BY rand(".e_rand().") LIMIT 1";
			$res = db_query($sql);
			$row = db_fetch_assoc($res);
			$name = $row['name'];
			output ("As you walk through the cave, you suddenly notice a bright light. Thinking it's a new day, you run toward it, only to see %s mooning you. Amused, you laugh and gain 1 charm",$name);
			$session['user']['charm']= legacy_num($session['user']['charm']) + legacy_num(1);
			legacy_addnews(" %s was amused when mooned by %s in the forest!",$session['user']['name'],$name);
			break;
			
			case 6:
			//opposite sex, amused
			$sql = "SELECT acctid,name,sex FROM ".db_prefix("accounts")." WHERE alive=1 and acctid<>'$id' and acctid<>8 and sex='$sex' ORDER BY rand(".e_rand().") LIMIT 1";
			$res = db_query($sql);
			$row = db_fetch_assoc($res);
			$name = $row['name'];
			output ("As you walk through the cave, you suddenly notice a bright light. Thinking it's a new day, you run toward it, only to see %s mooning you. Amused, you laugh and gain 3 charm",$name);
			$session['user']['charm']= legacy_num($session['user']['charm']) + legacy_num(3);
			legacy_addnews(" %s was amused when mooned by %s in the forest!",$session['user']['name'],$name);
			break;
			
			case 7:
			//same sex, disgusted
			$sql = "SELECT acctid,name,sex FROM ".db_prefix("accounts")." WHERE alive=1 and acctid<>'$id' and acctid<>8 and sex<>'$sex' ORDER BY rand(".e_rand().") LIMIT 1";
			$res = db_query($sql);
			$row = db_fetch_assoc($res);
			$name = $row['name'];
			output ("As you walk through the cave, you suddenly notice a bright light. Thinking it's a new day, you run toward it, only to see %s mooning you. Disgusted, you lose 5 charm",$name);
			$session['user']['charm']= legacy_num($session['user']['charm']) - legacy_num(5);
			legacy_addnews(" %s was disgusted when mooned by %s in the forest!",$session['user']['name'],$name);
			break;
			
			case 8:
			//opposite sex, disgusted
			$sql = "SELECT acctid,name,sex FROM ".db_prefix("accounts")." WHERE alive=1 and acctid<>'$id' and acctid<>8 and sex='$sex' ORDER BY rand(".e_rand().") LIMIT 1";
			$res = db_query($sql);
			$row = db_fetch_assoc($res);
			$name = $row['name'];
			output ("As you walk through the cave, you suddenly notice a bright light. Thinking it's a new day, you run toward it, only to see %s mooning you. Disgusted, you lose 2 charm",$name);
			$session['user']['charm']= legacy_num($session['user']['charm']) - legacy_num(2);
			legacy_addnews(" %s was disgusted when mooned by %s in the forest!",$session['user']['name'],$name);
			break;
			
			case 9:
			//same sex, aroused
			$sql = "SELECT acctid,name,sex FROM ".db_prefix("accounts")." WHERE alive=1 and acctid<>'$id' and acctid<>8 and sex<>'$sex' ORDER BY rand(".e_rand().") LIMIT 1";
			$res = db_query($sql);
			$row = db_fetch_assoc($res);
			$name = $row['name'];
			output ("As you walk through the cave, you suddenly notice a bright light. Thinking it's a new day, you run toward it, only to see %s mooning you. For some unknown reason, you feel aroused...you gain 3 charm",$name);
			$session['user']['charm']= legacy_num($session['user']['charm']) + legacy_num(3);
			legacy_addnews(" %s was aroused when mooned by %s in the forest!",$session['user']['name'],$name);
			break;
			
			case 10:
			//opposite sex, aroused
			$sql = "SELECT acctid,name,sex FROM ".db_prefix("accounts")." WHERE alive=1 and acctid<>'$id' and acctid<>8 and sex='$sex' ORDER BY rand(".e_rand().") LIMIT 1";
			$res = db_query($sql);
			$row = db_fetch_assoc($res);
			$name = $row['name'];
			output ("As you walk through the cave, you suddenly notice a bright light. Thinking it's a new day, you run toward it, only to see %s mooning you. This actually turns you on!  You gain 5 charm",$name);
			$session['user']['charm']= legacy_num($session['user']['charm']) + legacy_num(5);
			legacy_addnews(" %s was aroused when mooned by %s in the forest!",$session['user']['name'],$name);
			break;
			
			case 11:
			$addgold = legacy_get_module_setting("addgold");
			output ("As you are wandering through the cave, you happen across the abandoned treasure of a Dragon!!  SCORE!!!  Not taking time to count the haul, you simply stuff all the gold anywhere you can, and make your escape...");
			$max = legacy_num($session['user']['dragonkills']) * legacy_num($addgold);
			$gold = e_rand(1,$max);
			$session['user']['gold'] = legacy_num($session['user']['gold']) + legacy_num( $gold);
			legacy_addnews(" %s found the abandoned treasure of a dragon in an old cave!",$session['user']['name']);
			break;
			
			case 12:
			$session['user']['gold'] = legacy_num($session['user']['gold']) + legacy_num(500);
			output ("As you wander through the cave, you discover a treasure chest!  There's `^gold `&in that thar chest!!  Not taking the time to count it, you simply dump all the gold into your bags, and head out.");
			$session['user']['gold'] = legacy_num($session['user']['gold']) * legacy_num( 1.5);
			break;
			
			case 13:
			output ("As you wander through the cave, you happen on a group of bandits!  They grab your gold purse, and disappear into the depths of the cave!!  Fortunately, you don't keep all your gold in one place");
			$session['user']['gold'] = legacy_num($session['user']['gold']) * legacy_num( 0.5);
			legacy_addnews(" %s was robbed by bandits in an old cave!",$session['user']['name']);
			break;
			
			case 14:
			output ("As you wander through the cave, you discover some ancient scrolls!  Reading them, you solve many mysteries!!");
			$expgain = round(legacy_num($session['user']['experience'])*0.05);
			$session['user']['experience'] = legacy_num($session['user']['experience']) + legacy_num($expgain);
			output("You have gained %s experience.",$expgain);
			break;
			
			case 15:
			output ("As you wander through the cave, you discover pool of water, and decide to take a swim.  You feel invigorated, and realize you have discovered The Pool of Power!!  You gain 5 Forest Fights!!");
			$session['user']['turns'] = legacy_num($session['user']['turns']) + legacy_num(5);
			break;
			
			case 16:
			$exploss = round(legacy_num($session['user']['experience'])*0.05);
			$session['user']['experience'] = legacy_num($session['user']['experience']) - legacy_num($exploss);
			output ("As you wander through the cave, you accidentally step in an old bear trap!!  Fortunately, it is so rusted that it does not function.  All the same, you feel really stupid!!");
			output("You have lost %s experience.",$exploss);
			break;
			
			case 17:
			output ("As you wander through the cave, you accidentally kick an old potion vial.  You retrieve it, and feeling brave, decide to quaff the contents.  You feel a little stronger.");
			$session['user']['hitpoints'] = legacy_num($session['user']['hitpoints']) * legacy_num(1.10);
			break;
			
			case 18:
			output ("As you wander through the cave, you accidentally stumble into a bear's den!  She does not take kindly to your presence, and takes a swipe at you with her claws!  Fortunately, you are able to escape, but not without injury...");
			$session['user']['hitpoints'] = legacy_num($session['user']['hitpoints']) * legacy_num(0.90);
			break;
			
			case 19:
			$hpgain = legacy_get_module_setting("hpgain");
			$buffname1 = legacy_get_module_setting("buffname1");
			output ("You enter a side cavern.  Suddenly, flames erupt in the entrance, sealing off your exit.  A voice booms out...");
			output ("Seven bottles ye see before thee...each shall have a different effect upon thee.  Thou must choose one and drink, or remain here evermore!");
			output ("Since you seem to have no other choice, you choose a bottle, and nervously, you down it's contents...");
			output ("The potion inside is incredibly sweet, and, as you drink, you begin to feel revitalized!  The flames subside and allow you to leave the cavern.");
			apply_buff('buffname1',array(
			"name"=>$buffname1,
			"rounds"=>20,
			"wearoff"=>"The taste of the mysterious potion has faded",
			"regen"=>$hpgain,
			"effectmsg"=>"`#You feel revitalized as the sweet taste of the potion replenishes some of your life force!",
			"effectnodmg"=>"",
			"schema"=>"module-mysterycave",
			)
		);
			break;
			
			Case 20:
			$buffname2 = legacy_get_module_setting("buffname2");
			output ("You enter a side cavern.  Suddenly, flames erupt in the entrance, sealing off your exit.  A voice booms out...");
			output ("Seven bottles ye see before thee...each shall have a different effect upon thee.  Thou must choose one and drink, or remain here evermore!");
			output ("Since you seem to have no other choice, you choose a bottle, and grimacing, you down it's contents...");
			output ("The potion has a bitter taste and you nearly spit it out.  You begin to tingle all over your body.  The flames subside and allow you to leave the cavern.");
			apply_buff('buffname2',array(
			"name"=>$buffname2,
			"rounds"=>20,
			"wearoff"=>"The tingling sensation in your body has faded",
			"defmod"=>1.25,
			"damageshield"=>1.0,
			"effectmsg"=>"`%You feel a shock course through your body as the aura surrounding you deflects {damage} damage back to {badguy}!",
			"effectnodmg"=>"",
			"schema"=>"module-mysterycave",
			)
		);
			break;
			
			Case 21:
			$buffname3 = legacy_get_module_setting("buffname3");
			output ("You enter a side cavern.  Suddenly, flames erupt in the entrance, sealing off your exit.  A voice booms out...");
			output ("Seven bottles ye see before thee...each shall have a different effect upon thee.  Thou must choose one and drink, or remain here evermore!");
			output ("Since you seem to have no other choice, you choose a bottle, and grimacing, you down it's contents...");
			output ("The potion burns as it goes down, you cough and nearly choke on it.  You feel a fire in your belly.  The flames subside and allow you to leave the cavern.");
			apply_buff('buffname3',array(
			"name"=>$buffname3,
			"rounds"=>20,
			"wearoff"=>"The burning in your belly has faded",
			"atkmod"=>1.25,
			"roundmsg"=>"`\$The burning in your belly causes you to fight harder!",
			"schema"=>"module-mysterycave",
			)
		);
			break;
			
			Case 22:
			$buffname4 = legacy_get_module_setting("buffname4");
			output ("You enter a side cavern.  Suddenly, flames erupt in the entrance, sealing off your exit.  A voice booms out...");
			output ("Seven bottles ye see before thee...each shall have a different effect upon thee.  Thou must choose one and drink, or remain here evermore!");
			output ("Since you seem to have no other choice, you choose a bottle, and grimacing, you down it's contents...");
			output ("The potion is gelatinous and slimy!  You're almost positive there is something ALIVE inside it!  Sickened, you feel nauseous!  The flames subside and allow you to leave the cavern.");
			apply_buff('buffname4',array(
			"name"=>$buffname4,
			"rounds"=>20,
			"wearoff"=>"The nausea has faded, you regain your strength.",
			"atkmod"=>0.8,
			"roundmsg"=>"`4The nauseous feeling in your gut causes you to not be able to fight as hard!",
			"schema"=>"module-mysterycave",
			)
		);
			break;
			
			Case 23:
			$buffname5 = legacy_get_module_setting("buffname5");
			output ("You enter a side cavern.  Suddenly, flames erupt in the entrance, sealing off your exit.  A voice booms out...");
			output ("Seven bottles ye see before thee...each shall have a different effect upon thee.  Thou must choose one and drink, or remain here evermore!");
			output ("Since you seem to have no other choice, you choose a bottle, and grimacing, you down it's contents...");
			output ("The potion is icy cold!  A shock wave goes through your body!  You feel invincible!  Your reflexes have been quickened by the potion!  The flames subside and allow you to leave the cavern.");
			apply_buff('buffname5',array(
			"name"=>$buffname5,
			"rounds"=>20,
			"wearoff"=>"The nausea has faded, you regain your strength.",
			"defmod"=>1.25,
			"roundmsg"=>"`QYour lightning reflexes help minimize the damage {badguy} can do to you!",
			"schema"=>"module-mysterycave",
			)
		);
			break;
			
			Case 24:
			$buffname6 = legacy_get_module_setting("buffname6");
			output ("You enter a side cavern.  Suddenly, flames erupt in the entrance, sealing off your exit.  A voice booms out...");
			output ("Seven bottles ye see before thee...each shall have a different effect upon thee.  Thou must choose one and drink, or remain here evermore!");
			output ("Since you seem to have no other choice, you choose a bottle, and grimacing, you down it's contents...");
			output ("The potion has almost no taste.  Your body begins to feel heavy, you become tired and yawn!  You feel woozy, but the flames subside and allow you to leave the cavern.");
			apply_buff('buffname6',array(
			"name"=>$buffname6,
			"rounds"=>20,
			"wearoff"=>"The wooziness fades, and you regain your strength.",
			"defmod"=>0.8,
			"roundmsg"=>"`)Your lethargy causes your reflexes to slow down. {badguy} seems to be hitting you harder!",
			"schema"=>"module-mysterycave",
			)
		);
			break;
			
			Case 25:
			output ("You enter a side cavern.  Suddenly, flames erupt in the entrance, sealing off your exit.  A voice booms out...");
			output ("Seven bottles ye see before thee...each shall have a different effect upon thee.  Thou must choose one and drink, or remain here evermore!");
			output ("Since you seem to have no other choice, you choose a bottle, and grimacing, you down it's contents...");
			output ("The potion tastes like sewer water!  You begin to gag and retch!  Somehow, you manage to force yourself to drink the remainedr of the potion...");
			output ("The flames subside and allow you to leave the cavern.  This little misadventure has cost you half your remaining turns, and you barely survive with one hitpoint remaining!");
			$session['user']['hitpoints'] = 1;
			$session['user']['turns'] = legacy_num($session['user']['turns']) * legacy_num( 0.5);
			break;
		}				
		legacy_addnav("Return to Forest", "forest.php");
		$session['user']['specialinc'] = "";
	}
	page_footer();
}

?>