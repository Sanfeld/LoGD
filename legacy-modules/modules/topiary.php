<?php
/*
Myyagi's Topiary
File:    topiary.php
Author:  TGTarheel - based heavily on Red Yates' Pumpkin Module
Date:    07/08/2017
Version: 1.0 (07/08/2017)

Written as a nod to that all-time classic 80's movie The Karate Kid
Player pays 25(default) gold to create a topiary bonsai tree, with 2(default) tries per day.
Player has a 1:50 (2%) chance of getting their Bonsai tree put on display in
the square, and getting a small, Audrey-like buff, and winning 5 times the price.
30% chance of winning 3 times the price as a prize.
30% chance of winning the price as a prize.
*/
function topiary_getmoduleinfo(){
	$info = array(
		"name"=>"Miyagi's Topiary",
		"version"=>"1.0",
		"author"=>"`\$Red Yates `#modifications by TGTarheel",
		"download"=>"download at DragonPrime",
		"category"=>"Village",
		"settings"=>array(
			"topiary Module Settings, title",
			"perday"=>"Tries at creating a topiary tree, int|2",
			"cost"=>"How much to create a tree, int|25",
			"topiaryloc"=>"Village the Topiary is in, location|",
			"winner"=>"Whose Bansai tree is on display, int|0",
			"treetype"=>"What shape is the winning Bonsai tree?,text|none",
		),
		"prefs"=>array(
			"topiary User Prefs, title",
			"tries"=>"Times made today,int|0",
			"fliestoday"=>"Times tried to catch fly today,int|0"
		),
	);
	return $info;
}

function topiary_install(){
	module_addhook("village");
	module_addhook("newday");
	module_addhook("changesetting");
	module_addhook("village-desc");
	return true;
}

function topiary_uninstall(){
	return true;
}

function topiary_dohook($hookname, $args){
	global $session;
	switch ($hookname){
	case "village":
	if ($session['user']['location'] == legacy_get_module_setting("topiaryloc")){
			tlschema($args['schemas']['marketnav']);
			legacy_addnav($args["marketnav"]);
			tlschema();
			legacy_addnav("Miyagi's Topiary","runmodule.php?module=topiary");
		}
		break;
	case "newday":
		legacy_set_module_pref("tries",0);
		legacy_set_module_pref("fliestoday",0);
		break;
	case "changesetting":
		if ($args['setting'] == "villagename") {
			if ($args['old'] == legacy_get_module_setting("topiaryloc")) {
				legacy_set_module_setting("topiaryloc", $args['new']);
			}
		}
		break;
	case "village-desc":
		$winner=legacy_get_module_setting("winner");
		if ($session['user']['location']==legacy_get_module_setting("topiaryloc") &&
				$winner>0){
			$sql = "SELECT name FROM ". db_prefix("accounts") .
				" WHERE acctid='$winner'";
			$result = db_query_cached($sql, "topiarywinner");
			$row = db_fetch_assoc($result);
			$shape = legacy_get_module_setting("treetype");
			output("`n`QA Bonsai tree, in the shape of %s, is on display.  A shiny placard next to the tree reads \"`&%s`Q.\"`n",$shape,$row['name']);
		}
		break;
	}
	return $args;
}

