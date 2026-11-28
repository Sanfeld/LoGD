<?php
//addnews ready
// mail ready
// translator ready

/*	Door Arena
		a small arena in the forest where the user picks a door to fight the monster behind it
		doors 1-3, higher door # = more difficult
			1: monster is similar stats as player, like forest fight with no escape
			2: monster similar stats as player, slight dmg player buff, no escape
			3: monster similar stats as player, slight dmg player buff, no buffs, no skills, no escape
		designed as money hole for high lvls when money is pointless, therefore high cost is good
	
	Horlix		7 May	2007
*/
/*	Update		9 May	2007
		fixed small bug - allow specialties
		added difficulty level to allow more customisation
		added dailyuses so Admin can set numbers of visits per day
*/

require_once("lib/http.php");

function doorarena_getmoduleinfo(){
	$info = array(
		"name"=>"Door Arena",
		"author" =>"`@Horlix",
		"version"=>"1.1",
		"category"=>"Forest",
		"download" => "http://www.northdownmilitia.co.uk/downloads/doorarena.zip",
		"settings"=>array(
			"Door Arena Settings,title",
			"cost"=>"Cost per level to use the Door Arena,int|500",
			"minlevel"=>"Minimum level to use Door Arena,range,1,15|10",
			"reward1"=>"Gems won for Door #1,range,1,30|1",
			"reward2"=>"Gems won for Door #2,range,1,30|2",
			"reward3"=>"Gems won for Door #3,range,1,30|3",
			"doorwoman"=>"Name of woman who takes their money|George",
			"difficulty"=>"Value to adjust Shapeshifter's stats by,range,-3,+5|0",
			"dailyuses"=>"Times per day player can use Door Arena,int|1",
		),
		"prefs"=>array(
			"Door Arena User Preferences,title",
			"useddoorarena"=>"Times player has used Door Arena today,int|0",
			"currentdoor"=>"Door in Arena currently fighting,int|0",
		),
	);
	return $info;
}

function doorarena_install(){
	global $session;
	debug("Adding Hooks");
	module_addhook("forest");
	//module_addhook("newday");
        module_addhook("dragonkilltext");
}

function doorarena_uninstall(){
	output("Uninstalling this module.`n");
	return true;
}

function doorarena_dohook($hookname, $args){
	global $session;
	if ($hookname=="forest"){
		if ($session['user']['level'] >= legacy_get_module_setting("minlevel") && legacy_get_module_pref("useddoorarena")<1)
			legacy_addnav("D?Door Arena","runmodule.php?module=doorarena");
	} elseif ($hookname=="dragonkilltext"){
		legacy_set_module_pref("useddoorarena",0);
	}
	return $args;
}