function topiary_run(){
	page_header("Topiary");
	require_once("lib/villagenav.php");
	require_once("lib/names.php");
	global $session;
	$cost=legacy_get_module_setting("cost");
	$perday=legacy_get_module_setting("perday");
	$tries=legacy_get_module_pref("tries");
	$op=httpget('op');
	if ($op==""){
		if ($tries<$perday){
			$title=legacy_translate_inline($session['user']['sex']?"Lady":"Sir");
			output("`QYou step into the Topiary Shop, where a man is sitting at a table, intent on snapping a pair of chopsticks at flies.");
			output( "You notice lots of beautifully shaped trees, in the shapes of monkeys, lions, giraffes, and other animals.");
			output("On a small table is a selection of trees that have not yet been trimmed, and shears.");
			output("You wonder if the man sitting here made all the trees.`n`n");
			output("The man is still snapping away at his chopsticks, so you clear your throat to get his attention.");
			output("He looks up...\"Hello, my good %s!!  Would you like to try your hand at trimming a Bonsai tree??\"`n",$title);
			output("\"`6It's only `^%s`6 gold.`2\"",$cost);
			if ($session['user']['gold']<$cost){
				output("`n`nIf only you had enough gold.");
				output("You head back to %s.",$session['user']['location']);
			}else{
				legacy_addnav(array("`b`GTrim a Tree `^(%s`0 gold)`b",$cost),
						"runmodule.php?module=topiary&op=create");
			}
			$flies = legacy_get_module_pref("fliestoday");
			if ($flies < 5) {
			legacy_addnav("`b`tTry to Catch A Fly`b","runmodule.php?module=topiary&op=chopsticks");
			} else {}
		}else{
			output("`QYou walk over to the table, picking and choosing the materials you want for your Bonsai tree. You try to get the man's attention.`n`n");
			output("He just ignores you.");
		}
		villagenav();
	}elseif ($op=="create"){
		$plyrname = get_player_basename();
		$tries++;
		legacy_set_module_pref("tries",$tries);
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
		debuglog("spent $cost gold to trim a Bonsai Tree.");
		villagenav();
		output("`QYou decide to trim a Bonsai tree.");
		output("You pay Miyagi his `^%s gold, `Qand walk over to the table.",$cost);
		output("Setting aside your weapon and armor you select a tree and a pair of shears.  Miyagi watches with interest.`n`n");
		output("After a lot of effort, you wipe your brow and look at what you've accomplished.`n`n");
		$result=e_rand(1,50);
		if ($result==50){ //30, 1:30
			$shape = rand(1,7);
			switch ($shape){
			
			case 1:
			$shapetree = "lion";
			legacy_set_module_setting("treetype","lion");
			break;
			
			case 2:
			$shapetree = "tiger";
			legacy_set_module_setting("treetype","tiger");
			break;
			
			case 3:
			$shapetree = "monkey";
			legacy_set_module_setting("treetype","monkey");
			break;
			
			case 4:
			$shapetree = "swan";
			legacy_set_module_setting("treetype","swan");
			break;
			
			case 5:
			$shapetree = "dragon";
			legacy_set_module_setting("treetype","dragon");
			break;
			
			case 6:
			$shapetree = "giraffe";
			legacy_set_module_setting("treetype","dragon");
			break;
			
			case 7:
			$shapetree = "panda";
			legacy_set_module_setting("treetype","dragon");
			break;
			}
			legacy_set_module_setting("winner",$session['user']['acctid']);
			apply_buff('topiarywin',array("name"=>"`3Bonsai","rounds"=>10, "atkmod"=>1.02,"defmod"=>1.02, "schema"=>"module-topiary"));
			$reward=41*legacy_num($cost);
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($reward);
			$richer=legacy_num($reward)-legacy_num($cost);
			debuglog("won $reward gold for trimming a Bonsai tree.");
			output("`Miyagi cheers and applauds your stupendous feat.");
			output("\"`QWonderful work, %s-san!!  ",$plyrname);
			output("`n`n`QI can't remember the last time I saw such an awesome %s!",$shapetree);
			output("You win First Prize.\"");
			output("Miyagi tosses you a small leather bag with a tidy sum of gold in it.`n`n");
			output("`@Miyagi continues, \"This really needs to go on display!");
			output("I'll have it put on display in the village, as a matter of fact.\"`n`n");
			output("`QYou beam with pride as you head back to %s, `^%s gold `Qricher than when you came in.",$session['user']['location'], $richer);
		}elseif ($result<15){ //1 to 15, approx 30 percent chance
			output("Your Bonsai tree is now just a mess of twigs and foliage.");
			output("What did you expect to happen when you obviously have no creative talent?");
			output("Miyagi shakes his head, `@\"Perhaps next time, eh?\"");
			output("`n`n`QDisappointed, you head back to %s.",$session['user']['location']);
		}elseif ($result<50 && $result >34){ //34 to 49, approx 30 percent chance
			$reward=21*legacy_num($cost);
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($reward);
			$richer=legacy_num($reward)-legacy_num($cost);
			debuglog("won $reward gold for creating an Bonsai tree.");
			output("Your Bonsai tree looks quite pretty.");
			output("Miyagi looks at your Bonsai tree closely and says, `n`n`@\"Yes, very nice!");
			output("  This is quite high quality work. Very well done!\"");
			output("`n`n`QMiyagi tosses you a leather bag with some gold in it.`n`n");
			output("You head back to %s, `^%s gold `Qricher than when you came in.",$session['user']['location'], $richer);
		}elseif ($result>24 && $result<35){ //25 to 35, about a 20 percent chance
			output("Your Bonsai tree is crudely created with what might be called a haphazard effort.");
			output("Miyagi shakes his head as he looks at your Bonsai tree skeptically, `n`n`@\"I can tell you put a lot of, err, effort into this.");
			output("  I suppose I have seen worse, just not recently.");
			output("  Well, you did your best, right?");
			output("  Hopefully you'll do better next time.\"`n`n");
			output("`QDisappointed, you head back to %s.",$session['user']['location']);
		}else{ //15 to 24, about a 20 percent chance
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($cost);
			debuglog("won $cost gold for creating an `^Ornament`2.");
			output("Your Bonsai tree is created but looks rather average.");
			output("Miyagi looks at your Bonsai tree and says, `n`n`@\"Not bad.");
			output("  This is relatively good, really.");
			output("  A very nice attempt, I must say.");
			output("  With a little more effort this could easily win First Prize.\"`n`n");
			output("`QMiyagi tosses you a small leather bag of gold.");
			output("You head back to %s, having won back your `^%s gold.",$session['user']['location'], $cost);
		}
	}
	elseif ($op=="chopsticks"){
			legacy_increment_module_pref("fliestoday",1);
			$gender=legacy_translate_inline($session['user']['sex']?"woman":"man");
			output("`QMiyagi looks at you skeptically.  \"They say %s who can catch fly in chopsticks can do anything.\"",$gender);
			output("`n\"Have you ever caught one?\" you ask him.`n`n \"Not yet.\" he says, continuing to snap with his chopsticks.");
			output("`n`n You grab a pair of chopsticks and give a try...");
			$chance = rand (1,5000);
				switch ($chance) {
				
				case 3628:
				$outcome = "caught";
				break;
				}
			if ($chance != 3628){
				$outcome = "failed";
				} else{}
				
				switch ($outcome) {
				
				case "caught":
				$plyrname = get_player_basename();
				output("and you get one!!`n`n");
				output("`n`@Miyagi throws down his chopsticks in disgust.  \"Beginner's Luck!\"`n`n");
				output("`n\"Still, you did it, %s-sama!!\"",$plyrname);
				output("`n`n`QMiyagi tosses you a small leather bag of gems!!");
				output("`n`nYou head back to %s, having won 10 gems!",$session['user']['location']);
				$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(10);
				legacy_addnews("%s `2caught a fly with a pair of chopsticks and can do anything!!!",$plyrname);
				villagenav();
				break;
				
				case "failed":
				$plyrname = get_player_basename();
				output("and you fail.`n`n");
				output("`nMiyagi laughs...better luck next time, %s-san!",$plyrname);
				output("`n`n`QHe takes the chopsticks back.");
				villagenav();
				legacy_addnav("Continue","runmodule.php?module=topiary");
				break;
			}
	}
	page_footer();
}
?>