function doorarena_run(){
	global $session;
	$cost = legacy_num(legacy_get_module_setting("cost")) * legacy_num($session['user']['level']);
	$reward1 = legacy_get_module_setting("reward1");
	$reward2 = legacy_get_module_setting("reward2");
	$reward3 = legacy_get_module_setting("reward3");
	$doorwoman = legacy_get_module_setting("doorwoman");
	$door = legacy_get_module_pref("currentdoor");
	$diff = legacy_get_module_pref("difficulty");
	$uses = legacy_get_module_setting("dailyuses");
	
	// Does the player have enough gold to use the Door Arena?
	if ($session['user']['gold'] >= $cost)	$canpay = true;

	$op = httpget('op');
	$fight = httpget("fight");
	if ($op == "enter"){
		if (!$canpay) {
			page_header("The Door Arena");
			output("`7%s tells you: \"`^Sorry friend! Looks like you don't have enough to play right now. Come back later!`7\"`n", $doorwoman);
			output("Dejected, you return to the forest.");
			require_once("lib/forest.php");
			forest(true);
			page_footer();
		}

		legacy_set_module_pref("useddoorarena", legacy_num(legacy_get_module_pref("useddoorarena")) + 1);
		$session['user']['gold'] = legacy_num($session['user']['gold']) - legacy_num( $cost);

		page_header("The Door Arena");
		output("`7You pay your %s gold to the woman and step past the turnstile and towards the set of doors.`n", $cost);
		output("Before you are three doors made of light red wood, and upon each is painted a number in bright colours.`n`n");
		output("%s appears at your side and annouces: \"`^Behold the three doors!`7\"`n", $doorwoman);
		output("They appear very plain to you, but for the painted numbers.`n`n");
		output("%s explains the game: \"`^Behind each door is a monster so fearsome it'll take your breath away. ", $doorwoman);
		output("The door determines the level, and thus the challenge. Door #1 being easiest, door #3 being the hardest. More challenge, more prizes.`7\"`n");
		output("%s frowns, \"`^Be careful though, you have your skills suspended through Door #3.`7\"`n", $doorwoman);
		debuglog("spent $cost gold to enter doorarena");
		
		legacy_addnav("Enter Door #1", "runmodule.php?module=doorarena&op=door1");
		legacy_addnav("Enter Door #2", "runmodule.php?module=doorarena&op=door2");
		legacy_addnav("Enter Door #3", "runmodule.php?module=doorarena&op=door3");
		legacy_addnav("Exit Door Arena", "runmodule.php?module=doorarena&op=exit");
	} elseif ($op == "exit") {
		page_header("The Door Arena");
		$cost = floor(legacy_num($cost) * e_rand(25, 50) / 100);
		output("`7You decide that this isn't such a good idea afer all and beat a hasty retreat back through the turnstile.`n");
		output("`7%s pouts almost like a child as you leave. Stopping you, she digs into her pockets and produces some money.`n", $doorwoman);
		output("`7%s offers it to you, saying \"`^Sorry can't offer a full refund, here's %s of it back.\"`n", $doorwoman, $cost);
		$session['user']['gold'] = legacy_num($session['user']['gold']) + legacy_num( $cost);
		$cost = 0;		// just in case
		debuglog("got $cost gold refunded in the doorarena");
		legacy_addnav("Leave", "forest.php");
	} elseif ($op == "door1") {
		page_header("Door #1");
		$sname = $session['user']['login'];
		output("`3You enter through the door into a small rectangular room lit only by the light from a few barred windows. The door slams shut behind you and a noise of a lock clicking resonates around the room.`n");
		output("From a shadowy corner a cloaked figure stirs and then steps slowly into the light. As it casts off it's hood you gasp in shock. It has your face!`n");
		output("Shapeshifter %s `3stares at you with bloodlust in it's eyes, `n \"`)Prepare to die %s!`3\"`n", $sname, $sname);
		legacy_addnav("Fight the Shapeshifter","runmodule.php?module=doorarena&fight=doorfight");
		legacy_set_module_pref("currentdoor", 1);
	} elseif ($op == "door2") {
		page_header("Door #2");
		$sname = $session['user']['login'];
		output("`3You enter through the door into a small square room lit only by the light from a barred window. The door slams shut behind you and a noise of a lock clicking resonates around the room.`n");
		output("From a shadowy corner a cloaked figure stirs and steps into the light. As it casts off it's hood you gasp in shock. It has your face!`n");
		output("Shapeshifter %s `3chuckles and addresses you, `n \"`)I'm going to enjoy killing you %s. Now die!`3\"`n", $sname, $sname);
		legacy_addnav("Fight the Shapeshifter","runmodule.php?module=doorarena&fight=doorfight");
		legacy_set_module_pref("currentdoor", 2);
	} elseif ($op == "door3") {
		page_header("Door #3");
		$sname = $session['user']['login'];
		output("`3You enter through the door into a circular room lit by a strange glowing gem stuck into the ceiling. By it's light you can see a strange cloaked figure standing motionless not far from you.");
		output("The door slams shut behind you and several loud noises of a lock clicking and something heavy being put against the door fill the room.`n");
		output("The cloaked figure casts off it's hood to stare at you with your own face!`n");
		output("Shapeshifter %s `3makes an arcane gesture in the air and smiles as the gem in the ceiling glows brighter.`n \"`)This will be easy. I'm going to kill you %s, then assume your identity`3\"`n", $sname, $sname);
		legacy_addnav("Fight the Shapeshifter","runmodule.php?module=doorarena&fight=doorfight");
		legacy_set_module_pref("currentdoor", 3);
	} elseif ($fight) {
		switch($fight){
		case "doorfight":
			$badguy = array(
				"creaturename"=>legacy_translate_inline("Shapeshifter ".$sname),
				"creaturelevel"=>$session['user']['level'],
				"creatureweapon"=>$session['user']['weapon'],
				"creatureattack"=>legacy_num($session['user']['attack'])+legacy_num($diff),
				"creaturedefense"=>legacy_num($session['user']['defense'])+legacy_num($diff),
				"creaturehealth"=>$session['user']['maxhitpoints'], 
				"type"=>"train",
			);
			if ($door > 1){
				apply_buff('stolenskills',array(
					"name"=>"`\$Stolen Skills",
					"effectmsg"=>"The Shapeshifter executes one of your skills, damaging you for `4{damage}`) points!",
					"rounds"=>(7 * legacy_num($door)),
					"wearoff"=>"The Shapeshifter starts to tire.",
					"minioncount"=>1,
					"mingoodguydamage"=>0,
					"maxgoodguydamage"=>round(legacy_num($session['user']['level']) * legacy_num($door) / 5),
					"allowintrain"=>1,
					"schema"=>"module-doorarena"
				));
			}
			if ($door > 2){
				require_once("lib/battle-skills.php");
				suspend_buffs('allowintrain', "`&The gem in the ceiling glows and you feel your powers being blocked.`0`n");
			}
			$session['user']['badguy'] = createstring($badguy);
			$battle = true;

		case "shifterfighting":
			page_header("Door #".$door);
			require_once("lib/fightnav.php");
			include("battle.php");
			if ($door > 2)	$usespec = false;	else $usespec = true;
			if ($victory) {
				output("`n`3The shapeshifter falls to the ground and immediately melts into a pile of goo.`n");
				if ($session['user']['hitpoints'] <= 0) {
					output("`n`^The adrenaline pumping through your body keeps you moving, barely.`n");
					$session['user']['hitpoints'] = 1;
				}
				if ($door == 3)	unsuspend_buffs('allowintrain',	"`&You now feel free to make use of your buffs again!`0`n");
				strip_buff("stolenskills");
				output("`3You have defeated yourself and earned your reward. Leaving through the now unlocked door you return to the turnstile where %s greets you with an overly friendly wave.`n", $doorwoman);
				if($door == 1)	$reward = $reward1;
				elseif($door == 2)	$reward = $reward2;
				elseif($door == 3)	$reward = $reward3;
				output("She hands you `$%s", $reward);
				if($reward != 1)	output("gems");	else output("gem");
				output("`3 and congratulates you.`n");
				$session['user']['gems'] = legacy_num($session['user']['gems']) + legacy_num( $reward);
				debuglog($reward." gem reward for beating door #".$door);
				legacy_set_module_pref("currentdoor", 0);
				legacy_addnav("Return to the Forest","forest.php");
			} elseif ($defeat) {
				output("`qEverything goes dark as the creature wearing your face deals the finishing blow.`n`n");
				output("`%You have been knocked unconscious!`n");
				///output("You lose 10% of your experience!`n");
				output("You come to, hours later, in the forest...minus your gold.`n");
				$session['user']['gold']=0;
				$session['user']['alive'] = true;
				$session['user']['hitpoints'] = 1;
				$turnloss = round(legacy_num($session['user']['turns'])/2);
				$exploss = round (legacy_num($session['user']['experence']) *.10);
				$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num($turnloss);
				$session['user']['experience'] = legacy_num($session['user']['experience']) - legacy_num( $exploss);
				output("You lost %s turns while unconscious!`n",$turnloss);
				output("You lost %s experience points!`n",$exploss);
				///debuglog("was killed by the shapeshifter behind door ".$door);
				legacy_addnews("%s went through door #%s and was defeated.", $session['user']['name'], $door);
				legacy_addnav("`b`2Return to the Forest`b","forest.php");
				if ($door == 3) unsuspend_buffs('allowintrain',	"`&You now feel free to make use of your buffs again!`0`n");
				legacy_set_module_pref("currentdoor", 0);
			} else fightnav($usespec, false, "runmodule.php?module=doorarena&fight=shifterfighting");
			break;
		}
				
	} else {
		page_header("The Door Arena");
		output("`!The Door Arena stands before you, a grey-stone building with many many colourful signs and trappings adorning it's walls. Although not that large, it's castle-like features make it seem a bit grand.`n");
		output("At the front, instead of a single door or drawbridge as you expected, there is a strange little turnstile blocking the opening and a set of doors in a wall just beyond it. As you ponder this oddity a young woman in a business suit and a top hat approaches you.`n`n");
		output("\"`^Welcome!`!\" she says, \"`^This is the Door Arena, a gamehouse for the more advanced adventurer!`!\"`n`n");
		if (legacy_get_module_pref("useddoorarena") < $uses) {
			output("\"`^My name is %s and I'd be happy to let you enter...`!\", she eyes you up quickly, \"`^for only %s gold.`!\"", $doorwoman, $cost);
			if ($canpay)	legacy_addnav(array("Enter the Door Arena (%s gold)", $cost), "runmodule.php?module=doorarena&op=enter");
			else 			output("`n`nYou only wish you had that much gold.`n");
			legacy_addnav("Leave", "forest.php");
		} else {
			output("`!%s tilts her head to one side and looks at you sadly, \"`^I'm sooooo sorry, you've been in here too much today.`!\"", $doorwoman);
			output("`n`n`7You return to the forest, a bit miffed.`0");
			require_once("lib/forest.php");
			forest(true);
		}
	}
	page_footer();
}
?>
